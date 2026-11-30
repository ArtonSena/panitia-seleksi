<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JabatanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $total = Jabatan::count();
        $draft = Jabatan::where('status', Jabatan::STATUS_DRAFT)->count();
        $dibuka = Jabatan::where('status', Jabatan::STATUS_DIBUKA)->count();
        $ditutup = Jabatan::where('status', Jabatan::STATUS_DITUTUP)->count();
        $selesai = Jabatan::where('status', Jabatan::STATUS_SELESAI)->count();
        $active = $draft + $dibuka;

        $query = Jabatan::with('persyaratans')->withCount('lamarans');

        if ($statusFilter === 'active') {
            $query->whereIn('status', [Jabatan::STATUS_DRAFT, Jabatan::STATUS_DIBUKA]);
        } elseif (in_array($statusFilter, [
            Jabatan::STATUS_DRAFT,
            Jabatan::STATUS_DIBUKA,
            Jabatan::STATUS_DITUTUP,
            Jabatan::STATUS_SELESAI,
        ], true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('instansi', 'like', "%{$search}%");
            });
        }

        $jabatans = $query->orderBy('id')->get();

        return view('admin.jabatan.index', [
            'jabatans' => $jabatans,
            'stats' => compact('total', 'draft', 'dibuka', 'ditutup', 'selesai', 'active'),
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.jabatan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        Jabatan::create([
            'nama' => $validated['nama'],
            'instansi' => $validated['instansi'],
            'syarat_minimal_golongan' => $validated['syarat_minimal_golongan'] ?? null,
            'kuota' => (int) $validated['kuota'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'status' => $validated['status'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.jabatan.index')
            ->with('success', 'Formasi jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan): View
    {
        return view('admin.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $jabatan->update([
            'nama' => $validated['nama'],
            'instansi' => $validated['instansi'],
            'syarat_minimal_golongan' => $validated['syarat_minimal_golongan'] ?? null,
            'kuota' => (int) $validated['kuota'],
            'tanggal_mulai' => $validated['tanggal_mulai'] ?? null,
            'tanggal_selesai' => $validated['tanggal_selesai'] ?? null,
            'status' => $validated['status'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()
            ->route('admin.jabatan.index')
            ->with('success', 'Formasi jabatan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Jabatan::STATUS_DRAFT,
                Jabatan::STATUS_DIBUKA,
                Jabatan::STATUS_DITUTUP,
                Jabatan::STATUS_SELESAI,
            ])],
        ]);

        $jabatan->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.jabatan.index', $request->only(['status_filter', 'q']))
            ->with('success', 'Status formasi jabatan "' . $jabatan->nama . '" diubah menjadi ' . $jabatan->status_label . '.');
    }

    public function destroy(Jabatan $jabatan): RedirectResponse
    {
        if ($jabatan->lamarans()->exists()) {
            return redirect()
                ->route('admin.jabatan.index')
                ->with('error', 'Jabatan tidak dapat dihapus karena sudah memiliki data lamaran pelamar. Ubah status menjadi Ditutup atau Selesai.');
        }

        $jabatan->delete();

        return redirect()
            ->route('admin.jabatan.index')
            ->with('success', 'Formasi jabatan berhasil dihapus.');
    }

    /**
     * Validasi form tambah & edit jabatan.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'nama' => ['required', 'string', 'max:255'],
            'instansi' => ['required', 'string', 'max:255'],
            'syarat_minimal_golongan' => ['nullable', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:0'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'status' => ['required', Rule::in([
                Jabatan::STATUS_DRAFT,
                Jabatan::STATUS_DIBUKA,
                Jabatan::STATUS_DITUTUP,
                Jabatan::STATUS_SELESAI,
            ])],
            'deskripsi' => ['nullable', 'string'],
        ], [
            'nama.required' => 'Nama jabatan wajib diisi.',
            'nama.max' => 'Nama jabatan maksimal 255 karakter.',
            'instansi.required' => 'Instansi atau BUMD wajib diisi.',
            'instansi.max' => 'Instansi maksimal 255 karakter.',
            'kuota.required' => 'Kuota wajib diisi.',
            'kuota.integer' => 'Kuota harus berupa angka.',
            'kuota.min' => 'Kuota minimal 0.',
            'tanggal_mulai.date' => 'Format tanggal mulai tidak valid.',
            'tanggal_selesai.date' => 'Format tanggal selesai tidak valid.',
            'status.required' => 'Status formasi wajib dipilih.',
            'status.in' => 'Status formasi tidak valid.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $startRaw = $request->input('tanggal_mulai');
            $endRaw = $request->input('tanggal_selesai');

            if (!empty($startRaw) && !empty($endRaw)) {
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

