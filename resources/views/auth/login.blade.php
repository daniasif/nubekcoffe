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
                <form class="form" id="auForm">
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
                            <input id="auPass" type="password" required minlength="4" autocomplete="current-password" placeholder="••••••••">
                            <button type="button" id="auEye">Show</button>
                        </span>
                    </label>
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
