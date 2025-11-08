<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $perPage = $request->integer('per_page', 15);
        $q = $user->notifications()->latest();

        if ($request->boolean('unread_only')) {
            $q->whereNull('read_at');
        }

        return response()->json($q->paginate($perPage));
    }

    public function markRead(Request $request, string $notificationId)
    {
        $user = $request->user();
        $n = $user->notifications()->findOrFail($notificationId);
        $n->markAsRead();
        return response()->json(['status' => 'read']);
    }

    public function destroy(Request $request, string $notificationId)
    {
        $user = $request->user();
        $n = $user->notifications()->findOrFail($notificationId);
        $n->delete();
        return response()->json(null, 204);
    }
}
