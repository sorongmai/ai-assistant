@extends('layouts.app')
@section('title', 'Register | AI Smart Assistant')
@section('content')
<div class="row justify-content-center py-4"><div class="col-md-7 col-lg-5">
<div class="card p-4 p-md-5">
<h2 class="fw-bold mb-1">Create your account</h2><p class="muted mb-4">Start using your AI study assistant.</p>
<form method="POST" action="{{ route('register.store') }}">@csrf
<label class="form-label">Full name</label><input class="form-control mb-3" name="name" value="{{ old('name') }}" required>
<label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required>
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
<label class="form-label">Confirm password</label><input class="form-control mb-3" type="password" name="password_confirmation" required>
<button class="btn btn-primary w-100 py-2">Create account</button></form>
<p class="text-center mt-4 mb-0">Already registered? <a href="{{ route('login') }}">Sign in</a></p>
</div></div></div>
@endsection
