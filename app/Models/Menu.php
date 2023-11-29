<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use CrudTrait;
    use HasFactory;
    protected $table = 'menus';

    // Assuming 'item_order' is a column in your 'menus' table
    // and 'status' is a boolean or equivalent that indicates if the menu is active

    public function getList($order = 'item_order', $limit = null) {
        // Use Eloquent's query builder to get the list ordered and limited
        $query = $this->orderBy($order, 'asc');
        if ($limit !== null) {
            $query = $query->limit($limit);
        }
        return $query->get();
    }

    public function getListPosition($position) {
        // Use Eloquent's query builder to get the list by position
        return $this->where('position', $position)
            ->where('status', 1)
            ->orderBy('item_order', 'asc')
            ->get();
    }

    public function getBySlug($slug) {
        // Use Eloquent's query builder to get a single menu by slug
        return $this->where('slug', $slug)->first();
    }

    public function getMaxOrder() {
        // Use Eloquent's aggregation methods to get the max 'item_order'
        return $this->max('item_order');
    }
}
