@extends('layouts.app')

@section('title', 'Register | Campus Journal')

@section('content')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<section class="auth-panel">
    <span class="eyebrow accent">MAKE YOUR VOICE HEARD</span>
    <h1>Join the journal.</h1>
    <p class="muted">Create your account to write and comment on stories.</p>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
            <label for="name" class="form-label">Full name</label>
            <input id="name" name="name" required maxlength="100" autocomplete="name" value="{{ old('name') }}" class="form-control">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="form-control">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password (at least 8 characters)</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="form-control">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="form-control">
        </div>
        <button class="btn btn-dark w-100">Create account</button>
    </form>
    <p class="auth-bottom">Already a member? <a href="{{ route('login') }}">Sign in</a></p>
</section>
@endsection
