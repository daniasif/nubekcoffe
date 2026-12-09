<header class="stitch-topbar">
    <div class="stitch-topbar-left">
        <button type="button" class="stitch-menu-btn" id="stitchOpenNav" aria-label="Open menu">☰</button>
        <div>
            <h2>{{ $heading }}</h2>
            @if(!empty($subtitle))
                <p class="stitch-sub">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
    <div class="stitch-topbar-right">
        <a class="btn alt sm" href="{{ $previewHref ?? route('home') }}">{{ $previewLabel ?? 'View on site' }}</a>
    </div>
</header>
