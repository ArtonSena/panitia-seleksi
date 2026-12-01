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

        $existingSubmitted = Lamaran::where('user_id', $user->id)
            ->where('jabatan_id', $jabatan->id)
            ->where('status', '!=', 'draft')
            ->exists();

        if ($existingSubmitted) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Anda sudah mengirimkan lamaran untuk jabatan ini.');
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
            ->whereIn('status', [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS])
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

        $ringkasanDokumens = $draftLamaran->dokumens()
            ->with(['persyaratan', 'pelamarDokumen'])
            ->orderBy('is_tambahan')
            ->orderBy('id')
            ->get();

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
            'ringkasanDokumens' => $ringkasanDokumens,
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

        $draftLamaran = Lamaran::with(['jabatan.persyaratans', 'dokumens'])
            ->where('user_id', $user->id)
            ->whereIn('status', [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS])
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran || ! $draftLamaran->jabatan) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu.');
        }

        $request->validate([
            'dokumen' => ['nullable', 'array'],
            'dokumen.*.existing_dokumen_id' => ['nullable', 'integer', 'exists:pelamar_dokumens,id'],
            'dokumen.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ], [
            'dokumen.*.file.file' => 'Lampiran harus berupa file yang valid.',
            'dokumen.*.file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'dokumen.*.file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $persyaratans = $draftLamaran->jabatan->persyaratans;
        $existingUploaded = $draftLamaran->dokumens
            ->where('is_tambahan', false)
            ->keyBy('persyaratan_id');

        $savedCount = 0;

        foreach ($persyaratans as $persyaratan) {
            $hasNewFile = $request->hasFile("dokumen.{$persyaratan->id}.file");
            $existingDocId = $request->input("dokumen.{$persyaratan->id}.existing_dokumen_id");

            if (! $hasNewFile && empty($existingDocId)) {
                continue;
            }

            if ($hasNewFile) {
                $file = $request->file("dokumen.{$persyaratan->id}.file");
                $path = $file->store('pelamar-dokumen', 'public');
                $originalName = $file->getClientOriginalName();

                $libDoc = PelamarDokumen::create([
                    'user_id' => $user->id,
                    'nama_dokumen' => $persyaratan->plain_nama,
                    'file_path' => $path,
                    'file_original_name' => $originalName,
                    'status' => 'Pending',
                ]);
            } else {
                $libDoc = PelamarDokumen::where('id', $existingDocId)
                    ->where('user_id', $user->id)
                    ->firstOrFail();

                $current = $existingUploaded->get($persyaratan->id);
                if ($current && (int) $current->pelamar_dokumen_id === (int) $libDoc->id) {
                    $savedCount++;
                    continue;
                }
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

            $savedCount++;
        }

        if ($savedCount === 0) {
            return redirect()
                ->route('pelamar.registrasi.berkas')
                ->withErrors(['dokumen' => 'Pilih dari dokumen tersimpan atau unggah file baru minimal untuk satu persyaratan.']);
        }

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Pemilihan dokumen persyaratan tersimpan.');
    }

    public function updateBerkasItem(Request $request, LamaranDokumen $lamaranDokumen): RedirectResponse
    {
        $user = $request->user();
        $lamaranDokumen->load('lamaran');

        if ($lamaranDokumen->lamaran?->user_id !== $user->id || ! in_array($lamaranDokumen->lamaran?->status, [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS], true)) {
            abort(403);
        }

        $rules = [
            'existing_dokumen_id' => ['nullable', 'integer', 'exists:pelamar_dokumens,id'],
            'file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];

        if ($lamaranDokumen->is_tambahan) {
            $rules['nama_dokumen'] = ['required', 'string', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'file.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        if (! $request->hasFile('file') && empty($validated['existing_dokumen_id']) && ! $lamaranDokumen->is_tambahan) {
            return redirect()
                ->route('pelamar.registrasi.berkas')
                ->withErrors(['file' => 'Pilih file dari dokumen tersimpan atau unggah file pengganti.']);
        }

        $targetNama = $lamaranDokumen->is_tambahan
            ? trim((string) $validated['nama_dokumen'])
            : $lamaranDokumen->nama_dokumen;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('pelamar-dokumen', 'public');
            $originalName = $file->getClientOriginalName();

            $libDoc = PelamarDokumen::create([
                'user_id' => $user->id,
                'nama_dokumen' => $targetNama,
                'file_path' => $path,
                'file_original_name' => $originalName,
                'status' => 'Pending',
            ]);

            $lamaranDokumen->update([
                'pelamar_dokumen_id' => $libDoc->id,
                'nama_dokumen' => $targetNama,
                'file_path' => $path,
                'file_original_name' => $originalName,
            ]);
        } elseif (! empty($validated['existing_dokumen_id'])) {
            $libDoc = PelamarDokumen::where('id', $validated['existing_dokumen_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();

            $lamaranDokumen->update([
                'pelamar_dokumen_id' => $libDoc->id,
                'nama_dokumen' => $targetNama,
                'file_path' => $libDoc->file_path,
                'file_original_name' => $libDoc->file_original_name,
            ]);
        } elseif ($lamaranDokumen->is_tambahan) {
            $lamaranDokumen->update([
                'nama_dokumen' => $targetNama,
            ]);
        }

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Dokumen "' . $targetNama . '" berhasil diperbarui.');
    }

    public function destroyBerkasItem(Request $request, LamaranDokumen $lamaranDokumen): RedirectResponse
    {
        $lamaranDokumen->load('lamaran');

        if ($lamaranDokumen->lamaran?->user_id !== $request->user()->id || ! in_array($lamaranDokumen->lamaran?->status, [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS], true)) {
            abort(403);
        }

        $lamaranDokumen->delete();

        return redirect()
            ->route('pelamar.registrasi.berkas')
            ->with('success', 'Dokumen berhasil dihapus dari lamaran.');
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

    public function downloadBerkas(Request $request, LamaranDokumen $lamaranDokumen): StreamedResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $lamaranDokumen->load('lamaran');

        if ($lamaranDokumen->lamaran?->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $lamaranDokumen->hasFile()) {
            abort(404, 'File tidak ditemukan.');
        }

        if ($request->boolean('preview')) {
            return response()->file(Storage::disk('public')->path($lamaranDokumen->file_path));
        }

        return Storage::disk('public')->download(
            $lamaranDokumen->file_path,
            $lamaranDokumen->file_original_name ?: basename($lamaranDokumen->file_path)
        );
    }

    public function review(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $draftLamaran = Lamaran::with(['jabatan.persyaratans', 'dokumens.pelamarDokumen'])
            ->where('user_id', $user->id)
            ->whereIn('status', [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS])
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran || ! $draftLamaran->jabatan) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu.');
        }

        $uploadedByPersyaratan = $draftLamaran->dokumens
            ->where('is_tambahan', false)
            ->keyBy('persyaratan_id');

        $requiredIds = $draftLamaran->jabatan->persyaratans
            ->where('wajib', true)
            ->pluck('id');

        if (! $requiredIds->every(fn ($id) => $uploadedByPersyaratan->has($id))) {
            return redirect()
                ->route('pelamar.registrasi.berkas')
                ->with('warning', 'Lengkapi seluruh dokumen wajib terlebih dahulu sebelum lanjut ke tahap Review.');
        }

        $tambahanDokumens = $draftLamaran->dokumens
            ->where('is_tambahan', true)
            ->values();

        return view('pelamar.registrasi.review', [
            'user' => $user,
            'lamaran' => $draftLamaran,
            'jabatan' => $draftLamaran->jabatan,
            'uploadedByPersyaratan' => $uploadedByPersyaratan,
            'tambahanDokumens' => $tambahanDokumens,
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isProfileComplete()) {
            return redirect()
                ->route('pelamar.registrasi.index')
                ->with('warning', 'Lengkapi data diri Anda terlebih dahulu sebelum melanjutkan proses registrasi.');
        }

        $draftLamaran = Lamaran::with(['jabatan.persyaratans', 'dokumens'])
            ->where('user_id', $user->id)
            ->whereIn('status', [Lamaran::STATUS_DRAFT, Lamaran::STATUS_PERBAIKAN_BERKAS])
            ->latest('updated_at')
            ->first();

        if (! $draftLamaran || ! $draftLamaran->jabatan) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Silakan pilih jabatan terlebih dahulu.');
        }

        if (! $draftLamaran->jabatan->isOpenForApplication()) {
            return redirect()
                ->route('pelamar.registrasi.jabatan')
                ->with('warning', 'Jabatan yang dipilih sudah ditutup atau di luar periode pendaftaran.');
        }

        $uploadedByPersyaratan = $draftLamaran->dokumens
            ->where('is_tambahan', false)
            ->keyBy('persyaratan_id');

        $requiredIds = $draftLamaran->jabatan->persyaratans
            ->where('wajib', true)
            ->pluck('id');

        if (! $requiredIds->every(fn ($id) => $uploadedByPersyaratan->has($id))) {
            return redirect()
                ->route('pelamar.registrasi.berkas')
                ->with('warning', 'Lengkapi seluruh dokumen wajib terlebih dahulu sebelum mengirim lamaran.');
        }

        $newStatus = $draftLamaran->status === Lamaran::STATUS_PERBAIKAN_BERKAS
            ? Lamaran::STATUS_PERBAIKAN_DIKIRIM
            : Lamaran::STATUS_REGISTRASI;

        $draftLamaran->update([
            'status' => $newStatus,
        ]);

        return redirect()
            ->route('pelamar.status.index')
            ->with('success', $newStatus === Lamaran::STATUS_PERBAIKAN_DIKIRIM
                ? 'Perbaikan lamaran berhasil dikirim.'
                : 'Lamaran berhasil dikirim.');
    }
}
