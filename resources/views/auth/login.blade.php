@extends('layouts.app')

@section('title', 'Sign in — Nubek Coffee')
@section('view', 'masuk')

@section('content')
<section class="view masuk ui-scope">
    <div class="auth">
        <div class="side">
            <div class="side-top">
                <span class="side-badge">Nubek Coffee · Sanur Kaja, Bali</span>
                <div class="big2" role="img" aria-label="Nubek"></div>
            </div>
            <div class="side-copy">
                <p>Your table is waiting.</p>
                <span>Book a spot, keep your reservations and leave reviews.</span>
                <div class="side-pills" aria-hidden="true">
                    <span>Fast Wi-Fi</span>
                    <span>AC &amp; Cozy Room</span>
                    <span>Instant Booking</span>
                </div>
            </div>
            <div class="collage" id="collage" aria-hidden="true"></div>
        </div>
        <div class="pane">
            <div class="authcard">
                <div class="auth-top">
                    <a class="back" href="{{ route('home') }}">← Back to website</a>
                    <div class="seg">
                        <button type="button" id="auTabIn" class="on">Sign in</button>
                        <button type="button" id="auTabUp">Register</button>
                    </div>
                </div>

                <div class="auth-head">
                    <h3 id="auTitle">Welcome back</h3>
                    <p class="auth-note" id="auNote">Sign in to book a spot and write reviews.</p>
                </div>

                <form class="form" id="auForm" novalidate>
                    <div class="auth-pair">
                        <label id="auNameL" style="display:none">
                            <span>Name</span>
                            <input id="auName" autocomplete="name" placeholder="Your name">
                        </label>
                        <label id="auRoleL">
                            <span>I am a</span>
                            <select id="auRole">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </label>
                        <label>
                            <span>Email</span>
                            <input id="auMail" type="email" required autocomplete="email" placeholder="you@email.com">
                        </label>
                    </div>

                    <div class="auth-pair-pw">
                        <label>
                            <span class="label-row">
                                <span>Password</span>
                                <button type="button" class="link-btn" id="auForgot">Forgot password?</button>
                            </span>
                            <span class="pw">
                                <input id="auPass" type="password" required minlength="6" autocomplete="current-password" placeholder="••••••••">
                                <button type="button" id="auEye" aria-pressed="false">Show</button>
                            </span>
                            <small class="hint" id="auPassHint">Minimum 6 characters</small>
                        </label>
                        <label id="auPass2L" style="display:none">
                            <span>Confirm password</span>
                            <span class="pw">
                                <input id="auPass2" type="password" minlength="6" autocomplete="new-password" placeholder="••••••••">
                                <button type="button" id="auEye2" aria-pressed="false">Show</button>
                            </span>
                            <small class="hint" id="auPass2Hint"></small>
                        </label>
                    </div>

                    <div class="msg" id="auMsg" role="alert"></div>
                    <button class="btn g auth-submit" type="submit" id="auBtn">Sign in</button>
                </form>

                <div class="or">or</div>

                <button class="btn alt auth-google" type="button" id="auG">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                        <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.24 1.25-.96 2.31-2.04 3.02l3.3 2.56c1.92-1.77 3.04-4.38 3.04-7.48 0-.72-.06-1.41-.18-2.08H12z"/>
                        <path fill="#34A853" d="M12 22c2.75 0 5.06-.91 6.75-2.47l-3.3-2.56c-.91.61-2.08.98-3.45.98-2.65 0-4.9-1.79-5.7-4.2H2.89v2.64A10 10 0 0 0 12 22z"/>
                        <path fill="#FBBC05" d="M6.3 13.75A5.98 5.98 0 0 1 6 12c0-.61.11-1.2.3-1.75V7.61H2.89A10 10 0 0 0 2 12c0 1.61.39 3.14 1.09 4.39l3.21-2.64z"/>
                        <path fill="#4285F4" d="M12 6.05c1.5 0 2.84.52 3.9 1.53l2.92-2.92C17.05 3.02 14.74 2 12 2a10 10 0 0 0-9.11 5.61l3.41 2.64c.8-2.41 3.05-4.2 5.7-4.2z"/>
                    </svg>
                    <span>Continue with Google</span>
                </button>

                <div class="demo-bar">
                    <small class="hint" style="margin:0">Quick demo fill</small>
                    <div class="demo-actions">
                        <button type="button" class="btn alt sm" id="auDemoUser">Demo User</button>
                        <button type="button" class="btn alt sm" id="auDemoAdmin">Demo Admin</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
