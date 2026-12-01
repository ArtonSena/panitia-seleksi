<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BalasanPertanyaanMail;
use App\Models\Pertanyaan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PertanyaanController extends Controller
{
    public function index(Request $request): View
    {
        $selectedStatus = $request->query('status', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = Pertanyaan::with('handler')->latest();

        if (in_array($selectedStatus, [Pertanyaan::STATUS_BARU, Pertanyaan::STATUS_SELESAI], true)) {
            $query->where('status', $selectedStatus);
        } else {
            $selectedStatus = 'semua';
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('pertanyaan', 'like', "%{$search}%");
            });
        }

        $pertanyaans = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Pertanyaan::count(),
            'baru' => Pertanyaan::where('status', Pertanyaan::STATUS_BARU)->count(),
            'selesai' => Pertanyaan::where('status', Pertanyaan::STATUS_SELESAI)->count(),
        ];

        return view('admin.pertanyaan.index', compact(
            'pertanyaans',
            'stats',
            'selectedStatus',
            'search'
        ));
    }

    public function update(Request $request, Pertanyaan $pertanyaan): RedirectResponse
    {
        $kirimEmail = $request->boolean('kirim_email');

        $validated = $request->validate([
            'status' => ['required', Rule::in([Pertanyaan::STATUS_BARU, Pertanyaan::STATUS_SELESAI])],
            'catatan_admin' => [$kirimEmail ? 'required' : 'nullable', 'string', 'max:2000'],
        ], [
            'status.required' => 'Status pertanyaan wajib dipilih.',
            'status.in' => 'Status pertanyaan tidak valid.',
            'catatan_admin.required' => 'Jawaban/catatan admin wajib diisi untuk mengirim balasan ke email penanya.',
            'catatan_admin.max' => 'Catatan admin maksimal 2000 karakter.',
        ]);

        $isSelesai = $kirimEmail || $validated['status'] === Pertanyaan::STATUS_SELESAI;

        $pertanyaan->update([
            'status' => $isSelesai ? Pertanyaan::STATUS_SELESAI : Pertanyaan::STATUS_BARU,
            'catatan_admin' => filled($validated['catatan_admin'] ?? null)
                ? trim((string) $validated['catatan_admin'])
                : null,
            'ditangani_oleh' => $isSelesai ? Auth::id() : null,
            'ditangani_at' => $isSelesai ? Carbon::now('Asia/Jakarta') : null,
        ]);

        $redirectQuery = array_filter([
            'status' => in_array($request->input('status_filter'), [Pertanyaan::STATUS_BARU, Pertanyaan::STATUS_SELESAI], true)
                ? $request->input('status_filter')
                : null,
            'q' => $request->input('q'),
            'page' => $request->input('page'),
        ], fn ($value) => filled($value));

        if ($kirimEmail) {
            try {
                Mail::to($pertanyaan->email, $pertanyaan->nama)
                    ->send(new BalasanPertanyaanMail($pertanyaan));

                if (config('mail.default') === 'log') {
                    return redirect()
                        ->route('admin.pertanyaan.index', $redirectQuery)
                        ->with('warning', 'Perubahan tersimpan, namun MAIL_MAILER pada .env masih bernilai "log" sehingga email hanya tercatat di storage/logs/laravel.log dan belum terkirim ke inbox ' . $pertanyaan->email . '.');
                }

                $pertanyaan->update([
                    'balasan_terkirim_at' => Carbon::now('Asia/Jakarta'),
                ]);

                return redirect()
                    ->route('admin.pertanyaan.index', $redirectQuery)
                    ->with('success', 'Perubahan disimpan dan balasan berhasil dikirim ke email ' . $pertanyaan->email . '.');
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email balasan pertanyaan #' . $pertanyaan->id . ': ' . $e->getMessage());

                return redirect()
                    ->route('admin.pertanyaan.index', $redirectQuery)
                    ->with('warning', 'Perubahan tersimpan, namun email gagal dikirim ke ' . $pertanyaan->email . ': ' . $e->getMessage());
            }
        }

        return redirect()
            ->route('admin.pertanyaan.index', $redirectQuery)
            ->with('success', 'Status dan catatan pertanyaan berhasil diperbarui.');
    }

    public function destroy(Request $request, Pertanyaan $pertanyaan): RedirectResponse
    {
        $pertanyaan->delete();

        return redirect()
            ->route('admin.pertanyaan.index', $request->only(['status', 'q', 'page']))
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }
}
