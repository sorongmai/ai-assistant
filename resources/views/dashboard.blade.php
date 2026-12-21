@extends('layouts.app')
@section('title', 'Dashboard | AI Smart Assistant')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><p class="text-primary fw-semibold mb-1">YOUR WORKSPACE</p><h1 class="fw-bold">Hello, {{ auth()->user()->name }}</h1><p class="muted mb-0">What would you like to work on today?</p></div><a href="{{ route('chat.index') }}" class="btn btn-primary">Start a chat</a></div>
<div class="row g-3 mb-4">
@foreach([['Chats',$chatCount,'chat.index'],['Summaries',$summaryCount,'summarizer.index']] as [$label,$count,$route])
<div class="col-md-6"><a class="text-decoration-none text-dark" href="{{ route($route) }}"><div class="card p-4"><div class="muted">{{ $label }}</div><div class="display-5 fw-bold">{{ $count }}</div></div></a></div>
@endforeach
</div>
<div class="row g-3">
<div class="col-lg-8"><div class="card p-4"><h5 class="fw-bold mb-3">Recent conversations</h5>
@forelse($recentChats as $chat)<a class="d-flex justify-content-between border-bottom py-3 text-decoration-none" href="{{ route('chat.show',$chat) }}"><span class="text-dark">{{ $chat->title }}</span><span class="muted small">{{ $chat->updated_at->diffForHumans() }}</span></a>
@empty<p class="muted mb-0">No conversations yet. Start your first AI chat.</p>@endforelse
</div></div>
<div class="col-lg-4"><div class="card p-4 h-100"><h5 class="fw-bold">AI tools</h5><p class="muted">Use focused tools for common tasks.</p><a href="{{ route('summarizer.index') }}" class="btn btn-outline-primary">Summarize text</a></div></div>
</div>
@endsection
