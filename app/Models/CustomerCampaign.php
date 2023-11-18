<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerCampaign extends Model
{
    protected $table = 'customer_campaigns';

    protected $fillable = [
        'customer_id', 'email_type'
    ];

    /**
     * Insert a new campaign record.
     *
     * @param int $customer_id
     * @param string $email_type
     * @return bool
     */
    public function insertCampaign(int $customer_id, string $email_type): bool
    {
        return self::create([
            'customer_id' => $customer_id,
            'email_type' => $email_type
        ])->exists();
    }

    /**
     * Get customers who have not been sent a specific campaign type.
     *
     * @param string $email_type
     * @param int $limit
     * @return array
     */
    public function getCustomersNotSentCampaign(string $email_type, int $limit = 10): array
    {
        // Fetch a list of customer IDs who have already received the campaign
        $sentCustomerIds = self::where('email_type', $email_type)
            ->pluck('customer_id')
            ->all();

        // Assuming you have a Customer model
        return Customer::whereNotIn('id', $sentCustomerIds)
            ->limit($limit)
            ->get()
            ->toArray();
    }
}
