<?php

namespace App\Http\Controllers;

use App\AiAgents\educationChat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ChatAiController extends Controller
{
    public function index(Request $request)
    {


        $userMessage = $request->input('message');
        $history=Session::get('chat_history', []);
        $history[]=['role'=>'user','content'=>$userMessage];
        \Log::info(' History ', $history);

        try {
            $agent = new educationChat();

            $botResponse = $agent->chat($userMessage, $history);
            $history[]=['role'=>'assistant','content'=>$botResponse];
            Session::put('chat_history', $history);
            return response()->json([
                'success' => true,
                'reply' => $botResponse,
                'history'=>$history
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}