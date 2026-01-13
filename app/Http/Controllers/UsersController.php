<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->only(['content']);

        $data['user_id'] = Auth::user()->id;

        $data['timestamp'] = now();

        $message = Message::create($data);

        return redirect()->route('dashboard');
    }

    public function index()
    {
        $user = Auth::user();
        $messages = Message::where('user_id', $user->id)
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('dashboard', ['messages' => $messages]);
    }
}
