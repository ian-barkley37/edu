<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles; // Import Spatie's HasRoles trait

class User extends Authenticatable
{
    use HasRoles;
    use CrudTrait;
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
    //AFTER MIGRATION clear this up to what is needed
    protected $fillable = [
       'name',
        'email',
        'password',
    ];
    */
    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'recovery_password_token',
        'status',
        'credits',
        'school_name',
        'credit_increased_at',
        'created_at',
        'updated_at'
     ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    /**
     * The schools that the user belongs to.
     * $user->schools()->attach($schoolId)
     */
    public function schools()
    {
        return $this->belongsToMany(School::class);
    }

    /**
     * Retrieve a list of users with the given order and limit.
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
     * Update the token for a user with the given ID.
     *
     * @param int $id
     * @param string $token
     * @return int
     */
    public function updateToken(int $id, string $token)
    {
        return $this->where('id', $id)->update(['token' => $token]);
    }

    /**
     * Get the user data by email and password.
     *
     * Note: You should consider using Laravel's authentication system
     * rather than manually comparing passwords.
     *
     * @param string $email
     * @param string $password
     * @return \App\Models\User|null
     */
    public function getData(string $email, string $password)
    {
        return $this->where('email', $email)->where('password', $password)->first();
    }

    /**
     * Get the user data by email.
     *
     * @param string $email
     * @return \App\Models\User|null
     */
    public function getEmail(string $email)
    {
        return $this->where('email', $email)->first();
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
