<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(): View
    {
        $jadwals = Jadwal::with('jabatan')
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        $stats = [
            'total' => $jadwals->count(),
            'terjadwal' => $jadwals->filter(fn (Jadwal $item) => $item->status === Jadwal::STATUS_TERJADWAL)->count(),
            'berlangsung' => $jadwals->filter(fn (Jadwal $item) => $item->status === Jadwal::STATUS_BERLANGSUNG)->count(),
            'selesai' => $jadwals->filter(fn (Jadwal $item) => $item->status === Jadwal::STATUS_SELESAI)->count(),
        ];

        return view('admin.jadwal.index', compact('jadwals', 'stats'));
    }

    public function create(): View
    {
        $jabatans = Jabatan::orderBy('id')->get();

        return view('admin.jadwal.create', compact('jabatans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        Jadwal::create([
            'jabatan_id' => $validated['jabatan_id'] ?? null,
            'user_id' => Auth::id(),
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'lokasi' => $validated['lokasi'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'tautan_zoom' => $validated['tautan_zoom'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal ujian berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        $jabatans = Jabatan::orderBy('id')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'jabatans'));
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $jadwal->update([
            'jabatan_id' => $validated['jabatan_id'] ?? null,
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'lokasi' => $validated['lokasi'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'tautan_zoom' => $validated['tautan_zoom'] ?? null,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal ujian berhasil dihapus.');
    }

    /**
     * Validasi form tambah & edit jadwal.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'jabatan_id' => ['nullable', 'integer', 'exists:jabatans,id'],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date'],
            'tautan_zoom' => ['nullable', 'url', 'max:500'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'nama_kegiatan.max' => 'Nama kegiatan maksimal 255 karakter.',
            'jabatan_id.exists' => 'Jabatan yang dipilih tidak valid.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'lokasi.max' => 'Lokasi maksimal 255 karakter.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'tautan_zoom.url' => 'Tautan Zoom harus berupa URL yang valid (contoh: https://zoom.us/...).',
            'tautan_zoom.max' => 'Tautan Zoom maksimal 500 karakter.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $startRaw = $request->input('tanggal_mulai');
            $endRaw = $request->input('tanggal_selesai');

            if (! empty($startRaw) && ! empty($endRaw)) {
                $start = Carbon::parse($startRaw, 'Asia/Jakarta');
                $end = Carbon::parse($endRaw, 'Asia/Jakarta');

                if ($end->lt($start)) {
                    $validator->errors()->add(
                        'tanggal_selesai',
                        'Tanggal selesai tidak boleh lebih awal daripada tanggal mulai.'
                    );
                }
            }
        });

        return $validator->validate();
    }
}

