<?php

namespace App\Http\Controllers;

use App\Mail\KonfirmasiPertanyaanMail;
use App\Models\PengumumanDetail;
use App\Models\Pertanyaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman beranda.
     */
    public function index(): View
    {
        return view('home');
    }

    /**
     * Menampilkan halaman Pengumuman publik berisi daftar Detail Pengumuman
     * berstatus Terpublikasi dari database.
     */
    public function seleksi(): View
    {
        $pengumumans = PengumumanDetail::with(['pengumuman.jabatan'])
            ->publishedNow()
            ->latest('published_at')
            ->get();

        return view('seleksi', [
            'pengumumans' => $pengumumans,
        ]);
    }

    /**
     * Menampilkan halaman Arsip publik berisi Detail Pengumuman yang sudah selesai/diarsipkan.
     */
    public function arsip(): View
    {
        $arsips = PengumumanDetail::with(['pengumuman.jabatan'])
            ->archived()
            ->latest('published_at')
            ->get();

        return view('arsip', [
            'arsips' => $arsips,
        ]);
    }

    /**
     * Menampilkan halaman detail pengumuman publik (Terpublikasi atau Diarsipkan).
     */
    public function showPengumuman(PengumumanDetail $pengumumanDetail): View
    {
        if (! $pengumumanDetail->isPubliclyAccessible()) {
            abort(404);
        }

        $pengumumanDetail->increment('views_count');
        $pengumumanDetail->refresh();
        $pengumumanDetail->load('pengumuman.jabatan');

        return view('pengumuman-detail', [
            'pengumumanDetail' => $pengumumanDetail,
        ]);
    }

    /**
     * Mengunduh file PDF resmi milik Detail Pengumuman publik yang valid.
     */
    public function downloadPengumumanPdf(PengumumanDetail $pengumumanDetail): StreamedResponse
    {
        if (! $pengumumanDetail->isPubliclyAccessible()) {
            abort(404);
        }

        if (! $pengumumanDetail->file_pdf || ! Storage::disk('public')->exists($pengumumanDetail->file_pdf)) {
            abort(404, 'Dokumen PDF belum tersedia.');
        }

        $pengumumanDetail->increment('downloads_count');

        $downloadName = $pengumumanDetail->file_pdf_name
            ?: (Str::slug($pengumumanDetail->judul ?: 'pengumuman') . '.pdf');

        return Storage::disk('public')->download($pengumumanDetail->file_pdf, $downloadName);
    }

    /**
     * Menyimpan pertanyaan dari formulir halaman FAQ publik.
     */
    public function storePertanyaan(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'pertanyaan' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'pertanyaan.min' => 'Pertanyaan minimal 5 karakter.',
            'pertanyaan.max' => 'Pertanyaan maksimal 2000 karakter.',
        ]);

        if ($validator->fails()) {
            return redirect(route('dasar-hukum') . '#punya-pertanyaan')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $pertanyaan = Pertanyaan::create([
            'nama' => trim($validated['nama']),
            'email' => trim($validated['email']),
            'pertanyaan' => trim($validated['pertanyaan']),
            'status' => Pertanyaan::STATUS_BARU,
        ]);

        try {
            Mail::to($pertanyaan->email, $pertanyaan->nama)
                ->send(new KonfirmasiPertanyaanMail($pertanyaan));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email konfirmasi pertanyaan #' . $pertanyaan->id . ': ' . $e->getMessage());
        }

        return redirect(route('dasar-hukum') . '#punya-pertanyaan')
            ->with('pertanyaan_success', 'Pertanyaan Anda berhasil dikirim dan akan segera ditinjau oleh Panitia Seleksi.');
    }
}
