<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModeController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mode' => ['required', 'in:masuk,pulang'],
        ]);

        Pengaturan::set('mode_presensi', $data['mode']);

        $label = $data['mode'] === 'masuk' ? 'Datang' : 'Pulang';

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Mode presensi diubah ke '.$label.'.');
    }
}