<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Galat bisnis ala SAP (mis. stok tidak cukup, balance tidak nol).
 * Ditangkap di bootstrap/app.php dan ditampilkan di status bar.
 */
class ErpException extends RuntimeException
{
}
