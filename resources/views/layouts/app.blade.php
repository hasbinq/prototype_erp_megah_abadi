@php
    $user = auth()->user();
    $tcodes = collect(config('erp.tcodes'));
    $menu = $tcodes->filter(fn ($d, $c) => $user->canTcode($c))->groupBy('module', true);
    $favorites = $user->favorites()->orderBy('id')->pluck('tcode')->filter(fn ($c) => $tcodes->has($c) && $user->canTcode($c));
    $currentTcode = request()->attributes->get('tcode');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · ERP PT Megah Abadi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/erp.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<div class="erp-shell">
    {{-- ============ SIDEBAR: Easy Access per modul ============ --}}
    <aside class="erp-sidebar" id="sidebar">
        <div class="erp-brand">
            <div class="erp-logo"><i class="bi bi-gem"></i></div>
            <div>
                <div class="t1">Megah Abadi ERP</div>
                <div class="t2">Client 100 · Company Code 1000</div>
            </div>
        </div>

        <div class="nav-caption">Menu Utama</div>
        <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-grid"></i> Dashboard</a>
        <a href="{{ route('docflow.index') }}" class="side-link {{ request()->routeIs('docflow.*') ? 'active' : '' }}"><i class="bi bi-diagram-3"></i> Document Flow</a>

        @if ($favorites->isNotEmpty())
            <div class="nav-caption">Favorites</div>
            <div class="side-sub">
                @foreach ($favorites as $code)
                    <a href="{{ route($tcodes[$code]['route']) }}" class="{{ $currentTcode === $code ? 'active' : '' }}">
                        <span><i class="bi bi-star-fill text-warning me-1" style="font-size:.7rem"></i> {{ $tcodes[$code]['label'] }}</span><span class="tc">{{ $code }}</span>
                    </a>
                @endforeach
            </div>
        @endif

        <div class="nav-caption">SAP Easy Access</div>
        @foreach (config('erp.modules') as $mod => $info)
            @continue(! $menu->has($mod) || $mod === 'TOOLS')
            @php $open = $menu[$mod]->keys()->contains($currentTcode); @endphp
            <a class="side-link {{ $open ? 'active' : '' }}" data-bs-toggle="collapse" href="#menu-{{ $mod }}" aria-expanded="{{ $open ? 'true' : 'false' }}">
                <i class="bi {{ $info['icon'] }}"></i> {{ $mod }} <span class="fw-normal small opacity-75">{{ $info['label'] }}</span>
                <i class="bi bi-chevron-down chev"></i>
            </a>
            <div class="collapse {{ $open ? 'show' : '' }}" id="menu-{{ $mod }}">
                <div class="side-sub">
                    @foreach ($menu[$mod]->groupBy('group', true) as $group => $items)
                        <div class="grp">{{ $group }}</div>
                        @foreach ($items as $code => $def)
                            <a href="{{ route($def['route']) }}" class="{{ $currentTcode === $code ? 'active' : '' }}"><span>{{ $def['label'] }}</span><span class="tc">{{ $code }}</span></a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @endforeach
        @if ($user->isAdmin())
            <a href="{{ route('admin.settings') }}" class="side-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"><i class="bi bi-sliders"></i> Pengaturan & Reset</a>
        @endif

        <div class="side-help mt-4">
            <b>Navigasi cepat</b>
            Ketik T-code di kolom perintah, mis. <span class="mono text-white">VA01</span>, <span class="mono text-white">/nMD04</span>, atau <span class="mono text-white">/oFBL5N</span> (jendela baru).
        </div>
        <div class="side-foot">© {{ date('Y') }} PT Megah Abadi · Prototype ERP v1.0</div>
    </aside>

    <div class="erp-main">
        {{-- ============ HEADER: kolom T-code, user, tanggal & jam WIB ============ --}}
        <header class="erp-topbar">
            <button class="top-icon border-0 bg-transparent d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list"></i></button>
            <form class="tcode-box" action="{{ route('tcode.go') }}" method="get" id="tcodeForm">
                <i class="bi bi-terminal"></i>
                <input name="code" id="tcodeInput" list="tcodeList" placeholder="Ketik T-code, mis. VA01" autocomplete="off" value="{{ $currentTcode }}">
                <datalist id="tcodeList">
                    @foreach ($tcodes as $code => $def)
                        @if ($user->canTcode($code))<option value="{{ $code }}">{{ $def['label'] }}</option>@endif
                    @endforeach
                </datalist>
                <button type="submit">Jalankan</button>
            </form>
            @if ($currentTcode)
                <form action="{{ route('favorites.toggle') }}" method="post" class="m-0">
                    @csrf <input type="hidden" name="tcode" value="{{ $currentTcode }}">
                    <button class="top-icon border-0 bg-transparent" title="Tambah/hapus Favorites">
                        <i class="bi {{ $favorites->contains($currentTcode) ? 'bi-star-fill text-warning' : 'bi-star' }}"></i>
                    </button>
                </form>
            @endif
            <div class="ms-auto d-none d-md-block top-meta">
                <b>{{ $user->username }}</b> · {{ $user->roleLabel() }}<br>
                <span id="clock" data-now="{{ now()->timestamp }}">{{ now()->translatedFormat('l, d.m.Y · H:i:s') }}</span> WIB
            </div>
            <a class="top-icon" href="{{ route('docflow.index') }}" title="Document Flow"><i class="bi bi-diagram-3"></i></a>
            <div class="dropdown">
                <button class="avatar" data-bs-toggle="dropdown">{{ \Illuminate\Support\Str::of($user->username)->substr(0, 2) }}</button>
                <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3" style="min-width:240px">
                    <div class="small text-muted">Pengguna aktif</div>
                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                    <div class="small mb-2">{{ $user->username }} · {{ $user->roleLabel() }}</div>
                    <form action="{{ route('logout') }}" method="post">@csrf
                        <button class="btn btn-ghost btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Log off</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="erp-content">
            @include('partials.statusbar')
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Jam WIB berjalan di header (sumber waktu dari server)
    (function () {
        const el = document.getElementById('clock');
        if (!el) return;
        let t = parseInt(el.dataset.now, 10) * 1000;
        const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const p = n => String(n).padStart(2, '0');
        setInterval(() => {
            t += 1000;
            const d = new Date(new Date(t).toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
            el.textContent = `${hari[d.getDay()]}, ${p(d.getDate())}.${p(d.getMonth() + 1)}.${d.getFullYear()} · ${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`;
        }, 1000);
    })();
    // /o = buka transaksi di jendela baru
    document.getElementById('tcodeForm').addEventListener('submit', function (e) {
        const v = document.getElementById('tcodeInput').value.trim().toUpperCase();
        this.target = v.startsWith('/O') ? '_blank' : '_self';
    });
</script>
@stack('scripts')
</body>
</html>
