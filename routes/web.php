<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/',  [NoteController::class, 'create'])->name('notes.create');
Route::post('/', [NoteController::class, 'store'])->middleware('throttle:30,1')->name('notes.store');

Route::get('/n/{token}/downloads/{id}', [NoteController::class, 'download'])->whereUuid('id')->middleware('throttle:90,1')->name('notes.download');
Route::get('/n/{token}/link',    [NoteController::class, 'link'])->name('notes.link');
Route::get('/n/{token}/status',  [NoteController::class, 'status'])->middleware('throttle:120,1,chat-status')->name('notes.status');
Route::get('/n/{token}',         [NoteController::class, 'show'])->name('notes.show');
Route::match(['GET', 'POST'], '/n/{token}/reveal', [NoteController::class, 'reveal'])->middleware('throttle:30,1')->name('notes.reveal');
Route::get('/n/{token}/messages',   [NoteController::class, 'getMessages'])->middleware('throttle:120,1,chat-messages.get')->name('notes.messages.get');
Route::post('/n/{token}/messages',  [NoteController::class, 'sendMessage'])->middleware('throttle:60,1')->name('notes.messages.send');
Route::post('/n/{token}/typing',    [NoteController::class, 'updateTyping'])->middleware('throttle:60,1,chat-typing')->name('notes.typing');
Route::delete('/n/{token}/messages/{messageId}', [NoteController::class, 'deleteMessage'])->middleware('throttle:60,1')->name('notes.messages.delete');
Route::post('/n/{token}/messages/{messageId}/react', [NoteController::class, 'reactMessage'])->middleware('throttle:60,1')->name('notes.messages.react');
Route::delete('/n/{token}',         [NoteController::class, 'destroy'])->middleware('throttle:30,1')->name('notes.destroy');

Route::get('/sitemap.xml', function () {
    return response()->view('notes.sitemap')->header('Content-Type', 'text/xml');
});

Route::view('/terms', 'notes.terms')->name('notes.terms');
Route::view('/offline', 'offline')->name('offline');
