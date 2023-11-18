<?php

namespace App\Services;

use App\Models\Message;
use App\Models\Prompt;
use App\Models\Customer;
use App\Models\CustomerCreditsPack;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getByTable(string $table): array
    {
        return DB::table($table)->get()->toArray();
    }

    public function getMostChatPrompts(?string $limit = null, ?string $startDate = null, ?string $endDate = null)
    {
        $query = Prompt::leftJoin('messages', 'prompts.id', '=', 'messages.id_prompt')
            ->select(
                'prompts.id', 'prompts.name', 'prompts.slug', 'prompts.image', 'prompts.expert',
                DB::raw('COUNT(messages.id_prompt) AS total_conversations'),
                DB::raw('MAX(messages.created_at) AS last_conversation_date'),
                DB::raw('GROUP_CONCAT(DISTINCT messages.id_customer ORDER BY messages.id_customer ASC) AS customer_ids'),
                DB::raw('COUNT(DISTINCT messages.id_customer) AS unique_customer_count')
            )
            ->whereNotNull('messages.created_at');

        // Date filters
        if ($startDate && $endDate) {
            $query->whereBetween('messages.created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->where('messages.created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->where('messages.created_at', '<=', $endDate);
        }

        // Limit
        if ($limit && $limit !== 'all') {
            $query->limit($limit);
        }

        return $query->groupBy('prompts.id')
            ->orderByDesc('total_conversations')
            ->get()
            ->toArray();
    }

    // ... [other methods similarly transformed using Eloquent]

    public function countAssistantMessages(): int
    {
        return Message::where('role', 'assistant')->count();
    }

    public function countAssistantMessagesLastDay(): int
    {
        return Message::where('role', 'assistant')
            ->where('created_at', '>=', now()->subDay())
            ->count();
    }

    public function countAssistantMessagesLastWeek(): int
    {
        return Message::where('role', 'assistant')
            ->where('created_at', '>=', now()->subWeek())
            ->count();
    }
}
