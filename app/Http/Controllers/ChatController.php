<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Services\AiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class ChatController extends Controller
{
    public function index(): View
    {
        $chats = Auth::user()->chats()
            ->select(['id', 'title', 'updated_at'])
            ->latest('updated_at')
            ->get();

        return view('chat.index', compact('chats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['title' => ['nullable', 'string', 'max:120']]);
        $chat = Auth::user()->chats()->create([
            'title' => trim((string) ($data['title'] ?? '')) ?: 'New conversation',
        ]);

        return redirect()->route('chat.show', $chat);
    }

    public function show(Chat $chat): View
    {
        $this->authorizeChat($chat);
        $chat->load(['messages' => fn ($query) => $query->select(['id', 'chat_id', 'role', 'content'])]);
        $chats = Auth::user()->chats()
            ->select(['id', 'title', 'updated_at'])
            ->latest('updated_at')
            ->get();

        return view('chat.show', compact('chat', 'chats'));
    }

    public function send(Request $request, Chat $chat, AiService $ai): RedirectResponse
    {
        $this->authorizeChat($chat);
        $data = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $userMessage = trim($data['message']);

        $history = $chat->messages()
            ->select(['id', 'chat_id', 'role', 'content'])
            ->reorder('id', 'desc')
            ->take(11)
            ->get()
            ->reverse()
            ->map(fn ($item) => ['role' => $item->role, 'content' => $item->content])
            ->values()
            ->all();

        $history[] = ['role' => 'user', 'content' => $userMessage];

        try {
            $answer = $ai->reply(
                $history,
                'You are a helpful, clear study assistant. Explain concepts accurately. If unsure, say so.'
            );
        } catch (Throwable $e) {
            report($e);
            return redirect()->route('chat.show', $chat)
                ->withInput()
                ->with('error', 'The AI service could not respond. Check your Google AI Studio API key in .env and try again.');
        }

        DB::transaction(function () use ($chat, $userMessage, $answer): void {
            $chat->messages()->create(['role' => 'user', 'content' => $userMessage]);
            $chat->messages()->create(['role' => 'assistant', 'content' => $answer]);

            if ($chat->title === 'New conversation') {
                $title = mb_substr(preg_replace('/\s+/', ' ', $userMessage), 0, 55);
                $chat->update(['title' => $title]);
            }
        });

        return redirect()->route('chat.show', $chat);
    }

    private function authorizeChat(Chat $chat): void
    {
        abort_unless($chat->user_id === Auth::id(), 403);
    }
}
