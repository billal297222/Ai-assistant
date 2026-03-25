<?php

namespace App\Http\Controllers;

use App\Ai\Agents\ChatBot;
use App\Http\Requests\ChatRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Models\AgentConversation;
use App\Models\AgentConversationMessage;

class ChatController extends Controller
{
    /**
     * Send a message — start new or continue conversation
     */

    public function send(ChatRequest $request): JsonResponse
    {
        try {
            $message = $request->input('message');
            $conversationId = $request->input('conversation_id');

            $agent = new ChatBot;

            if ($conversationId) {
                $response = $agent
                    ->continue($conversationId)
                    ->prompt($message);
            } else {
                $response = $agent->prompt($message);
            }

            $reply = $response->text
                    ?? $response->steps->first()?->text
                    ?? $response->messages->first()?->content
                    ?? '';

            if (! $conversationId) {
                $conversationId = uniqid('conv_');
                AgentConversation::create([
                    'id' => $conversationId,
                    'user_id' => auth()->id(),
                    'title' => substr($message, 0, 50),
                ]);
            }

            AgentConversationMessage::create([
                'id' => uniqid(),
                'conversation_id' => $conversationId,
                'user_id' => auth()->id(),
                'agent' => 'gemini',
                'role' => 'assistant',
                'content' => $reply,
                'attachments' => '',
                'tool_calls' => '',
                'tool_results' => '',
                'usage' => json_encode($response->usage),
                'meta' => json_encode($response->meta),
            ]);

            return response()->json([
                'success' => true,
                'reply' => $reply,
                'conversation_id' => $conversationId,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get conversation history
     */
    public function history(string $conversationId): JsonResponse
    {
        try {
            $messages = DB::table('agent_conversation_messages')
                ->where('conversation_id', $conversationId)
                ->orderBy('created_at')
                ->get()
                ->map(fn ($msg) => [
                    'role' => $msg->role,
                    'content' => $msg->content,
                    'created_at' => $msg->created_at,
                ]);

            return response()->json([
                'success' => true,
                'conversation_id' => $conversationId,
                'messages' => $messages,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * List all conversations
     */
    public function list(): JsonResponse
    {
        $conversations = DB::table('agent_conversations')
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn ($conv) => [
                'conversation_id' => $conv->id,
                'title' => $conv->title,
                'created_at' => $conv->created_at,
                'updated_at' => $conv->updated_at,
            ]);

        return response()->json([
            'success' => true,
            'conversations' => $conversations,
        ]);
    }

    /**
     * Delete a conversation
     */
    public function clear(string $conversationId): JsonResponse
    {
        try {
            DB::table('agent_conversation_messages')
                ->where('conversation_id', $conversationId)
                ->delete();

            DB::table('agent_conversations')
                ->where('id', $conversationId)
                ->delete();

            return response()->json([
                'success' => true,
                'message' => 'Conversation deleted successfully.',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}


