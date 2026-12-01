<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatusController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $submittedLamarans = Lamaran::with('jabatan')
            ->where('user_id', $user->id)
            ->where('status', '!=', 'draft')
            ->latest('updated_at')
            ->get();

        $draftLamaran = Lamaran::with('jabatan')
            ->where('user_id', $user->id)
            ->where('status', 'draft')
            ->latest('updated_at')
            ->first();

        return view('pelamar.status.index', [
            'user' => $user,
            'submittedLamarans' => $submittedLamarans,
            'draftLamaran' => $draftLamaran,
        ]);
    }

    public function kirimPerbaikan(Request $request, Lamaran $lamaran): RedirectResponse
    {
        if ($lamaran->user_id !== $request->user()->id) {
            abort(403);
        }

        if (! in_array(strtolower((string) $lamaran->status), ['perbaikan_berkas', 'perbaikan'], true)) {
            return redirect()
                ->route('pelamar.status.index')
                ->with('warning', 'Lamaran ini tidak sedang dalam status Perbaikan Berkas.');
        }

        $lamaran->update([
            'status' => Lamaran::STATUS_PERBAIKAN_DIKIRIM,
        ]);

        return redirect()
            ->route('pelamar.status.index')
            ->with('success', 'Perbaikan lamaran berhasil dikirim.');
    }
}

