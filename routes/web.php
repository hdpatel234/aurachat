<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\PresenceController;
use Illuminate\Support\Facades\Route;

// Redirect to login if unauthenticated
Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/readme', function () {
    $path = base_path('README.md');
    if (!file_exists($path)) {
        abort(404);
    }
    return response(file_get_contents($path), 200, [
        'Content-Type' => 'text/plain; charset=UTF-8'
    ]);
});

Route::middleware(['auth'])->group(function () {
    // Dashboard / Contact List (Now mapped to /)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // One-to-One Chat routes
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/{contactId}', [ChatController::class, 'openChat'])->name('open');
        Route::post('/{contactId}/send', [ChatController::class, 'sendMessage'])->name('send');
        Route::post('/{contactId}/typing', [ChatController::class, 'sendTyping'])->name('typing');
        Route::post('/{contactId}/seen', [ChatController::class, 'markAsSeen'])->name('seen');
        Route::post('/message/{messageId}/delivered', [ChatController::class, 'markMessageDelivered'])->name('message.delivered');
        Route::post('/message/{messageId}/edit', [ChatController::class, 'editMessage'])->name('message.edit');
        Route::delete('/message/{messageId}/delete', [ChatController::class, 'deleteMessage'])->name('message.delete');
        Route::post('/message/{messageId}/react', [ChatController::class, 'reactToMessage'])->name('message.react');
        Route::get('/message/{messageId}/reactions', [ChatController::class, 'getReactions'])->name('message.reactions');
        Route::post('/{contactId}/block', [ChatController::class, 'toggleBlock'])->name('block');
        Route::post('/{contactId}/mute', [ChatController::class, 'toggleMute'])->name('mute');
        Route::delete('/{contactId}/delete', [ChatController::class, 'deleteConversation'])->name('delete-conversation');
    });

    // Group Chat routes
    Route::post('/chat/group/create', [ChatController::class, 'createGroup'])->name('chat.group.create');
    Route::get('/chat/group/{groupId}', [ChatController::class, 'openGroupChat'])->name('chat.group.open');
    Route::post('/chat/group/{groupId}/send', [ChatController::class, 'sendGroupMessage'])->name('chat.group.send');
    Route::post('/chat/group/{groupId}/seen', [ChatController::class, 'markGroupSeen'])->name('chat.group.seen');
    Route::get('/chat/group/{group}/details', [ChatController::class, 'getGroupDetails'])->name('chat.group.details');
    Route::post('/chat/group/{group}/update', [ChatController::class, 'updateGroupDetails'])->name('chat.group.update');
    Route::post('/chat/group/{group}/member/{user}/role', [ChatController::class, 'updateMemberRole'])->name('chat.group.member.role');
    Route::post('/chat/group/{group}/leave', [ChatController::class, 'leaveGroup'])->name('chat.group.leave');

    // Presence / Status Route
    Route::post('/presence/status', [PresenceController::class, 'updateStatus'])->name('presence.status');

    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
