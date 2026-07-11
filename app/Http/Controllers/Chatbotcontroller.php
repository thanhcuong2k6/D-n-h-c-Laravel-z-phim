<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MovieChatService;

class ChatbotController extends Controller
{
    protected MovieChatService $chatService;

    public function __construct(MovieChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function handleChat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $userMessage = $request->input('message');
        $reply = $this->chatService->generateResponse($userMessage);

        return response()->json([
            'reply' => $reply
        ]);
    }
}
