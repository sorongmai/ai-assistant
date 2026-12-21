@extends('layouts.app')
@section('title', 'AI Chat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="fw-bold">AI Chat</h1><p class="muted mb-0">Ask questions and keep your conversations.</p></div>
<form method="POST" action="{{ route('chat.store') }}">@csrf<button class="btn btn-primary">+ New conversation</button></form></div>
<div class="card p-3">
@forelse($chats as $chat)<a class="d-flex justify-content-between align-items-center p-3 border-bottom text-decoration-none" href="{{ route('chat.show',$chat) }}"><span class="fw-semibold text-dark">{{ $chat->title }}</span><span class="muted small">{{ $chat->updated_at->format('M d, Y') }}</span></a>
@empty<div class="text-center py-5"><h5>No chats yet</h5><p class="muted">Create a conversation to get started.</p></div>@endforelse
</div>
@endsection
