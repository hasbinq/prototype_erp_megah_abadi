<?php

namespace App\Services;

use App\Models\Billing;
use App\Models\CoDocument;
use App\Models\Delivery;
use App\Models\DocumentLink;
use App\Models\FiDocument;
use App\Models\Invoice;
use App\Models\MaterialDocument;
use App\Models\Payment;
use App\Models\PlannedOrder;
use App\Models\ProductionOrder;
use App\Models\PurchaseOrder;
use App\Models\PurchaseRequisition;
use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Model;

/**
 * Document flow lintas modul (VF03 / ME23N "Display document flow").
 * Setiap integrasi mencatat pasangan dokumen asal -> dokumen tujuan di tabel document_links.
 */
class DocumentFlowService
{
    public const TYPES = [
        'SO' => [SalesOrder::class, 'Sales Order', 'SD'],
        'PLO' => [PlannedOrder::class, 'Planned Order', 'PP'],
        'PRD' => [ProductionOrder::class, 'Production Order', 'PP'],
        'PR' => [PurchaseRequisition::class, 'Purchase Requisition', 'MM'],
        'PO' => [PurchaseOrder::class, 'Purchase Order', 'MM'],
        'MAT' => [MaterialDocument::class, 'Material Document', 'MM'],
        'INV' => [Invoice::class, 'Invoice', 'MM'],
        'DLV' => [Delivery::class, 'Outbound Delivery', 'SD'],
        'BIL' => [Billing::class, 'Billing Document', 'SD'],
        'FI' => [FiDocument::class, 'Dokumen FI', 'FI'],
        'CO' => [CoDocument::class, 'Dokumen CO', 'CO'],
        'PAY' => [Payment::class, 'Pembayaran', 'FI'],
    ];

    public static function typeOf(Model $model): string
    {
        foreach (self::TYPES as $code => [$class]) {
            if ($model instanceof $class) {
                return $code;
            }
        }

        throw new \InvalidArgumentException('Tipe dokumen tidak dikenal: '.get_class($model));
    }

    public static function link(Model $source, Model $target, ?string $note = null): void
    {
        DocumentLink::firstOrCreate([
            'source_type' => self::typeOf($source), 'source_id' => $source->getKey(),
            'target_type' => self::typeOf($target), 'target_id' => $target->getKey(),
        ], ['note' => $note]);
    }

    public static function find(string $type, int $id): ?Model
    {
        $class = self::TYPES[$type][0] ?? null;

        return $class ? $class::find($id) : null;
    }

    /** Cari dokumen akar (naik terus lewat dokumen asal). */
    public function root(string $type, int $id): array
    {
        $seen = [];
        while (true) {
            $key = $type.':'.$id;
            if (isset($seen[$key])) {
                break;
            }
            $seen[$key] = true;
            $parent = DocumentLink::where('target_type', $type)->where('target_id', $id)->orderBy('id')->first();
            if (! $parent) {
                break;
            }
            [$type, $id] = [$parent->source_type, $parent->source_id];
        }

        return [$type, $id];
    }

    /** Bangun pohon document flow dari dokumen mana pun. */
    public function tree(string $type, int $id): array
    {
        [$rootType, $rootId] = $this->root($type, $id);
        $visited = [];

        return $this->node($rootType, $rootId, $visited, $type.':'.$id);
    }

    private function node(string $type, int $id, array &$visited, string $current): array
    {
        $visited[$type.':'.$id] = true;
        $model = self::find($type, $id);
        $children = [];
        foreach (DocumentLink::where('source_type', $type)->where('source_id', $id)->orderBy('id')->get() as $link) {
            if (! isset($visited[$link->target_type.':'.$link->target_id])) {
                $children[] = $this->node($link->target_type, $link->target_id, $visited, $current);
            }
        }

        return [
            'type' => $type,
            'id' => $id,
            'label' => self::TYPES[$type][1],
            'module' => self::TYPES[$type][2],
            'number' => $this->numberOf($type, $model),
            'date' => $this->dateOf($model),
            'status' => $this->statusOf($type, $model),
            'url' => $this->urlOf($type, $model),
            'current' => $current === $type.':'.$id,
            'children' => $children,
        ];
    }

    private function numberOf(string $type, ?Model $m): string
    {
        if (! $m) {
            return '(terhapus)';
        }

        return match ($type) {
            'PAY' => $m->fiDocument->number,
            default => $m->number,
        };
    }

    private function dateOf(?Model $m): ?string
    {
        return $m?->created_at?->format('d.m.Y H:i');
    }

    public function statusOf(string $type, ?Model $m): string
    {
        if (! $m) {
            return '-';
        }

        return match ($type) {
            'SO' => $m->statusLabel(),
            'PLO' => $m->status === 'OPEN' ? 'Terbuka' : 'Dikonversi',
            'PRD' => $m->statusLabel(),
            'PR' => $m->status === 'OPEN' ? 'Terbuka' : 'Sudah di-PO',
            'PO' => ['OPEN' => 'Terbuka', 'PARTIAL' => 'GR sebagian', 'RECEIVED' => 'Diterima', 'INVOICED' => 'Ditagih', 'PAID' => 'Lunas'][$m->status] ?? $m->status,
            'MAT' => 'Mvt '.$m->movement_type,
            'INV', 'BIL' => $m->isPaid() ? 'Cleared' : 'Open item',
            'DLV' => ['CREATED' => 'Belum PGI', 'PGI' => 'Goods issue', 'BILLED' => 'Completed'][$m->status] ?? $m->status,
            'FI' => 'Posted',
            'CO' => 'Posted',
            'PAY' => 'Completed',
            default => '-',
        };
    }

    private function urlOf(string $type, ?Model $m): ?string
    {
        if (! $m) {
            return null;
        }

        return match ($type) {
            'SO' => route('sd.so.show', $m),
            'PLO' => route('pp.md04', ['material' => $m->material->code]),
            'PRD' => route('pp.prodorder.show', $m),
            'PR' => route('mm.pr.index'),
            'PO' => route('mm.po.show', $m),
            'MAT' => route('mm.matdoc.show', $m),
            'INV' => route('mm.invoice.show', $m),
            'DLV' => route('sd.delivery.show', $m),
            'BIL' => route('sd.billing.show', $m),
            'FI' => route('fi.documents.show', $m),
            'CO' => route('co.documents.show', $m),
            'PAY' => route('fi.documents.show', $m->fi_document_id),
            default => null,
        };
    }
}
