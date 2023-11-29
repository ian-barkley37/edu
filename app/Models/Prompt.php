<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prompt extends Model
{
    use CrudTrait;
    use HasFactory;

    protected $table = 'prompts'; // Define the table if it's not the plural form of the model name

    // Method to get a list of prompts with optional ordering and limit
    public function getList($order = 'item_order', $limit = null)
    {
        $query = $this->orderBy($order);
        if ($limit !== null) {
            $query = $query->limit($limit);
        }
        return $query->get();
    }

    // Method to get a list of prompts for admin with message count
    public function getAdminListWithMessageCount($order = 'item_order', $limit = null)
    {
        return $this->leftJoin('messages', 'prompts.id', '=', 'messages.id_prompt')
            ->selectRaw('prompts.*, COUNT(DISTINCT messages.id_thread) AS thread_count')
            ->groupBy('prompts.id')
            ->orderBy('prompts.'.$order)
            ->limit($limit)
            ->get();
    }

    // Method to get a list of prompts by IDs
    public function getListByIDS($ids)
    {
        return $this->whereIn('id', $ids)->get();
    }

    // Method to get a list of prompts for the front-end
    public function getListFront()
    {
        return $this->where('status', '1')
            ->orderBy('item_order')
            ->get(['id', 'name', 'slug', 'image', 'expert']);
    }

    // Method to get the maximum order value
    public function getMaxOrder()
    {
        return $this->max('item_order');
    }

    // Method to get a prompt by slug
    public function getBySlug($slug)
    {
        return $this->where('slug', $slug)->where('status', '1')->first();
    }

    // Method to check VIP status by prompt ID
    public function checkVipByIdPrompt($id_prompt)
    {
        // Assuming you have a related model for prompts_credits_packs
        // with the correct relationships set up in your Eloquent models
        return $this->hasMany(PromptCreditsPack::class, 'id_prompt')
            ->where('id_prompt', $id_prompt)
            ->get();
    }


    function getRequiredCreditPack($idPrompt ){
        $required_credit_pack = array();
        $getVipByIdPrompt = $this->checkVipByIdPrompt($idPrompt);

        foreach ($getVipByIdPrompt as $showVipByIdPrompt) {
            $getTierCreditPack = (new \App\Models\CreditsPack())->get($showVipByIdPrompt->id_credits_pack);
            if(is_object($getTierCreditPack) && property_exists($getTierCreditPack, 'status')){
                if($getTierCreditPack->status){
                    $required_credit_pack[] = array(
                        'tier' => $getTierCreditPack->tier,
                        'id_credits_pack' => $showVipByIdPrompt->id_credits_pack
                    );
                }
            }
        }

        return $required_credit_pack;
    }

    function checkLoggedInVipStatus($idPrompt){
        global $config;
        $required_credit_pack = $this->getRequiredCreditPack($idPrompt);

        if (empty($required_credit_pack)) {
            return false;
        }

        $required_tiers = array_column($required_credit_pack, 'tier');
        foreach($required_tiers as $required_tier) {
            foreach($user_credit_pack as $user_pack) {
                if(($config->vip_higher_tier == 1 ? $user_pack['tier'] >= $required_tier : $user_pack['tier'] == $required_tier)) {
                    return false;
                }
            }
        }

        return true;
    }

    function checkLoggedOutVipStatus($idPrompt){
        $checkVipByIdPrompt = $this->checkVipByIdPrompt($idPrompt)->first();
        return isset($checkVipByIdPrompt->id) && $checkVipByIdPrompt->id;
    }
}
