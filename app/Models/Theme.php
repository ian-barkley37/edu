<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    use CrudTrait;
    use HasFactory;

     // Indicate that this table does not have the timestamps
     public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'theme_options',
        'image_logo',
        'image_hero_background',
        'image_hero',
        'image_sign_in',
        'image_sign_up',
        'image_fpassword',
        'image_fav',
    ];

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'theme';
}
