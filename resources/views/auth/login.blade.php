@extends('layouts.app')

@section('title', 'Sign in — Nubek Coffee')
@section('view', 'masuk')

@section('content')
<section class="view masuk">
    <div class="auth">
        <div class="side">
            <div class="big2" role="img" aria-label="Nubek"></div>
            <p>Your table is waiting.</p>
            <span>Book a spot, keep your reservations and leave reviews.</span>
            <div class="collage" id="collage" aria-hidden="true"></div>
        </div>
        <div class="pane">
            <div class="authcard">
                <a class="back" href="{{ route('home') }}">← Back to website</a>
                <div class="seg">
                    <button type="button" id="auTabIn" class="on">Sign in</button>
                    <button type="button" id="auTabUp">Register</button>
                </div>
                <h3 id="auTitle">Welcome back</h3>
                <p class="hint" id="auNote" style="margin:0"></p>
                <div class="demo-box">
                    <small class="hint" style="margin:0">Quick demo fill</small>
                    <div class="demo-actions">
                        <button type="button" class="btn alt sm" id="auDemoUser">Demo User</button>
                        <button type="button" class="btn alt sm" id="auDemoAdmin">Demo Admin</button>
                    </div>
                </div>
                <form class="form" id="auForm" novalidate>
                    <label id="auNameL" style="display:none">Name<input id="auName" autocomplete="name" placeholder="Your name"></label>
                    <label id="auRoleL">I am a
                        <select id="auRole">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </label>
                    <label>Email<input id="auMail" type="email" required autocomplete="email" placeholder="you@email.com"></label>
                    <label>Password
                        <span class="pw">
                            <input id="auPass" type="password" required minlength="6" autocomplete="current-password" placeholder="••••••••">
                            <button type="button" id="auEye" aria-pressed="false">Show</button>
                        </span>
                        <small class="hint" id="auPassHint">Minimum 6 characters</small>
                    </label>
                    <label id="auPass2L" style="display:none">Confirm password
                        <span class="pw">
                            <input id="auPass2" type="password" minlength="6" autocomplete="new-password" placeholder="••••••••">
                            <button type="button" id="auEye2" aria-pressed="false">Show</button>
                        </span>
                        <small class="hint" id="auPass2Hint"></small>
                    </label>
                    <div class="auth-meta">
                        <button type="button" class="link-btn" id="auForgot">Forgot password?</button>
                    </div>
                    <div class="msg" id="auMsg" role="alert"></div>
                    <button class="btn g" type="submit" id="auBtn">Sign in</button>
                </form>
                <div class="or">or</div>
                <button class="btn alt" type="button" id="auG">Continue with Google</button>
            </div>
        </div>
    </div>
</section>
@endsection
