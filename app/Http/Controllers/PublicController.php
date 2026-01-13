<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index(User $user)
    {
        $messages = Message::where('user_id', $user->id)
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('public.index', [
            'user' => $user,
            'messages' => $messages,
        ]);
    }
}
