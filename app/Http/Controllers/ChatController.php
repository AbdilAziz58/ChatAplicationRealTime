<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\UserStatusChanged;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $users = User::where('id', '!=', Auth::id())
            ->orderBy('name')
            ->get();

        $messages = Message::with('sender', 'receiver')
            ->whereNull('receiver_id')
            ->where('group_name', 'general')
            ->oldest()
            ->take(100)
            ->get();

        return view('chat.index', compact('users', 'messages'));
    }

    public function messages(Request $request)
    {
        $request->validate([
            'receiver_id' => ['nullable', 'exists:users,id'],
            'group_name' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Message::with('sender', 'receiver');

        if ($request->receiver_id) {
            $query->where(function ($q) use ($request) {
                $q->where('sender_id', Auth::id())
                    ->where('receiver_id', $request->receiver_id);
            })->orWhere(function ($q) use ($request) {
                $q->where('sender_id', $request->receiver_id)
                    ->where('receiver_id', Auth::id());
            });
        } else {
            $query->whereNull('receiver_id')
                ->where('group_name', $request->group_name ?: 'general');
        }

        $messages = $query->oldest()
            ->take(100)
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'sender_id' => $message->sender_id,
                    'receiver_id' => $message->receiver_id,
                    'group_name' => $message->group_name,
                    'message' => $message->message,
                    'created_at' => $message->created_at?->format('H:i'),
                    'sender' => [
                        'id' => $message->sender->id,
                        'name' => $message->sender->name,
                    ],
                    'receiver' => $message->receiver ? [
                        'id' => $message->receiver->id,
                        'name' => $message->receiver->name,
                    ] : null,
                ];
            });

        return response()->json([
            'messages' => $messages,
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'receiver_id' => ['nullable', 'exists:users,id'],
            'group_name' => ['nullable', 'string', 'max:100'],
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'group_name' => $request->receiver_id ? null : ($request->group_name ?: 'general'),
            'message' => $request->message,
        ])->load('sender', 'receiver');

        broadcast(new MessageSent($message));

        return response()->json([
            'success' => true,
        ]);
    }

    public function online()
    {
        $user = Auth::user();

        $user->update([
            'is_online' => true,
        ]);

        $user->refresh();

        broadcast(new UserStatusChanged($user, 'online'))->toOthers();

        return response()->json([
            'status' => 'online',
        ]);
    }

    public function offline()
    {
        $user = Auth::user();

        $user->update([
            'is_online' => false,
        ]);

        $user->refresh();

        broadcast(new UserStatusChanged($user, 'offline'))->toOthers();

        return response()->json([
            'status' => 'offline',
        ]);
    }
}