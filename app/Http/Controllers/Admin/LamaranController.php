<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Lamaran;
use App\Models\LamaranDokumen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LamaranController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = (string) $request->query('status', 'semua');
        $selectedJabatanId = $request->query('jabatan_id', 'semua');
        $search = trim((string) $request->query('q', ''));
        $includeArchived = $request->boolean('include_archived');

        $baseQuery = Lamaran::with(['user', 'jabatan'])
            ->where('status', '!=', Lamaran::STATUS_DRAFT);

        if (! $includeArchived) {
            $baseQuery->whereHas('jabatan', function ($q) {
                $q->where('status', '!=', Jabatan::STATUS_SELESAI);
            });
        }

        $statsCollection = (clone $baseQuery)->get();

        $stats = [
            'total' => $statsCollection->count(),
            'perlu_review' => $statsCollection->filter(fn (Lamaran $item) => in_array(
                strtolower((string) $item->status),
                [Lamaran::STATUS_REGISTRASI, 'dikirim', Lamaran::STATUS_PERBAIKAN_DIKIRIM],
                true
            ))->count(),
            'diterima_panitia' => $statsCollection->filter(fn (Lamaran $item) => strtolower((string) $item->status) === Lamaran::STATUS_ADMINISTRASI_DITERIMA)->count(),
            'lolos_administrasi' => $statsCollection->filter(fn (Lamaran $item) => strtolower((string) $item->status) === Lamaran::STATUS_LOLOS_ADMINISTRASI)->count(),
            'gugur' => $statsCollection->filter(fn (Lamaran $item) => strtolower((string) $item->status) === Lamaran::STATUS_GUGUR)->count(),
        ];

        $query = clone $baseQuery;

        $statusOptions = Lamaran::statusOptions();
        if (array_key_exists($selectedStatus, $statusOptions)) {
            if ($selectedStatus === Lamaran::STATUS_REGISTRASI) {
                $query->whereIn('status', [Lamaran::STATUS_REGISTRASI, 'dikirim']);
            } else {
                $query->where('status', $selectedStatus);
            }
        } else {
            $selectedStatus = 'semua';
        }

        if ($selectedJabatanId !== 'semua' && is_numeric($selectedJabatanId)) {
            $query->where('jabatan_id', (int) $selectedJabatanId);
        } else {
            $selectedJabatanId = 'semua';
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('no_registrasi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQ) use ($search) {
                        $userQ->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $lamarans = $query->latest('updated_at')->paginate(15)->withQueryString();

        $jabatans = Jabatan::orderBy('id')->get();

        return view('admin.lamaran.index', compact(
            'lamarans',
            'stats',
            'statusOptions',
            'jabatans',
            'selectedStatus',
            'selectedJabatanId',
            'search',
            'includeArchived'
        ));
    }

    public function updateStatus(Request $request, Lamaran $lamaran): RedirectResponse
    {
        $statusKeys = array_keys(Lamaran::statusOptions());

        $validated = $request->validate([
            'status' => ['required', Rule::in($statusKeys)],
            'catatan' => ['required_if:status,' . Lamaran::STATUS_PERBAIKAN_BERKAS, 'nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status lamaran wajib dipilih.',
            'status.in' => 'Status lamaran tidak valid.',
            'catatan.required_if' => 'Catatan wajib diisi jika status Perbaikan Berkas.',
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $lamaran->update([
            'status' => $validated['status'],
            'catatan' => filled($validated['catatan'] ?? null)
                ? trim((string) $validated['catatan'])
                : null,
        ]);

        $redirectQuery = array_filter([
            'status' => $request->input('filter_status') !== 'semua' ? $request->input('filter_status') : null,
            'jabatan_id' => $request->input('filter_jabatan_id') !== 'semua' ? $request->input('filter_jabatan_id') : null,
            'q' => $request->input('filter_q'),
            'include_archived' => $request->boolean('filter_include_archived') ? '1' : null,
            'page' => $request->input('filter_page'),
        ], fn ($value) => filled($value));

        return redirect()
            ->route('admin.lamaran.index', $redirectQuery)
            ->with('success', 'Status lamaran ' . $lamaran->no_registrasi . ' berhasil diperbarui menjadi ' . $lamaran->status_label . '.');
    }

    public function dokumen(Lamaran $lamaran): View
    {
        if ($lamaran->status === Lamaran::STATUS_DRAFT) {
            abort(404);
        }

        $lamaran->load(['user', 'jabatan', 'dokumens.persyaratan']);

        $persyaratanDokumens = $lamaran->dokumens
            ->where('is_tambahan', false)
            ->values();

        $tambahanDokumens = $lamaran->dokumens
            ->where('is_tambahan', true)
            ->values();

        $allDocs = $lamaran->dokumens;

        $docStats = [
            'total' => $allDocs->count(),
            'pending' => $allDocs->filter(fn (LamaranDokumen $doc) => ($doc->status ?: LamaranDokumen::STATUS_PENDING) === LamaranDokumen::STATUS_PENDING)->count(),
            'approved' => $allDocs->filter(fn (LamaranDokumen $doc) => $doc->status === LamaranDokumen::STATUS_APPROVED)->count(),
            'rejected' => $allDocs->filter(fn (LamaranDokumen $doc) => $doc->status === LamaranDokumen::STATUS_REJECTED)->count(),
        ];

        return view('admin.lamaran.dokumen', compact(
            'lamaran',
            'persyaratanDokumens',
            'tambahanDokumens',
            'docStats'
        ));
    }

    public function updateDokumenStatus(Request $request, LamaranDokumen $lamaranDokumen): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                LamaranDokumen::STATUS_PENDING,
                LamaranDokumen::STATUS_APPROVED,
                LamaranDokumen::STATUS_REJECTED,
            ])],
            'catatan' => ['required_if:status,' . LamaranDokumen::STATUS_REJECTED, 'nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status dokumen wajib dipilih.',
            'status.in' => 'Status dokumen tidak valid.',
            'catatan.required_if' => 'Catatan wajib diisi jika dokumen ditolak (Rejected).',
            'catatan.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $catatan = filled($validated['catatan'] ?? null)
            ? trim((string) $validated['catatan'])
            : null;

        $lamaranDokumen->update([
            'status' => $validated['status'],
            'catatan' => $catatan,
        ]);

        if ($lamaranDokumen->pelamarDokumen) {
            $lamaranDokumen->pelamarDokumen->update([
                'status' => $validated['status'],
                'catatan' => $catatan,
            ]);
        }

        return redirect()
            ->route('admin.lamaran.dokumen', $lamaranDokumen->lamaran_id)
            ->with('success', 'Status dokumen "' . $lamaranDokumen->nama_dokumen . '" berhasil disimpan (' . $validated['status'] . ').');
    }

    public function viewDokumenFile(Request $request, LamaranDokumen $lamaranDokumen): StreamedResponse|BinaryFileResponse
    {
        if (! $lamaranDokumen->hasFile()) {
            abort(404, 'File dokumen tidak ditemukan.');
        }

        if ($request->boolean('preview')) {
            return response()->file(Storage::disk('public')->path($lamaranDokumen->file_path));
        }

        return Storage::disk('public')->download(
            $lamaranDokumen->file_path,
            $lamaranDokumen->file_original_name ?: basename($lamaranDokumen->file_path)
        );
    }
}

