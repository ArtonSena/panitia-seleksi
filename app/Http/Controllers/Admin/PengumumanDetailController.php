<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\PengumumanDetail;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PengumumanDetailController extends Controller
{
    public function index(): View
    {
        $details = PengumumanDetail::with('pengumuman')
            ->latest('created_at')
            ->get();

        $serverTime = strtoupper(Carbon::now('Asia/Jakarta')->format('d M Y H:i:s'));

        return view('admin.pengumuman-detail.index', compact('details', 'serverTime'));
    }

    public function create(): View
    {
        $pengumumans = Pengumuman::orderBy('judul')
            ->get(['id', 'judul']);

        return view('admin.pengumuman-detail.create', compact('pengumumans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $filePath = null;
        $fileName = null;
        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $filePath = $file->store('pengumuman-detail', 'public');
            $fileName = $file->getClientOriginalName();
        }

        PengumumanDetail::create([
            'pengumuman_id' => $validated['pengumuman_id'],
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'file_pdf' => $filePath,
            'file_pdf_name' => $fileName,
            'published_at' => $validated['published_at'] ?? null,
            'unpublished_at' => $validated['unpublished_at'] ?? null,
            'is_draft' => $request->boolean('is_draft') || empty($validated['published_at']),
        ]);

        return redirect()
            ->route('admin.pengumuman-detail.index')
            ->with('success', 'Detail pengumuman berhasil disimpan.');
    }

    public function edit(PengumumanDetail $pengumumanDetail): View
    {
        $pengumumans = Pengumuman::orderBy('judul')
            ->get(['id', 'judul']);

        return view('admin.pengumuman-detail.edit', compact('pengumumanDetail', 'pengumumans'));
    }

    public function update(Request $request, PengumumanDetail $pengumumanDetail): RedirectResponse
    {
        $validated = $this->validatePayload($request);

        $filePath = $pengumumanDetail->file_pdf;
        $fileName = $pengumumanDetail->file_pdf_name;

        if ($request->hasFile('file_pdf')) {
            if ($filePath && Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
            $file = $request->file('file_pdf');
            $filePath = $file->store('pengumuman-detail', 'public');
            $fileName = $file->getClientOriginalName();
        }

        $pengumumanDetail->update([
            'pengumuman_id' => $validated['pengumuman_id'],
            'judul' => $validated['judul'],
            'isi' => $validated['isi'],
            'file_pdf' => $filePath,
            'file_pdf_name' => $fileName,
            'published_at' => $validated['published_at'] ?? null,
            'unpublished_at' => $validated['unpublished_at'] ?? null,
            'is_draft' => $request->boolean('is_draft') || empty($validated['published_at']),
        ]);

        return redirect()
            ->route('admin.pengumuman-detail.index')
            ->with('success', 'Detail pengumuman berhasil diperbarui.');
    }

    public function destroy(PengumumanDetail $pengumumanDetail): RedirectResponse
    {
        if ($pengumumanDetail->file_pdf && Storage::disk('public')->exists($pengumumanDetail->file_pdf)) {
            Storage::disk('public')->delete($pengumumanDetail->file_pdf);
        }

        $pengumumanDetail->delete();

        return redirect()
            ->route('admin.pengumuman-detail.index')
            ->with('success', 'Detail pengumuman berhasil dihapus.');
    }

    public function download(PengumumanDetail $pengumumanDetail): StreamedResponse
    {
        if (! $pengumumanDetail->file_pdf || ! Storage::disk('public')->exists($pengumumanDetail->file_pdf)) {
            abort(404, 'File PDF tidak ditemukan.');
        }

        $downloadName = $pengumumanDetail->file_pdf_name
            ?: (Str::slug($pengumumanDetail->judul ?: 'detail-pengumuman') . '.pdf');

        return Storage::disk('public')->download($pengumumanDetail->file_pdf, $downloadName);
    }

    /**
     * Validasi input form tambah & edit detail pengumuman.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'pengumuman_id' => ['required', 'integer', 'exists:pengumumans,id'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'published_at' => ['nullable', 'date'],
            'unpublished_at' => ['nullable', 'date'],
            'is_draft' => ['nullable', 'boolean'],
        ], [
            'judul.required' => 'Judul detail pengumuman wajib diisi.',
            'judul.max' => 'Judul maksimal 255 karakter.',
            'isi.required' => 'Isi detail pengumuman wajib diisi.',
            'pengumuman_id.required' => 'Pengumuman utama wajib dipilih.',
            'pengumuman_id.exists' => 'Pengumuman utama yang dipilih tidak valid.',
            'file_pdf.file' => 'Lampiran harus berupa file.',
            'file_pdf.mimes' => 'File lampiran harus berformat PDF.',
            'file_pdf.max' => 'Ukuran file PDF maksimal 5 MB.',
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

