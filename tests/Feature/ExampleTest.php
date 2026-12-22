<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_and_guest_guards(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/chat')->assertRedirect(route('login'));
        $this->get('/summarizer')->assertRedirect(route('login'));
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Student',
            'email' => ' Student@Example.com ',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => 'student@example.com']);
        $this->get('/')->assertRedirect(route('dashboard'));
        $this->get('/dashboard')->assertOk();

        $this->post('/logout')->assertRedirect(route('login'));
        $this->post('/login', ['email' => 'student@example.com', 'password' => 'wrong'])
            ->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'student@example.com', 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_chat_creation_messages_and_ownership(): void
    {
        config(['services.gemini.api_key' => 'test-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [
                        ['thought' => true, 'text' => 'hidden'],
                        ['text' => 'Photosynthesis converts light into chemical energy.'],
                    ]],
                ]],
            ]),
        ]);

        $owner = User::factory()->create();
        $other = User::factory()->create();

        // Missing, blank, and custom titles all work.
        $this->actingAs($owner)->post('/chat')->assertRedirect();
        $chat = Chat::firstOrFail();
        $this->assertSame('New conversation', $chat->title);

        $this->actingAs($owner)->post('/chat', ['title' => '   '])->assertRedirect();
        $this->assertSame('New conversation', Chat::latest('id')->firstOrFail()->title);

        $this->actingAs($owner)->post('/chat', ['title' => '  Biology Notes  '])->assertRedirect();
        $this->assertSame('Biology Notes', Chat::latest('id')->firstOrFail()->title);

        $this->actingAs($owner)->get('/chat')->assertOk();
        $this->actingAs($owner)->get(route('chat.show', $chat))->assertOk();
        $this->actingAs($other)->get(route('chat.show', $chat))->assertForbidden();

        $this->actingAs($owner)
            ->post(route('chat.messages.store', $chat), ['message' => 'Explain photosynthesis'])
            ->assertRedirect(route('chat.show', $chat));

        $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'role' => 'user', 'content' => 'Explain photosynthesis']);
        $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'role' => 'assistant', 'content' => 'Photosynthesis converts light into chemical energy.']);
        $this->assertSame('Explain photosynthesis', $chat->fresh()->title);

        $this->actingAs($other)
            ->post(route('chat.messages.store', $chat), ['message' => 'Nope'])
            ->assertForbidden();
    }

    public function test_summarizer_and_missing_api_key_handling(): void
    {
        $user = User::factory()->create();
        $text = trim(str_repeat('Laravel simplifies web development with expressive syntax. ', 2));

        $this->actingAs($user)->get('/summarizer')->assertOk();
        $this->actingAs($user)->post('/summarizer', ['text' => 'Too short'])
            ->assertSessionHasErrors('text');

        // Blank API key surfaces friendly error instead of crashing.
        config(['services.gemini.api_key' => '']);
        $this->actingAs($user)->post('/summarizer', ['text' => $text])
            ->assertSessionHas('error');

        config(['services.gemini.api_key' => 'test-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => '- Laravel simplifies web development.']]],
                ]],
            ]),
        ]);

        $this->actingAs($user)->post('/summarizer', ['text' => $text])
            ->assertRedirect(route('summarizer.index'))
            ->assertSessionHas('result', '- Laravel simplifies web development.')
            ->assertSessionHas('sourceText', $text);

        $this->assertDatabaseHas('summaries', ['user_id' => $user->id]);
    }
}
