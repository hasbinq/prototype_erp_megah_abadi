@props(['label', 'value', 'note' => null, 'icon' => 'bi-graph-up', 'tone' => '', 'href' => null])
<div class="card-erp kpi">
    <div class="d-flex justify-content-between align-items-start">
        <div class="lbl">{{ $label }}</div>
        <div class="ico {{ $tone }}"><i class="bi {{ $icon }}"></i></div>
    </div>
    <div class="val">{{ $value }}</div>
    @if ($note)<div class="note">{!! $href ? '<a href="'.$href.'">'.e($note).' →</a>' : e($note) !!}</div>@endif
</div>
