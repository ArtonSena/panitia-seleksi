<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\LamaranDokumen;
use App\Models\PelamarDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DokumenController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $lamarans = Lamaran::with(['jabatan', 'dokumens'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->get();

        $dokumenPribadi = PelamarDokumen::where('user_id', $user->id)
            ->latest('created_at')
            ->get();

        return view('pelamar.dokumen.index', [
            'user' => $user,
            'lamarans' => $lamarans,
            'dokumenPribadi' => $dokumenPribadi,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf,xls,xlsx,jpg,jpeg,png', 'max:20480'],
        ], [
            'nama_dokumen.required' => 'Jenis dokumen wajib diisi.',
            'nama_dokumen.max' => 'Jenis dokumen maksimal 255 karakter.',
            'file.required' => 'File dokumen wajib dipilih.',
            'file.file' => 'Lampiran harus berupa file.',
            'file.mimes' => 'Format file harus PDF, XLS, XLSX, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store('pelamar-dokumen', 'public');

        PelamarDokumen::create([
            'user_id' => $request->user()->id,
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'file_path' => $path,
            'file_original_name' => $file->getClientOriginalName(),
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('pelamar.dokumen.index')
            ->with('success', 'Berkas berhasil diunggah.');
    }

    public function update(Request $request, PelamarDokumen $pelamarDokumen): RedirectResponse
    {
        if ($pelamarDokumen->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:255'],
            'file' => ['nullable', 'file', 'mimes:pdf,xls,xlsx,jpg,jpeg,png', 'max:20480'],
        ], [
            'nama_dokumen.required' => 'Jenis dokumen wajib diisi.',
            'file.mimes' => 'Format file harus PDF, XLS, XLSX, JPG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $filePath = $pelamarDokumen->file_path;
        $originalName = $pelamarDokumen->file_original_name;

        if ($request->hasFile('file')) {
            $isUsedInLamaran = LamaranDokumen::where('file_path', $filePath)->exists();
            if (! $isUsedInLamaran && $filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            $file = $request->file('file');
            $filePath = $file->store('pelamar-dokumen', 'public');
            $originalName = $file->getClientOriginalName();
        }

        $pelamarDokumen->update([
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'file_path' => $filePath,
            'file_original_name' => $originalName,
        ]);

        return redirect()
            ->route('pelamar.dokumen.index')
            ->with('success', 'Berkas berhasil diperbarui.');
    }

    public function destroy(Request $request, PelamarDokumen $pelamarDokumen): RedirectResponse
    {
        if ($pelamarDokumen->user_id !== $request->user()->id) {
            abort(403);
        }

        $isUsedInLamaran = LamaranDokumen::where('file_path', $pelamarDokumen->file_path)->exists();
        if (! $isUsedInLamaran && $pelamarDokumen->file_path && Storage::disk('public')->exists($pelamarDokumen->file_path)) {
            Storage::disk('public')->delete($pelamarDokumen->file_path);
        }

        $pelamarDokumen->delete();

        return redirect()
            ->route('pelamar.dokumen.index')
            ->with('success', 'Berkas berhasil dihapus.');
    }

    public function download(Request $request, PelamarDokumen $pelamarDokumen): StreamedResponse
    {
        if ($pelamarDokumen->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! $pelamarDokumen->hasFile()) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $pelamarDokumen->file_path,
            $pelamarDokumen->file_original_name ?: basename($pelamarDokumen->file_path)
        );
    }
}

