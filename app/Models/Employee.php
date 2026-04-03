<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // agar auth ke liye use karna ho
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The table associated with the model.
     */
    protected $table = 'employees'; // explicitly table ka naam

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'department_name',
    ];

    /**
     * The attributes that should be hidden for arrays / json.
     */
    protected $hidden = [
        'password',
        'remember_token', // agar auth use karte ho
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Automatically hash password when setting it.
     */
    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    /**
     * Relation: Employee belongs to Department
     */
    public function department()
{
    // Return department_name directly
    return $this->department_name;
}

    /**
     * Relation: Employee has many Testings
     */
    public function testings()
    {
        return $this->hasMany(Testing::class, 'employee_id');
    }
}
