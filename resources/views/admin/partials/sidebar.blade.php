<div class="stitch-backdrop" id="stitchBackdrop" aria-hidden="true"></div>
<aside class="stitch-aside" id="stitchAside" aria-label="Admin navigation">
    <div class="stitch-aside-top">
        <div class="stitch-brand">
            <a href="{{ route('home') }}" class="stitch-brand-link">
                <span class="stitch-logo-pill">NUBEK<sup>©</sup></span>
                <span class="stitch-role-tag">admin</span>
            </a>
            <button type="button" class="stitch-close-btn" id="stitchCloseNav" aria-label="Close menu">×</button>
        </div>

        <nav class="stitch-nav" aria-label="Admin sections">
            <a class="stitch-nav-link {{ ($active ?? '') === 'index' ? 'on' : '' }}" href="{{ route('admin') }}">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                <span>Overview &amp; menu</span>
            </a>
            <a class="stitch-nav-link {{ ($active ?? '') === 'settings' ? 'on' : '' }}" href="{{ route('admin.settings') }}" @if(($active ?? '') === 'settings') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 9l2-5h14l2 5"/><path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M9 21v-6h6v6"/></svg>
                <span>Settings</span>
            </a>
            <a class="stitch-nav-link {{ ($active ?? '') === 'reviews' ? 'on' : '' }}" href="{{ route('admin.reviews') }}" @if(($active ?? '') === 'reviews') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span>Reviews</span>
            </a>
            <a class="stitch-nav-link {{ ($active ?? '') === 'gallery' ? 'on' : '' }}" href="{{ route('admin.gallery') }}" @if(($active ?? '') === 'gallery') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                <span>Gallery</span>
            </a>
        </nav>
    </div>

    <div class="stitch-aside-foot">
        <a class="stitch-foot-link" href="{{ route('home') }}">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            <span>View public site</span>
        </a>
        <button type="button" class="stitch-foot-logout" id="logout2">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            <span>Sign out</span>
        </button>
    </div>
</aside>
