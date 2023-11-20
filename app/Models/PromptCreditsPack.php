<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptCreditsPack extends Model
{
    use HasFactory;
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'prompts_credits_packs';

    public function getListByIdCreditPack(int $id_credits_pack)
    {
        return $this->where('id_credits_pack', $id_credits_pack)->get();
    }

    public function getListByIdPrompt(int $id_prompt)
    {
        return $this->where('id_prompt', $id_prompt)->get();
    }

    public function getAllFreePrompts()
    {
        return \DB::table('prompts')
            ->leftJoin('prompts_credits_packs', 'prompts.id', '=', 'prompts_credits_packs.id_prompt')
            ->whereNull('prompts_credits_packs.id_prompt')
            ->select('prompts.id', 'prompts.name', 'prompts.image')
            ->get();
    }

    public function getAllFreePromptsByCreditPackId(int $id_credits_pack)
    {
        return \DB::table('prompts')
            ->join('prompts_credits_packs', 'prompts.id', '=', 'prompts_credits_packs.id_prompt')
            ->join('credits_packs', 'prompts_credits_packs.id_credits_pack', '=', 'credits_packs.id')
            ->where('prompts_credits_packs.id_credits_pack', $id_credits_pack)
            ->select('prompts.id', 'prompts.name', 'prompts.image', 'credits_packs.tier')
            ->get();
    }

    public function addPromptCreditPack(?int $id_prompt, int $id_credits_pack)
    {
        return $this->insert(['id_prompt' => $id_prompt, 'id_credits_pack' => $id_credits_pack]);
    }

    public function deleteCreditPack(?int $id_credits_pack)
    {
        return $this->where('id_credits_pack', $id_credits_pack)->delete();
    }
}
