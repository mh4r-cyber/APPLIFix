<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Staff side of the customer-service chat. */
class SupportController extends Controller
{
    public function index()
    {
        $threads = User::where('role', User::ROLE_CUSTOMER)
            ->whereHas('chatMessages')
            ->withCount(['chatMessages as unread_count' => fn ($q) => $q->whereNull('read_at')->whereColumn('sender_id', 'customer_id')])
            ->with('latestChatMessage')
            ->get()
            ->sortByDesc(fn (User $u) => $u->latestChatMessage?->id)
            ->values();

        return view('admin.support.index', ['threads' => $threads]);
    }

    public function show(Request $request, int $customer)
    {
        $user = $this->customer($customer);
        $admin = $request->user();

        $messages = ChatMessage::where('customer_id', $user->id)
            ->orderByDesc('id')->limit(200)->get()->reverse()->values();

        $this->markRead($user->id);

        return view('admin.support.show', [
            'customer' => $user,
            'messages' => $messages->map(fn (ChatMessage $m) => $m->toChat($admin->id))->all(),
            'recentRequests' => $user->serviceRequests()->latest('id')->limit(4)->get(),
        ]);
    }

    public function messages(Request $request, int $customer): JsonResponse
    {
        $user = $this->customer($customer);

        $messages = ChatMessage::where('customer_id', $user->id)
            ->where('id', '>', (int) $request->query('after', 0))
            ->orderBy('id')
            ->get();

        $this->markRead($user->id);

        return response()->json([
            'messages' => $messages->map(fn (ChatMessage $m) => $m->toChat($request->user()->id))->values(),
        ]);
    }

    public function store(Request $request, int $customer): JsonResponse
    {
        $user = $this->customer($customer);
        $data = $request->validate(['body' => ['required', 'string', 'max:1000']]);

        $message = ChatMessage::create([
            'customer_id' => $user->id,
            'sender_id' => $request->user()->id,
            'body' => trim($data['body']),
        ]);

        return response()->json(['message' => $message->toChat($request->user()->id)], 201);
    }

    private function customer(int $id): User
    {
        return User::where('role', User::ROLE_CUSTOMER)->findOrFail($id);
    }

    /** Customer messages count as read once a staff member opens the thread. */
    private function markRead(int $customerId): void
    {
        ChatMessage::where('customer_id', $customerId)
            ->whereColumn('sender_id', 'customer_id')
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
