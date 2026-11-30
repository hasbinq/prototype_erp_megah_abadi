<li>
    <div class="node {{ $node['current'] ? 'current' : '' }}">
        <span class="mod {{ $node['module'] }}">{{ $node['module'] }}</span>
        <span>
            <span class="small text-muted">{{ $node['label'] }}</span><br>
            @if ($node['url'])<a href="{{ $node['url'] }}" class="doc-no">{{ $node['number'] }}</a>@else<span class="doc-no">{{ $node['number'] }}</span>@endif
        </span>
        <span class="chip {{ in_array($node['status'], ['Open item', 'Belum PGI', 'Terbuka', 'Menunggu Produksi', 'Released']) ? 'amber' : '' }}">{{ $node['status'] }}</span>
        <span class="small text-muted">{{ $node['date'] }}</span>
    </div>
    @if ($node['children'])
        <ul>@foreach ($node['children'] as $child) @include('docflow.node', ['node' => $child]) @endforeach</ul>
    @endif
</li>
