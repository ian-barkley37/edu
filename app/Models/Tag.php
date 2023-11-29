<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use CrudTrait;
    use HasFactory;


    /**
     * Retrieve a list of tags with the given order and limit.
     *
     * @param string|null $order
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getList(?string $order = 'item_order', int $limit = 999999)
    {
        return $this->orderBy($order, 'ASC')->limit($limit)->get();
    }

    /**
     * Retrieve a list of tags that are 'active' (status = 1) ordered by 'item_order'.
     *
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getListFront()
    {
        return $this->where('status', 1)->orderBy('item_order', 'ASC')->get();
    }

    /**
     * Retrieve a tag by its slug.
     *
     * @param string|null $slug
     * @return \App\Models\Tag|null
     */
    public function getBySlug(?string $slug)
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Retrieve the highest 'item_order' value.
     *
     * @return int
     */
    public function getMaxOrder()
    {
        return $this->max('item_order');
    }
}
