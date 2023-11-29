<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditsPack extends Model
{
    use CrudTrait;
    // Define the table associated with the model
    protected $table = 'credits_packs';

    // You can define the primary key if it's not 'id'
    // protected $primaryKey = 'your_primary_key';

    // If you don't use the created_at and updated_at timestamps, set this to false
   // public $timestamps = false;

    // If you want to allow mass assignment on some fields, list them in the fillable array
    //protected $fillable = [...];

    // Method to get a list of credit packs with optional ordering and a limit
    public function getList($order = null, $limit = 999999) {
        $query = self::query();

        if ($order) {
            $query->orderBy($order);
        } else {
            $query->orderBy('item_order', 'asc');
        }

        return $query->limit($limit)->get();
    }

    // Method to get a list of active credit packs for the front-end
    public function getListFront() {
        return self::where('status', 1)
            ->orderBy('item_order', 'asc')
            ->get();
    }

    // Method to get the maximum 'item_order' value
    public function getMaxOrder() {
        return self::max('item_order');
    }

    // Method to get the maximum 'tier' value
    public function getMaxTier() {
        return self::max('tier');
    }
}
