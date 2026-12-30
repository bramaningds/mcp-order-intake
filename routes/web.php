<?php

use App\Ai\Agents\ChatAssistant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Ai\Messages\Message;

Route::get('/', function () {
    return redirect('/chat');
});

Route::get('/chat', function (Request $request) {
    return view('chat', ['history' => $request->session()->get('chat', [])]);
});

Route::middleware('throttle:15,1')->group(function () {
    Route::post('/chat', function (Request $request) {
        $data = $request->validate(['message' => 'required|string|max:2000']);
        set_time_limit(120);

        $history = $request->session()->get('chat', []);
        $messages = array_map(fn($m) => new Message($m['role'], $m['content']), $history);

        try {
            $response = (new ChatAssistant($messages))->prompt($data['message'], timeout: 30);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => 'AI sedang tidak merespons. Coba lagi sebentar.',
            ], 503);
        }

        $history[] = ['role' => 'user', 'content' => $data['message']];
        $history[] = ['role' => 'assistant', 'content' => $response->text];
        $request->session()->put('chat', array_slice($history, -20));

        return response()->json(['reply' => $response->text]);
    });

    Route::post('/chat/reset', function (Request $request) {
        $request->session()->forget('chat');

        return response()->noContent();
    });
});
