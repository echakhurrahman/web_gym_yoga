<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request, ?User $user = null): View
    {
        $currentUser = $request->user();
        $allowedRoles = $this->allowedRoles($currentUser);
        abort_unless($allowedRoles, 403);

        $contacts = User::query()
            ->where('is_active', true)
            ->whereIn('role', $allowedRoles)
            ->withCount(['sentChatMessages as unread_messages_count' => fn ($query) => $query
                ->where('receiver_id', $currentUser->id)->whereNull('read_at')])
            ->orderBy('name')
            ->get();

        if ($user) {
            $this->authorizeContact($currentUser, $user);
        }

        return view('chat.index', ['contacts' => $contacts, 'activeContact' => $user]);
    }

    public function messages(Request $request, User $user): JsonResponse
    {
        $this->authorizeContact($request->user(), $user);
        $validated = $request->validate(['after' => ['nullable', 'integer', 'min:0']]);

        $query = ChatMessage::query()
            ->where(fn ($messages) => $messages
                ->where(fn ($pair) => $pair->where('sender_id', $request->user()->id)->where('receiver_id', $user->id))
                ->orWhere(fn ($pair) => $pair->where('sender_id', $user->id)->where('receiver_id', $request->user()->id)))
            ->when(($validated['after'] ?? 0) > 0, fn ($messages) => $messages->where('id', '>', $validated['after']));

        if (($validated['after'] ?? 0) > 0) {
            $messages = $query->with('sender')->orderBy('id')->limit(100)->get();
        } else {
            $messages = $query->with('sender')->orderByDesc('id')->limit(100)->get()->reverse()->values();
        }

        $incomingIds = $messages->where('receiver_id', $request->user()->id)->whereNull('read_at')->pluck('id');
        if ($incomingIds->isNotEmpty()) {
            ChatMessage::whereIn('id', $incomingIds)->update(['read_at' => now()]);
        }

        return response()->json([
            'messages' => $messages->map(fn (ChatMessage $message) => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_name' => $message->sender->name,
                'sender_role' => $message->sender->role,
                'sender_avatar' => $message->sender->avatar_url,
                'message' => $message->message,
                'created_at' => $message->created_at->toISOString(),
                'read_at' => $message->read_at?->toISOString(),
            ])->all(),
        ]);
    }

    public function store(Request $request, User $user): JsonResponse|RedirectResponse
    {
        $this->authorizeContact($request->user(), $user);
        $request->merge(['message' => trim((string) $request->input('message'))]);
        $validated = $request->validate(['message' => ['required', 'string', 'max:4000']]);

        $message = ChatMessage::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $user->id,
            'message' => $validated['message'],
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $message->id], 201);
        }

        return redirect()->route('chat.index', $user)->with('success', 'Pesan berhasil dikirim.');
    }

    private function authorizeContact(User $currentUser, User $contact): void
    {
        $allowedRoles = $this->allowedRoles($currentUser);
        abort_unless(
            $currentUser->is_active
                && $contact->is_active
                && $currentUser->id !== $contact->id
                && in_array($contact->role, $allowedRoles, true),
            404
        );
    }

    private function allowedRoles(User $user): array
    {
        return match ($user->role) {
            'admin' => ['member', 'trainer'],
            'trainer' => ['admin', 'member'],
            'member' => ['admin', 'trainer'],
            default => [],
        };
    }
}
