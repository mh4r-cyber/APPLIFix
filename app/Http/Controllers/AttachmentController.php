<?php

namespace App\Http\Controllers;

use App\Models\RequestAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    /** Attachments live on the private disk, so they are served through here. */
    public function show(Request $request, int $id)
    {
        $attachment = RequestAttachment::with('serviceRequest')->findOrFail($id);
        $user = $request->user();

        // Customers can only open their own files; admins can open any.
        abort_unless($user->isAdmin() || $attachment->serviceRequest->user_id === $user->id, 404);
        abort_unless(Storage::exists($attachment->path), 404);

        return Storage::response($attachment->path, $attachment->name);
    }
}
