<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PromptWriting extends Model
{
    use HasFactory;

    public function getList(?string $order = 'item_order', int $limit = 999999)
    {
        return $this->orderBy($order)->limit($limit)->get();
    }

    public function getListFront(?string $order = 'item_order', int $limit = 999999)
    {
        return $this->where('status', 1)->orderBy($order)->limit($limit)->get();
    }

    public function getMaxOrder()
    {
        return $this->max('item_order');
    }
}
