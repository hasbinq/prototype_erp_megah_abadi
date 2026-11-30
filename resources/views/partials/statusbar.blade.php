@if (session('success'))
    <div class="statusbar ok">
        <i class="bi bi-check-circle-fill"></i>
        <div class="flex-grow-1">
            <div class="fw-bold">{{ session('success') }}</div>
            @if (session('integration'))
                <ul class="integ-list">
                    @foreach (session('integration') as $msg)
                        <li><span class="tag">{{ $msg['tag'] }}</span> {{ $msg['text'] }}</li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endif
@if (session('error'))
    <div class="statusbar err"><i class="bi bi-x-octagon-fill"></i><div class="fw-bold">{{ session('error') }}</div></div>
@endif
@if ($errors->any())
    <div class="statusbar err"><i class="bi bi-exclamation-triangle-fill"></i>
        <div><div class="fw-bold">Periksa kembali isian berikut:</div>
            <ul class="mb-0 ps-3 small">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    </div>
@endif
