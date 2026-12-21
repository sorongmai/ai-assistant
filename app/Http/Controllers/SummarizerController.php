<?php

namespace App\Http\Controllers;

use App\Models\Summary;
use App\Services\AiService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class SummarizerController extends Controller
{
    public function index(): View
    {
        return view('tools.summarizer', [
            'sourceText' => session('sourceText'),
            'result' => session('result'),
        ]);
    }

    public function summarize(Request $request, AiService $ai): RedirectResponse
    {
        $data = $request->validate([
            'text' => ['required', 'string', 'min:30', 'max:12000'],
        ]);

        try {
            $result = $ai->reply(
                [
                    ['role' => 'user', 'content' => "Summarize the following text in clear bullet points. Preserve the important facts:\n\n" . $data['text']],
                ],
                'You are an accurate text summarization assistant.',
                0.3
            );
        } catch (Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Could not generate a summary. Check your Google AI Studio API key in .env and try again.');
        }

        Summary::create([
            'user_id' => Auth::id(),
            'original_text' => $data['text'],
            'summary_text' => $result,
        ]);

        return redirect()->route('summarizer.index')->with([
            'sourceText' => $data['text'],
            'result' => $result,
        ]);
    }
}
