<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AI Smart Assistant')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f5f7fb; color:#172033; }
        .navbar { background:#102a56; }
        .brand-mark { width:34px;height:34px;border-radius:10px;background:#4f8cff;display:inline-grid;place-items:center;color:white;font-weight:700; }
        .card { border:0; border-radius:16px; box-shadow:0 8px 28px rgba(20,40,80,.06); }
        .btn-primary { background:#2563eb;border-color:#2563eb; }
        .muted { color:#68758b; }
        .message { max-width:85%; white-space:pre-wrap; overflow-wrap:anywhere; }
        .message.user { margin-left:auto;background:#e8f0ff; }
        .message.assistant { background:#fff; }
        .form-control, .form-select { border-radius:10px; padding:.75rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="{{ auth()->check() ? route('dashboard') : route('login') }}">
      <span class="brand-mark">AI</span><span>Smart Assistant</span>
    </a>
    @auth
    <div class="d-flex align-items-center gap-3">
      <a class="text-white text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
      <a class="text-white text-decoration-none" href="{{ route('chat.index') }}">AI Chat</a>
      <a class="text-white text-decoration-none" href="{{ route('summarizer.index') }}">Summarizer</a>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
    </div>
    @endauth
  </div>
</nav>
<main class="container py-4">
  @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
  @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
  @endif
  @yield('content')
</main>
<footer class="container py-4 text-center muted small">AI Smart Assistant · Verify important AI-generated information.</footer>
</body>
</html>
