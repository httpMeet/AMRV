<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('reports.{userId}', function ($user, $userId) {
    \Log::info('Reports Channel Auth Check', [
        'user_id' => $user?->id,
        'userId' => $userId,
        'equals' => (string) $user?->id === (string) $userId
    ]);
    return (string) $user->id === (string) $userId;
});

Broadcast::channel('chat.{sessionId}', function ($user, $sessionId) {
    $exists = $user->chatSessions()->where('id', $sessionId)->exists();
    \Log::info('Chat Channel Auth Check', [
        'user_id' => $user?->id,
        'sessionId' => $sessionId,
        'exists' => $exists
    ]);
    return $exists;
});
