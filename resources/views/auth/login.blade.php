@extends('layouts.app')
@section('title', 'Login | AI Smart Assistant')
@section('content')
<div class="row justify-content-center py-5"><div class="col-md-6 col-lg-5">
<div class="card p-4 p-md-5">
<h2 class="fw-bold mb-1">Welcome back</h2><p class="muted mb-4">Sign in to your AI workspace.</p>
<form method="POST" action="{{ route('login.store') }}">@csrf
<label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required autofocus>
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
<div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
<button class="btn btn-primary w-100 py-2">Sign in</button></form>
<p class="text-center mt-4 mb-0">No account? <a href="{{ route('register') }}">Create one</a></p>
</div></div></div>
@endsection
