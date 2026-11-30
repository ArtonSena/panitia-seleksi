<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Jadwal;
use App\Models\Pengumuman;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function home(): View
    {
        $openJabatans = Jabatan::where('status', Jabatan::STATUS_DIBUKA)
            ->orderBy('id')
            ->get();

        $announcements = Pengumuman::with(['details' => function ($query) {
            $query->whereNotNull('file_pdf')
                ->publishedNow()
                ->latest('published_at');
        }])
            ->publishedNow()
            ->latest('published_at')
            ->take(3)
            ->get();

        $upcomingJadwals = Jadwal::with('jabatan')
            ->upcomingWithinDays(15)
            ->get();

        return view('admin.home', compact('openJabatans', 'announcements', 'upcomingJadwals'));
    }

    public function index(): View
    {
        $pengumumans = Pengumuman::with('jabatan')
            ->latest('created_at')
            ->get();

        $stats = [
            'total' => $pengumumans->count(),
            'terjadwal' => $pengumumans->filter(fn (Pengumuman $item) => $item->status === Pengumuman::STATUS_TERJADWAL)->count(),
            'aktif' => $pengumumans->filter(fn (Pengumuman $item) => $item->status === Pengumuman::STATUS_TERPUBLIKASI)->count(),
            'kedaluwarsa' => $pengumumans->filter(fn (Pengumuman $item) => $item->status === Pengumuman::STATUS_KEDALUWARSA)->count(),
            'draft' => $pengumumans->filter(fn (Pengumuman $item) => $item->status === Pengumuman::STATUS_DRAFT)->count(),
        ];

        $serverTime = strtoupper(Carbon::now('Asia/Jakarta')->format('d M Y H:i:s'));

        return view('admin.pengumuman.index', compact('pengumumans', 'stats', 'serverTime'));
    }

    public function create(): View
    {
        $jabatans = Jabatan::where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('admin.pengumuman.create', compact('jabatans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('pengumuman', 'public');
        }

        Pengumuman::create([
            'user_id' => Auth::id(),
            'jabatan_id' => $validated['jabatan_id'] ?? null,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'gambar' => $gambarPath,
            'tahapan' => $validated['tahapan'],
            'published_at' => $validated['published_at'] ?? null,
            'unpublished_at' => $validated['unpublished_at'] ?? null,
            'is_draft' => empty($validated['published_at']),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil disimpan.');
    }

    public function edit(Pengumuman $pengumuman): View
    {
        $jabatans = Jabatan::where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('admin.pengumuman.edit', compact('pengumuman', 'jabatans'));
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $gambarPath = $pengumuman->gambar;
        if ($request->hasFile('gambar')) {
            if ($gambarPath && Storage::disk('public')->exists($gambarPath)) {
                Storage::disk('public')->delete($gambarPath);
            }
            $gambarPath = $request->file('gambar')->store('pengumuman', 'public');
        }

        $pengumuman->update([
            'jabatan_id' => $validated['jabatan_id'] ?? null,
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'gambar' => $gambarPath,
            'tahapan' => $validated['tahapan'],
            'published_at' => $validated['published_at'] ?? null,
            'unpublished_at' => $validated['unpublished_at'] ?? null,
            'is_draft' => empty($validated['published_at']),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        if ($pengumuman->gambar && Storage::disk('public')->exists($pengumuman->gambar)) {
            Storage::disk('public')->delete($pengumuman->gambar);
        }

        if ($pengumuman->dokumen_pdf && Storage::disk('public')->exists($pengumuman->dokumen_pdf)) {
            Storage::disk('public')->delete($pengumuman->dokumen_pdf);
        }

        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    /**
     * Validasi input form tambah & edit pengumuman.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:20480'],
            'tahapan' => ['required', 'string', 'max:255'],
            'jabatan_id' => ['nullable', 'integer', 'exists:jabatans,id'],
            'published_at' => ['nullable', 'date'],
            'unpublished_at' => ['nullable', 'date'],
        ], [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'judul.max' => 'Judul pengumuman maksimal 255 karakter.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 20 MB.',
            'tahapan.required' => 'Tahapan seleksi wajib diisi.',
            'tahapan.max' => 'Tahapan maksimal 255 karakter.',
            'jabatan_id.exists' => 'Jabatan yang dipilih tidak valid.',
            'published_at.date' => 'Format tanggal publish tidak valid.',
            'unpublished_at.date' => 'Format tanggal unpublish tidak valid.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $publishedRaw = $request->input('published_at');
            $unpublishedRaw = $request->input('unpublished_at');

            if (empty($publishedRaw) && !empty($unpublishedRaw)) {
                $validator->errors()->add(
                    'published_at',
                    'Tanggal publish wajib diisi jika tanggal unpublish ditentukan.'
                );
                return;
            }

            if (!empty($publishedRaw) && !empty($unpublishedRaw)) {
                $publishAt = Carbon::parse($publishedRaw, 'Asia/Jakarta');
                $unpublishAt = Carbon::parse($unpublishedRaw, 'Asia/Jakarta');

                if ($unpublishAt->lt($publishAt)) {
                    $validator->errors()->add(
                        'unpublished_at',
                        'Tanggal unpublish tidak boleh lebih awal daripada tanggal publish.'
                    );
                }
            }
        });

        return $validator->validate();
    }
}

