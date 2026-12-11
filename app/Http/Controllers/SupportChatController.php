<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Customer side of the customer-service chat (one thread per customer). */
class SupportChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.support.index');
        }

        $messages = ChatMessage::where('customer_id', $user->id)
            ->orderByDesc('id')->limit(200)->get()->reverse()->values();

        $this->markRead($user->id);

        // "Message support" links from a request pass its number along.
        $ref = (string) $request->query('ref');
        $prefill = preg_match('/^SR-\d{4}-\d+$/i', $ref) ? "About {$ref}: " : '';

        return view('support.index', [
            'messages' => $messages->map(fn (ChatMessage $m) => $m->toChat($user->id))->all(),
            'prefill' => $prefill,
        ]);
    }

    public function messages(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user->isAdmin(), 403);

        $messages = ChatMessage::where('customer_id', $user->id)
            ->where('id', '>', (int) $request->query('after', 0))
            ->orderBy('id')
            ->get();

        $this->markRead($user->id);

        return response()->json([
            'messages' => $messages->map(fn (ChatMessage $m) => $m->toChat($user->id))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_if($user->isAdmin(), 403);

        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        $message = ChatMessage::create([
            'customer_id' => $user->id,
            'sender_id' => $user->id,
            'body' => trim($data['body']),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['message' => $message->toChat($user->id)], 201);
        }

        return redirect()->route('support.index');
    }

    private function markRead(int $customerId): void
    {
        ChatMessage::where('customer_id', $customerId)
            ->where('sender_id', '!=', $customerId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
