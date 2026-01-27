<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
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

        $message = Message::create($data);

        return redirect()->route('user.wall', Auth::user());
    }

    public function index(User $user = null)
    {
        // Si pas d'utilisateur spécifié, utiliser l'utilisateur connecté
        if (!$user) {
            $user = Auth::user();
        }
        
        $messages = Message::where('user_id', $user->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', [
            'user' => $user,
            'messages' => $messages
        ]);
    }
}
