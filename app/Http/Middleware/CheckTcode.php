<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Hak akses per T-code: user hanya bisa membuka transaksi modulnya (ADMIN semua).
 * Pemakaian di route: ->middleware('tcode:VA01')
 */
class CheckTcode
{
    public function handle(Request $request, Closure $next, string $tcode)
    {
        if (! $request->user()?->canTcode($tcode)) {
            return redirect()->route('dashboard')
                ->with('error', "Anda tidak punya otorisasi untuk transaksi {$tcode}.");
        }
        $request->attributes->set('tcode', $tcode);

        return $next($request);
    }
}
