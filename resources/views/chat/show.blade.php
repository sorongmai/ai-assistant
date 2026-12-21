@extends('layouts.app')
@section('title', $chat->title)
@section('content')
<div class="row g-3">
<div class="col-lg-3"><div class="card p-3"><form method="POST" action="{{ route('chat.store') }}">@csrf<button class="btn btn-primary w-100 mb-3">+ New chat</button></form><div class="small fw-bold muted mb-2">HISTORY</div>
@foreach($chats as $item)<a href="{{ route('chat.show',$item) }}" class="d-block p-2 rounded text-decoration-none {{ $item->id === $chat->id ? 'bg-primary-subtle' : '' }}">{{ \Illuminate\Support\Str::limit($item->title,28) }}</a>@endforeach
</div></div>
<div class="col-lg-9"><div class="card p-3 p-md-4">
<h4 class="fw-bold mb-3">{{ $chat->title }}</h4>
<div class="mb-3" style="min-height:300px;max-height:55vh;overflow-y:auto">
@forelse($chat->messages as $message)
<div class="message {{ $message->role }} card p-3 mb-3"><div class="small fw-bold text-primary mb-1">{{ $message->role === 'user' ? 'You' : 'AI Assistant' }}</div>{{ $message->content }}</div>
@empty<div class="text-center py-5"><h5>How can I help?</h5><p class="muted">Ask about programming, study topics, writing, or general knowledge.</p></div>@endforelse
</div>
<form method="POST" action="{{ route('chat.messages.store',$chat) }}">@csrf
<label class="form-label fw-semibold">Your message</label><textarea class="form-control mb-2" name="message" rows="3" maxlength="5000" placeholder="Type your question..." required>{{ old('message') }}</textarea>
<div class="d-flex justify-content-between align-items-center"><span class="muted small">AI can make mistakes. Verify important information.</span><button class="btn btn-primary">Send message</button></div>
</form>
</div></div></div>
@endsection
