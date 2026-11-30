<?php

namespace App\Http\Controllers;

use App\Models\NumberRange;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function settings()
    {
        return view('admin.settings', [
            'settings' => Setting::orderBy('key')->get(),
            'ranges' => NumberRange::orderBy('object')->get(),
        ]);
    }

    public function saveSettings(Request $request)
    {
        $data = $request->validate(['tax_rate' => 'required|numeric|min:0|max:100'], [], ['tax_rate' => 'tarif PPN']);
        Setting::where('key', 'tax_rate')->update(['value' => $data['tax_rate']]);

        return back()->with('success', 'Tarif PPN disimpan: '.$data['tax_rate'].'%.');
    }

    /** Reset demo: hapus semua transaksi dan isi ulang data contoh (migrate:fresh --seed). */
    public function reset(Request $request)
    {
        $request->validate(['confirm' => 'required|in:RESET'], ['confirm.in' => 'Ketik RESET untuk konfirmasi.']);
        Auth::logout();
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Data demo sudah di-reset. Silakan login lagi.');
    }
}
