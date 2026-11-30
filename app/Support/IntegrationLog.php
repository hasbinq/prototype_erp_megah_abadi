<?php

namespace App\Support;

/**
 * Pola Singleton (didaftarkan sebagai singleton di AppServiceProvider):
 * mengumpulkan pesan integrasi selama satu request, mis.
 * "I3 MM->FI: dokumen FI 100000001 diposting", lalu ditampilkan di status bar.
 */
class IntegrationLog
{
    private array $messages = [];

    public function add(string $integration, string $message): void
    {
        $this->messages[] = ['tag' => $integration, 'text' => $message];
    }

    public function all(): array
    {
        return $this->messages;
    }

    public function clear(): void
    {
        $this->messages = [];
    }
}
