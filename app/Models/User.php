<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'is_active'         => 'boolean',
        'email_verified_at' => 'datetime',
    ];

    /** User belongs to one Role */
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    /** Orders created by this user (Sales) */
    public function createdOrders()
    {
        return $this->hasMany(Order::class, 'created_by_user_id');
    }

    /** Status changes performed by this user */
    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class, 'changed_by_user_id');
    }

    /** Evidence photos uploaded by this user (Route) */
    public function uploadedEvidences()
    {
        return $this->hasMany(OrderEvidence::class, 'uploaded_by_user_id');
    }


    public function hasRole(int $roleId): bool
    {
        return $this->role_id === $roleId;
    }

    public function isAdmin(): bool      { return $this->hasRole(Role::ADMIN); }
    public function isSales(): bool      { return $this->hasRole(Role::SALES); }
    public function isPurchasing(): bool { return $this->hasRole(Role::PURCHASING); }
    public function isWarehouse(): bool  { return $this->hasRole(Role::WAREHOUSE); }
    public function isRoute(): bool      { return $this->hasRole(Role::ROUTE); }
}
