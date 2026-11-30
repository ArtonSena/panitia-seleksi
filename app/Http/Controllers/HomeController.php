<?php

namespace App\Http\Controllers;

use App\Models\PengumumanDetail;
use Illuminate\Support\Facades\Storage;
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
}
