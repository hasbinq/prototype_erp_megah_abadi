<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Kolom T-code ala SAP GUI: "VA01", "/nVA01" (layar yang sama), "/oVA01" (jendela baru), "/n" (kembali ke menu).
 */
class TcodeController extends Controller
{
    public function go(Request $request)
    {
        $raw = strtoupper(trim((string) $request->query('code')));
        $newWindow = str_starts_with($raw, '/O');
        $code = preg_replace('#^/(N|O)#', '', $raw);

        if ($code === '' || $code === 'SESSION_MANAGER') {
            return redirect()->route('dashboard');
        }
        $def = (config('erp.tcodes')[$code] ?? null);
        if (! $def) {
            return back()->with('error', "Transaksi {$code} tidak ada.");
        }
        if (! $request->user()->canTcode($code)) {
            return back()->with('error', "Anda tidak punya otorisasi untuk transaksi {$code}.");
        }

        return redirect()->route($def['route'])->with('new_window', $newWindow);
    }

    public function toggleFavorite(Request $request)
    {
        $code = strtoupper((string) $request->input('tcode'));
        abort_unless((config('erp.tcodes')[$code] ?? null), 404);
        $fav = $request->user()->favorites()->where('tcode', $code)->first();
        if ($fav) {
            $fav->delete();
            $msg = "{$code} dihapus dari Favorites.";
        } else {
            $request->user()->favorites()->create(['tcode' => $code]);
            $msg = "{$code} ditambahkan ke Favorites.";
        }

        return back()->with('success', $msg);
    }
}
