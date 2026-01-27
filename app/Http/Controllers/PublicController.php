<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function welcome()
    {
        $messages = Message::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('welcome', ['messages' => $messages]);
    }

    public function index(User $user)
    {
        $messages = Message::where('user_id', $user->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('public.index', [
            'user' => $user,
            'messages' => $messages,
        ]);
    }
}
