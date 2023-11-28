<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu; // Assuming you have a Menu mode
use App\Models\CreditsPack; // Assuming you have a Prompt model for AI prompts
use App\Models\PromptCreditsPack;
class PricingController extends Controller
{
    public function index()
    {

        $config = \App\Models\Setting::first(); // Get the first row from the settings table
        $menus = new Menu();
        $credits_packs = new CreditsPack();
        $prompts_credits_packs = new PromptCreditsPack();

        // You can pass any required data to the view
        $getCreditsPacks = $credits_packs->getListFront();
        $getMenuName = $menus->find(3);

        if($config->display_prompts_packagelist){
            $highTier = $config->vip_higher_tier;
            $organized_vip_prompts = array();
            $free_prompts = array_map(function($prompt) {
                return array(
                    'id' => $prompt->id,
                    'name' => $prompt->name,
                    'image' => $prompt->image
                );
            }, $prompts_credits_packs->getAllFreePrompts()->toArray());

            foreach ($getCreditsPacks as $showCreditsPackArray) {
                $vip_prompts = array_map(function($showP) {
                    return array(
                        'id' => $showP->id,
                        'name' => $showP->name,
                        'image' => $showP->image,
                        'tier' => $showP->tier
                    );
                }, $prompts_credits_packs->getAllFreePromptsByCreditPackId($showCreditsPackArray->id)->toArray());

                foreach ($vip_prompts as $vip_prompt) {
                    $organized_vip_prompts[$vip_prompt['tier']][] = $vip_prompt;
                }
            }

            if ($highTier) {
                $all_tiers = array_keys($organized_vip_prompts);
                sort($all_tiers);

                $accumulated_prompts = array();
                foreach ($all_tiers as $i) {
                    if (!empty($organized_vip_prompts[$i])) {
                        // Merge and remove duplicates
                        $merged = array_merge($accumulated_prompts, $organized_vip_prompts[$i]);
                        $unique = array();
                        foreach ($merged as $item) {
                            $unique[md5($item['name'].$item['image'])] = $item;
                        }
                        $organized_vip_prompts[$i] = array_values($unique);
                    }
                    $accumulated_prompts = $organized_vip_prompts[$i] ?? array();
                }
            }

            foreach ($organized_vip_prompts as $tier => &$prompts) {
                if ($config->vip_display_free_prompts) {
                    $free_prompts_tiered = array_map(function($prompt) use ($tier) {
                        $prompt['tier'] = $tier;
                        return $prompt;
                    }, $free_prompts);

                    // Merge and remove duplicates
                    $merged = array_merge($free_prompts_tiered, $prompts);
                    $unique = array();
                    foreach ($merged as $item) {
                        $unique[md5($item['name'].$item['image'])] = $item;
                    }
                    $prompts = array_values($unique);
                } else {
                    $prompts = $prompts;
                }
            }
            unset($prompts);
        }
        $stripe_active = $config->stripe_payment_active;
        $bank_deposit_active = $config->bank_deposit_active;
        $paypal_active = $config->paypal_payment_active;
        $payment_methods = [$stripe_active, $bank_deposit_active, $paypal_active];
        $single_payment_method = count(array_filter($payment_methods)) === 1;

        // Now pass all the data to the view
        return view('pricing', [
            'config' => $config,
            'getCreditsPacks' => $getCreditsPacks,
            'getMenuName' => $getMenuName,
            'organized_vip_prompts' => $organized_vip_prompts,
            'free_prompts' => $free_prompts,
            'stripe_active' => $stripe_active,
            'bank_deposit_active' => $bank_deposit_active,
            'paypal_active' => $paypal_active,
            'single_payment_method' => $single_payment_method,
        ]);
    }
}
