<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
    <h2>{{ $heading ?? 'Admin panel' }}</h2>
    <button class="btn alt sm" id="logout2" type="button">Sign out</button>
</div>
<p class="hint">Demo UI. The final version connects to the database.</p>
<nav class="atabs anav" aria-label="Admin sections">
    <a class="{{ ($active ?? '') === 'index' ? 'on' : '' }}" href="{{ route('admin') }}">Overview &amp; menu</a>
    <a class="{{ ($active ?? '') === 'settings' ? 'on' : '' }}" href="{{ route('admin.settings') }}">Settings</a>
    <a class="{{ ($active ?? '') === 'reviews' ? 'on' : '' }}" href="{{ route('admin.reviews') }}">Reviews</a>
    <a class="{{ ($active ?? '') === 'gallery' ? 'on' : '' }}" href="{{ route('admin.gallery') }}">Gallery</a>
</nav>
