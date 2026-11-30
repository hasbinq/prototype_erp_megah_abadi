@props(['steps', 'title' => 'Progress document flow'])
{{-- steps: [['label' => 'Sales Order', 'state' => 'done|now|todo', 'doc' => '1000001'], ...] --}}
@php $done = collect($steps)->where('state', 'done')->count(); @endphp
<div class="d-flex justify-content-between mb-2">
    <div class="fw-bold" style="color:var(--ink)">{{ $title }}</div>
    <div class="fw-bold small" style="color:var(--teal)">Tahap {{ min($done + 1, count($steps)) }} dari {{ count($steps) }}{{ $done === count($steps) ? ' · Completed' : '' }}</div>
</div>
<div class="steps" style="grid-template-columns: repeat({{ count($steps) }}, 1fr)">
    @foreach ($steps as $s)
        <div class="{{ $s['state'] }}">
            <div class="bar"></div>
            <div class="lbl">{{ $s['label'] }}</div>
            @if (! empty($s['doc']))<div class="doc">{{ $s['doc'] }}</div>@endif
        </div>
    @endforeach
</div>
