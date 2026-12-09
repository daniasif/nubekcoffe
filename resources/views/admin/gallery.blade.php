@extends('layouts.app')

@section('title', 'Admin gallery — Nubek Coffee')
@section('view', 'admin')

@section('content')
<section class="view admin ui-scope stitch-shell">
    <div class="stitch-layout">
        @include('admin.partials.sidebar', ['active' => 'gallery'])
        <div class="stitch-main">
            @include('admin.partials.topbar', [
                'heading' => 'Admin gallery',
                'subtitle' => 'Curate photos, reorder active slides, and keep Corners of Nubek updated.',
                'previewHref' => route('home') . '#beranda',
                'previewLabel' => 'Preview gallery',
            ])
            <div class="stitch-body">
                <div class="stats" id="galStats"></div>

                <div class="admin-grid">
                    <form class="card form admin-card" id="galForm" novalidate>
                        <h3 id="galFormTitle">Add gallery photo</h3>
                        <input id="galEditId" type="hidden">

                        <label for="galTitle">
                            <span>Caption</span>
                            <input id="galTitle" type="text" placeholder="e.g. Cozy Courtyard Seating" required>
                        </label>

                        <div class="row">
                            <label for="galCat">
                                <span>Category</span>
                                <select id="galCat">
                                    <option value="Interior">Interior</option>
                                    <option value="Coffee & Drink">Coffee &amp; Drink</option>
                                    <option value="Food & Pastry">Food &amp; Pastry</option>
                                    <option value="Outdoor">Outdoor</option>
                                </select>
                            </label>
                            <label for="galStatus">
                                <span>Status</span>
                                <select id="galStatus">
                                    <option value="active">Active</option>
                                    <option value="archived">Archived</option>
                                </select>
                            </label>
                        </div>

                        <label for="galPreset">
                            <span>Choose shop photo</span>
                            <select id="galPreset">
                                <option value="/assets/images/hero_cozy_cafe.jpg">Hero — Cozy Cafe Corner</option>
                                <option value="/assets/images/gallery_courtyard_seating.jpg">Courtyard Seating</option>
                                <option value="/assets/images/about_pour_over.jpg">Manual Brew Bar</option>
                                <option value="/assets/images/menu_kopi_susu.jpg">Es Kopi Susu Gula Aren</option>
                                <option value="/assets/images/menu_matcha_latte.jpg">Uji Matcha Latte</option>
                                <option value="/assets/images/menu_butter_croissant.jpg">Butter Croissant</option>
                                <option value="/assets/images/menu_chicken_katsu_don.jpg">Chicken Katsu Don</option>
                                <option value="custom">Custom upload below</option>
                            </select>
                        </label>

                        <label for="galFile">
                            <span>Or upload image</span>
                            <input id="galFile" type="file" accept="image/*">
                            <small class="hint">Uploaded photos are resized locally so they fit browser storage.</small>
                        </label>

                        <div class="gal-preview">
                            <img id="galImgPreview" src="/assets/images/hero_cozy_cafe.jpg" alt="Gallery preview">
                        </div>

                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                            <button class="btn g" id="galSubmit" type="submit">Add photo</button>
                            <button class="btn alt sm" id="galCancel" type="button" style="display:none">Cancel edit</button>
                            <span class="msg" id="galMsg" role="status"></span>
                        </div>
                    </form>

                    <div class="admin-stack">
                        <div class="card admin-toolbar-card">
                            <div class="atabs" id="galFilter" style="margin:0">
                                <button class="on" type="button" data-gf="all">All</button>
                                <button type="button" data-gf="active">Active</button>
                                <button type="button" data-gf="archived">Archived</button>
                            </div>
                        </div>
                        <div class="gal-list" id="galAdminList"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
