<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'subdomain', 'domain', 'country', 'state', 'district', 'website', 'district_website'
    ];

    /**
     * The users that belong to the school.
     */
    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    // Add any additional methods or relationships here
}
