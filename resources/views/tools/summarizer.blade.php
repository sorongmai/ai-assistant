@extends('layouts.app')
@section('title', 'Text Summarizer')
@section('content')
<div class="mb-4"><h1 class="fw-bold">Text Summarizer</h1><p class="muted">Turn long content into a concise summary.</p></div>
<div class="card p-4"><form method="POST" action="{{ route('summarizer.store') }}">@csrf
<label class="form-label fw-semibold">Paste your text (30–12,000 characters)</label><textarea class="form-control mb-3" name="text" rows="9" required>{{ old('text', $sourceText ?? '') }}</textarea>
<button class="btn btn-primary">Generate summary</button></form>
@if(isset($result))<hr class="my-4"><h5 class="fw-bold">AI Summary</h5><div class="bg-light rounded p-3" style="white-space:pre-wrap">{{ $result }}</div>@endif
</div>
@endsection
