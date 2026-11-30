<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Persyaratan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PersyaratanController extends Controller
{
    private const ALLOWED_TAGS = '<b><strong><i><em><u><br>';

    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', 'active');
        if (! in_array($filter, ['active', 'closed'], true)) {
            $filter = 'active';
        }

        $activeStatuses = [Jabatan::STATUS_DRAFT, Jabatan::STATUS_DIBUKA];
        $closedStatuses = [Jabatan::STATUS_DITUTUP, Jabatan::STATUS_SELESAI];

        $activeCount = Jabatan::whereIn('status', $activeStatuses)->count();
        $closedCount = Jabatan::whereIn('status', $closedStatuses)->count();

        $targetStatuses = $filter === 'closed' ? $closedStatuses : $activeStatuses;

        $jabatans = Jabatan::with('persyaratans')
            ->whereIn('status', $targetStatuses)
            ->orderBy('id')
            ->get();

        $openJabatanId = $request->query('jabatan')
            ? (int) $request->query('jabatan')
            : null;

        return view('admin.persyaratan.index', [
            'jabatans' => $jabatans,
            'filter' => $filter,
            'activeCount' => $activeCount,
            'closedCount' => $closedCount,
            'openJabatanId' => $openJabatanId,
        ]);
    }

    public function store(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string'],
            'keterangan' => ['nullable', 'string'],
            'wajib' => ['nullable', 'boolean'],
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
        ]);

        $sanitizedNama = trim(strip_tags($validated['nama_dokumen'], self::ALLOWED_TAGS));
        if (trim(strip_tags($sanitizedNama)) === '') {
            return redirect()
                ->route('admin.persyaratan.index', [
                    'filter' => $this->filterForJabatan($jabatan),
                    'jabatan' => $jabatan->id,
                ])
                ->withErrors(['nama_dokumen' => 'Nama dokumen wajib diisi.'])
                ->withInput();
        }

        Persyaratan::create([
            'jabatan_id' => $jabatan->id,
            'nama_dokumen' => $sanitizedNama,
            'keterangan' => isset($validated['keterangan']) && trim($validated['keterangan']) !== ''
                ? trim($validated['keterangan'])
                : null,
            'wajib' => $request->boolean('wajib'),
        ]);

        return redirect()
            ->route('admin.persyaratan.index', [
                'filter' => $this->filterForJabatan($jabatan),
                'jabatan' => $jabatan->id,
            ])
            ->with('success', 'Dokumen persyaratan berhasil ditambahkan.');
    }

    public function uploadTemplate(Request $request, Jabatan $jabatan): RedirectResponse
    {
        $validated = $request->validate([
            'persyaratan_id' => ['required', 'integer', 'exists:persyaratans,id'],
            'template_file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,docx,xls,xlsx', 'max:20480'],
        ], [
            'persyaratan_id.required' => 'Silakan pilih dokumen terlebih dahulu.',
            'persyaratan_id.exists' => 'Dokumen yang dipilih tidak valid.',
            'template_file.required' => 'File template wajib dipilih.',
            'template_file.file' => 'Lampiran harus berupa file.',
            'template_file.mimes' => 'Format file harus PDF, JPG, PNG, DOCX, XLS, atau XLSX.',
            'template_file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $persyaratan = Persyaratan::where('id', $validated['persyaratan_id'])
            ->where('jabatan_id', $jabatan->id)
            ->firstOrFail();

        if ($persyaratan->template_path && Storage::disk('public')->exists($persyaratan->template_path)) {
            Storage::disk('public')->delete($persyaratan->template_path);
        }

        $file = $request->file('template_file');
        $path = $file->store('persyaratan-templates', 'public');

        $persyaratan->update([
            'template_path' => $path,
            'template_original_name' => $file->getClientOriginalName(),
        ]);

        return redirect()
            ->route('admin.persyaratan.index', [
                'filter' => $this->filterForJabatan($jabatan),
                'jabatan' => $jabatan->id,
            ])
            ->with('success', 'Template dokumen berhasil diunggah.');
    }

    public function edit(Persyaratan $persyaratan): View
    {
        $persyaratan->load('jabatan');

        return view('admin.persyaratan.edit', [
            'persyaratan' => $persyaratan,
            'backUrl' => route('admin.persyaratan.index', [
                'filter' => $this->filterForJabatan($persyaratan->jabatan),
                'jabatan' => $persyaratan->jabatan_id,
            ]),
        ]);
    }

    public function update(Request $request, Persyaratan $persyaratan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string'],
            'keterangan' => ['nullable', 'string'],
            'wajib' => ['nullable', 'boolean'],
            'template_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,docx,xls,xlsx', 'max:20480'],
        ], [
            'nama_dokumen.required' => 'Nama dokumen wajib diisi.',
            'template_file.file' => 'Lampiran harus berupa file.',
            'template_file.mimes' => 'Format file harus PDF, JPG, PNG, DOCX, XLS, atau XLSX.',
            'template_file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $sanitizedNama = trim(strip_tags($validated['nama_dokumen'], self::ALLOWED_TAGS));
        if (trim(strip_tags($sanitizedNama)) === '') {
            return back()
                ->withErrors(['nama_dokumen' => 'Nama dokumen wajib diisi.'])
                ->withInput();
        }

        $templatePath = $persyaratan->template_path;
        $templateOriginalName = $persyaratan->template_original_name;

        if ($request->hasFile('template_file')) {
            if ($templatePath && Storage::disk('public')->exists($templatePath)) {
                Storage::disk('public')->delete($templatePath);
            }
            $file = $request->file('template_file');
            $templatePath = $file->store('persyaratan-templates', 'public');
            $templateOriginalName = $file->getClientOriginalName();
        }

        $persyaratan->update([
            'nama_dokumen' => $sanitizedNama,
            'keterangan' => isset($validated['keterangan']) && trim($validated['keterangan']) !== ''
                ? trim($validated['keterangan'])
                : null,
            'wajib' => $request->boolean('wajib'),
            'template_path' => $templatePath,
            'template_original_name' => $templateOriginalName,
        ]);

        $persyaratan->load('jabatan');

        return redirect()
            ->route('admin.persyaratan.index', [
                'filter' => $this->filterForJabatan($persyaratan->jabatan),
                'jabatan' => $persyaratan->jabatan_id,
            ])
            ->with('success', 'Dokumen persyaratan berhasil diperbarui.');
    }

    public function destroy(Persyaratan $persyaratan): RedirectResponse
    {
        $jabatan = $persyaratan->jabatan;

        if ($persyaratan->template_path && Storage::disk('public')->exists($persyaratan->template_path)) {
            Storage::disk('public')->delete($persyaratan->template_path);
        }

        $persyaratan->delete();

        return redirect()
            ->route('admin.persyaratan.index', [
                'filter' => $this->filterForJabatan($jabatan),
                'jabatan' => $jabatan->id,
            ])
            ->with('success', 'Dokumen persyaratan berhasil dihapus.');
    }

    public function downloadTemplate(Persyaratan $persyaratan): StreamedResponse
    {
        if (! $persyaratan->hasTemplateFile()) {
            abort(404, 'File template tidak ditemukan.');
        }

        $downloadName = $persyaratan->template_original_name ?: basename($persyaratan->template_path);

        return Storage::disk('public')->download($persyaratan->template_path, $downloadName);
    }

    private function filterForJabatan(Jabatan $jabatan): string
    {
        return in_array($jabatan->status, [Jabatan::STATUS_DITUTUP, Jabatan::STATUS_SELESAI], true)
            ? 'closed'
            : 'active';
    }
}

