{{-- Tabel baris jurnal FI: $doc (FiDocument dengan lines.account) --}}
<div class="table-responsive"><table class="table table-erp">
    <thead><tr><th>Ln</th><th>Akun</th><th>Nama akun</th><th class="num">Debit</th><th class="num">Kredit</th><th>Partner / objek</th><th>Keterangan</th></tr></thead>
    <tbody>
    @foreach ($doc->lines as $l)
        <tr><td class="mono">{{ $l->line_no }}</td><td class="mono fw-bold">{{ $l->gl_account }}</td><td>{{ $l->account->name }}</td>
            <td class="num">{{ $l->dc === 'D' ? rupiah($l->amount) : '' }}</td><td class="num">{{ $l->dc === 'C' ? rupiah($l->amount) : '' }}</td>
            <td class="small">
                {{ $l->vendor?->code }}{{ $l->customer?->code }}
                @if($l->cost_center)<span class="chip navy">{{ $l->cost_center }}</span>@endif
                @if($l->profit_center)<span class="chip gray">{{ $l->profit_center }}</span>@endif
                @if($l->is_open_item)<span class="chip {{ $l->clearing_document_id ? '' : 'amber' }}">{{ $l->clearing_document_id ? 'cleared' : 'open item' }}</span>@endif
            </td>
            <td class="small text-muted">{{ $l->text }}</td></tr>
    @endforeach
    </tbody>
    <tfoot><tr><td colspan="3">Total (balance {{ rupiah($doc->lines->sum(fn ($l) => $l->signedAmount())) }})</td><td class="num">{{ rupiah($doc->lines->where('dc', 'D')->sum('amount')) }}</td><td class="num">{{ rupiah($doc->lines->where('dc', 'C')->sum('amount')) }}</td><td colspan="2"></td></tr></tfoot>
</table></div>
