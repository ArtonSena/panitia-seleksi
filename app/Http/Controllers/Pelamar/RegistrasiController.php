<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Lamaran;
use App\Models\LamaranDokumen;
use App\Models\PelamarDokumen;
use App\Models\Persyaratan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegistrasiController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $missingFields = $user->missingProfileFields();
        $isProfileComplete = count($missingFields) === 0;

        return view('pelamar.registrasi.index', [
            'user' => $user,
            'isProfileComplete' => $isProfileComplete,
            'missingFields' => $missingFields,
        ]);
    }

    public function jabatan(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $openJabatans = Jabatan::with('persyaratans')
            ->openForRegistration()
            ->orderBy('id')
            ->get();

        $draftLamaran = Lamaran::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest('updated_at')
            ->first();

        return view('pelamar.registrasi.jabatan', [
            'user' => $user,
            'openJabatans' => $openJabatans,
            'selectedJabatanId' => $draftLamaran?->jabatan_id,
        ]);
    }

    public function selectJabatan(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $validated = $request->validate([
            'jabatan_id' => ['required', 'integer', 'exists:jabatans,id'],
        ], [
            'jabatan_id.required' => 'Silakan pilih jabatan terlebih dahulu.',
            'jabatan_id.exists' => 'Jabatan yang dipilih tidak valid.',
        ]);

        $jabatan = Jabatan::findOrFail($validated['jabatan_id']);

        if (! $jabatan->isOpenForApplication()) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Jabatan yang dipilih sudah ditutup atau di luar periode pendaftaran.');
        }

        $existingDraft = Lamaran::where('user_id', $user->id)
            ->where('status', 'draft')
            ->first();

        if ($existingDraft && $existingDraft->jabatan_id === $jabatan->id) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('draft_notice', 'Jabatan ini sudah dipilih sebagai draft.');
        }

        if ($existingDraft) {
            $existingDraft->update([
                'jabatan_id' => $jabatan->id,
            ]);
        } else {
            Lamaran::create([
                'user_id' => $user->id,
                'jabatan_id' => $jabatan->id,
                'status' => 'draft',
            ]);
        }

        return redirect()
            ->route('pelamar.registrasi.jabatan')
            ->with('draft_notice', 'Jabatan ini sudah dipilih sebagai draft.');
    }

    public function berkas(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $draftLamaran = Lamaran::with(['jabatan.persyaratans', 'dokumens'])
            ->where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran || ! $draftLamaran->jabatan) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu sebelum mengunggah berkas.');
        }

        $uploadedByPersyaratan = $draftLamaran->dokumens
            ->where('is_tambahan', false)
            ->keyBy('persyaratan_id');

        $tambahanDokumens = $draftLamaran->dokumens
            ->where('is_tambahan', true)
            ->values();

        $userLibrary = PelamarDokumen::where('user_id', $user->id)
            ->latest('created_at')
            ->get();

        $requiredIds = $draftLamaran->jabatan->persyaratans
            ->where('wajib', true)
            ->pluck('id');

        $allRequiredUploaded = $requiredIds->every(fn ($id) => $uploadedByPersyaratan->has($id));

        return view('pelamar.registrasi.berkas', [
            'user' => $user,
            'lamaran' => $draftLamaran,
            'jabatan' => $draftLamaran->jabatan,
            'uploadedByPersyaratan' => $uploadedByPersyaratan,
            'tambahanDokumens' => $tambahanDokumens,
            'userLibrary' => $userLibrary,
            'allRequiredUploaded' => $allRequiredUploaded,
        ]);
    }

    public function saveBerkas(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $draftLamaran = Lamaran::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu.');
        }

        $validated = $request->validate([
            'persyaratan_id' => ['required', 'integer', 'exists:persyaratans,id'],
            'existing_dokumen_id' => ['nullable', 'integer', 'exists:pelamar_dokumens,id'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'persyaratan_id.required' => 'Persyaratan tidak valid.',
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $persyaratan = Persyaratan::where('id', $validated['persyaratan_id'])
            ->where('jabatan_id', $draftLamaran->jabatan_id)
            ->firstOrFail();

        if (! $request->hasFile('file') && empty($validated['existing_dokumen_id'])) {
            return redirect()
                ->route('pelamar.registrasi.berkas')
                ->withErrors(['file' => 'Pilih file yang sudah terunggah atau unggah file baru untuk "' . $persyaratan->plain_nama . '".']);
        }

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('pelamar-dokumen', 'public');
            $originalName = $file->getClientOriginalName();

            $libDoc = PelamarDokumen::create([
                'user_id' => $user->id,
                'nama_dokumen' => $persyaratan->plain_nama,
                'file_path' => $path,
                'file_original_name' => $originalName,
            ]);
        } else {
            $libDoc = PelamarDokumen::where('id', $validated['existing_dokumen_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();
        }

        LamaranDokumen::updateOrCreate(
            [
                'lamaran_id' => $draftLamaran->id,
                'persyaratan_id' => $persyaratan->id,
                'is_tambahan' => false,
            ],
            [
                'pelamar_dokumen_id' => $libDoc->id,
                'nama_dokumen' => $persyaratan->plain_nama,
                'file_path' => $libDoc->file_path,
                'file_original_name' => $libDoc->file_original_name,
            ]
        );

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Dokumen "' . $persyaratan->plain_nama . '" berhasil disimpan.');
    }

    public function storeTambahan(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $draftLamaran = Lamaran::where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu.');
        }

        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'nama_dokumen.required' => 'Nama dokumen tambahan wajib diisi.',
            'file.required' => 'File dokumen tambahan wajib dipilih.',
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store('pelamar-dokumen', 'public');
        $originalName = $file->getClientOriginalName();

        $libDoc = PelamarDokumen::create([
            'user_id' => $user->id,
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'file_path' => $path,
            'file_original_name' => $originalName,
        ]);

        LamaranDokumen::create([
            'lamaran_id' => $draftLamaran->id,
            'persyaratan_id' => null,
            'pelamar_dokumen_id' => $libDoc->id,
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'file_path' => $path,
            'file_original_name' => $originalName,
            'is_tambahan' => true,
        ]);

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Dokumen tambahan "' . trim($validated['nama_dokumen']) . '" berhasil diunggah.');
    }

    public function destroyTambahan(Request $request, LamaranDokumen $lamaranDokumen): RedirectResponse
    {
        $lamaranDokumen->load('lamaran');

        if (! $lamaranDokumen->is_tambahan || $lamaranDokumen->lamaran?->user_id !== $request->user()->id) {
            abort(403);
        }

        $lamaranDokumen->delete();

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Dokumen tambahan berhasil dihapus.');
    }

    public function downloadTemplate(Persyaratan $persyaratan): StreamedResponse
    {
        if (! $persyaratan->hasTemplateFile()) {
            abort(404, 'File template tidak ditemukan.');
        }

        $downloadName = $persyaratan->template_original_name ?: basename($persyaratan->template_path);

        return Storage::disk('public')->download($persyaratan->template_path, $downloadName);
    }

    public function downloadBerkas(Request $request, LamaranDokumen $lamaranDokumen): StreamedResponse
    {
        $lamaranDokumen->load('lamaran');

        if ($lamaranDokumen->lamaran?->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $lamaranDokumen->hasFile()) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $lamaranDokumen->file_path,
            $lamaranDokumen->file_original_name ?: basename($lamaranDokumen->file_path)
        );
    }
}
