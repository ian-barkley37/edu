<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;

class Message extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    /**
     * The name of the "updated at" column.
     *
     * @var string|null
     */
    const UPDATED_AT = null;


     /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_message', 'id_thread', 'id_customer', 'id_prompt', 'role',
        'content', 'item_order', 'total_characters', 'saved', 'dall_e_array'
    ];

    public function scopeGetByThread($query, ?string $thread_id)
    {
        return $query->where('id_thread', $thread_id);
    }

    public function scopeGetByPromptAndRole($query, ?int $prompt_id, string $role = 'user')
    {
        return $query->where('id_prompt', $prompt_id)->where('role', $role);
    }

    public function scopeGetAssistantMessagesFromId($query, int $id)
    {
        return $query->where('role', 'assistant')->where('id', '>', $id)->limit(1000);
    }


    /**
     * Scope a query to only include messages of a given thread ID for the current user.
     *
     * @param Builder $query
     * @param string $threadId
     * @param int $userId
     * @return Builder
     */
    public function scopeForThreadAndUser(Builder $query, string $threadId, int $userId): Builder
    {
        return $query->where('id_thread', $threadId)
                     ->where('id_customer', $userId)
                     ->whereIn('role', ['assistant','user'])
                     ->with(['user', 'prompt']);
    }

    /**
     * Get the prompt that the message belongs to.
     */
    public function prompt()
    {
        return $this->belongsTo(Prompt::class, 'id_prompt');
    }

    /**
     * Get the user that the message belongs to.
     */
    public function user()
    {
        // Replace 'User' with your actual User model's class name
        // and 'id_customer' with the foreign key name if different
        return $this->belongsTo(User::class, 'id_customer');
    }

/**
     * Get the latest 20 messages grouped by thread with prompt details.
     *
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function latestThreadsByUser(int $userId)
    {
        // Subquery to get the latest message id per thread
        $latestMessages = self::selectRaw('MAX(id) as latest_message_id, id_thread')
            ->where('id_customer', $userId)
            ->groupBy('id_thread');

        // Main query to get message details
        return self::joinSub($latestMessages, 'latest_messages', function ($join) {
                $join->on('messages.id', '=', 'latest_messages.latest_message_id');
            })
            ->join('prompts', 'messages.id_prompt', '=', 'prompts.id')
            ->select('messages.*', 'prompts.name', 'prompts.status', 'prompts.expert', 'prompts.slug', 'prompts.image')
            ->orderBy('messages.created_at', 'desc')
            ->limit(20)
            ->get();
    }

    /**
     * Get the maximum item order for a given thread.
     *
     * @param int $idThread The ID of the thread.
     * @return int|null The maximum item order or null if no records are found.
     */
    public static function getMaxItemOrderForThread($idThread)
    {
        return self::where('id_thread', $idThread)
                   ->max('item_order');
    }


    public static function getPromptByIdUser(?int $id_customer) {
        return DB::table('messages as m')
            ->selectRaw("
                m.id_prompt,
                p.name,
                p.status,
                p.expert,
                p.slug,
                p.image,
                MIN(m.created_at) as first_created_at,
                MAX(m.created_at) as last_created_at,
                COUNT(DISTINCT m.id_thread) as num_unique_threads,
                COUNT(m.content) as num_messages
            ")
            ->join('prompts as p', 'm.id_prompt', '=', 'p.id')
            ->where('m.id_customer', $id_customer)
            ->where('p.status', 1)
            ->groupBy('m.id_prompt', 'p.name', 'p.status', 'p.expert', 'p.slug', 'p.image')
            ->orderByDesc('last_created_at')
            ->get();
    }

    /**
     * Get the latest message for each role in a specific thread.
     *
     * @param string $threadId
     * @return \Illuminate\Support\Collection
     */
    public static function getLatestMessagesByRole($threadId)
    {
        return self::from('messages as m')
            ->joinSub(
                self::selectRaw('MAX(id) as latest_id, role')
                ->where('id_thread', $threadId)
                ->groupBy('role'),
                'latest_messages',
                function ($join) {
                    $join->on('m.id', '=', 'latest_messages.latest_id');
                }
            )
            ->where('m.id_thread', $threadId)
            ->get();
    }


    public static function getThreadByIdUserAndPrompt(?int $id_customer, ?int $id_prompt) {
        $maxMessages = DB::table('messages')
            ->select('id_thread', DB::raw('MAX(created_at) as created_at'))
            ->where('id_customer', $id_customer)
            ->where('id_prompt', $id_prompt)
            ->groupBy('id_thread');

        $latestMessages = DB::table('messages')
            ->select('id_thread', DB::raw('MAX(id) as max_id'))
            ->where('id_customer', $id_customer)
            ->where('id_prompt', $id_prompt)
            ->groupBy('id_thread');

        return DB::table('messages as m')
            ->joinSub($maxMessages, 'max_m', function ($join) {
                $join->on('m.id_thread', '=', 'max_m.id_thread');
                $join->on('m.created_at', '=', 'max_m.created_at');
            })
            ->join('prompts as p', 'm.id_prompt', '=', 'p.id')
            ->joinSub($latestMessages, 'latest_thread', 'm.id', '=', 'latest_thread.max_id')
            ->leftJoin('messages as latest_messages', function($join) {
                $join->on('m.id_thread', '=', 'latest_messages.id_thread');
                $join->on('latest_thread.max_id', '=', 'latest_messages.id');
            })
            ->where('m.id_customer', $id_customer)
            ->where('m.id_prompt', $id_prompt)
            ->orderByDesc('max_m.created_at')
            ->get();
    }

    public static function getAssistantMessagesFromId(int $id) {
        return Message::where('role', 'assistant')
            ->where('id', '>', $id)
            ->limit(1000)
            ->get();
    }


}
