<?php

namespace App\Http\Controllers;

use App\Support\IntegrationLog;

abstract class Controller
{
    /**
     * Pesan sukses ala status bar SAP, ditambah daftar efek integrasi yang terjadi otomatis.
     */
    protected function done($redirect, string $message)
    {
        return $redirect->with('success', $message)->with('integration', app(IntegrationLog::class)->all());
    }
}
