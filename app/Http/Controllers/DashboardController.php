<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $user->loadCount(['chats', 'summaries']);

        return view('dashboard', [
            'chatCount' => $user->chats_count,
            'summaryCount' => $user->summaries_count,
            'recentChats' => $user->chats()
                ->select(['id', 'title', 'updated_at'])
                ->latest('updated_at')
                ->take(5)
                ->get(),
        ]);
    }
}
