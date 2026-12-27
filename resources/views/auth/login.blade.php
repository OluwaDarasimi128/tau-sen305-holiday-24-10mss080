@extends('layouts.app')

@section('title', 'Sign in | Campus Journal')

@section('content')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
<section class="auth-panel">
    <span class="eyebrow accent">WELCOME BACK</span>
    <h1>Sign in.</h1>
    <p class="muted">Join the conversation and manage your stories.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
            <label for="email" class="form-label">Email address</label>
            <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" class="form-control">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="form-control">
            @error('password') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <label class="remember"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn btn-dark w-100">Sign in</button>
    </form>
    <p class="auth-bottom">New here? <a href="{{ route('register') }}">Create an account</a></p>
</section>
@endsection
