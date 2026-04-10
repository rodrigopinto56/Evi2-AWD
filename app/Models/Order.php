<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    // Status constants — matches DB ENUM
    const STATUS_ORDERED    = 'ORDERED';
    const STATUS_IN_PROCESS = 'IN_PROCESS';
    const STATUS_IN_ROUTE   = 'IN_ROUTE';
    const STATUS_DELIVERED  = 'DELIVERED';
    const STATUS_CANCELED   = 'CANCELED';

    // Valid forward transitions
    const STATUS_FLOW = [
        self::STATUS_ORDERED    => self::STATUS_IN_PROCESS,
        self::STATUS_IN_PROCESS => self::STATUS_IN_ROUTE,
        self::STATUS_IN_ROUTE   => self::STATUS_DELIVERED,
    ];

    // Logical delete uses deleted_at column (soft deletes)
    use SoftDeletes;

   protected $casts = [
    'order_datetime' => 'datetime',
    'deleted_at'     => 'datetime',
];

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'created_by_user_id',
        'order_datetime',
        'delivery_address',
        'notes',
        'status',
    ];

    /** Order belongs to a Customer */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /** Order was created by a User (Sales) */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /** Order evidence photos */
    public function evidences()
    {
        return $this->hasMany(OrderEvidence::class);
    }

    /** Full status-change history */
    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('changed_at');
    }


    /** Returns the next valid status or null if already terminal */
    public function nextStatus(): ?string
    {
        return self::STATUS_FLOW[$this->status] ?? null;
    }

    /** True when a status transition to $newStatus is allowed */
    public function canTransitionTo(string $newStatus): bool
    {
        return isset(self::STATUS_FLOW[$this->status])
            && self::STATUS_FLOW[$this->status] === $newStatus;
    }

    /** Evidence photos of a specific type */
    public function evidencesOfType(string $type)
    {
        return $this->evidences()->where('type', $type)->get();
    }

    public function isDelivered(): bool  { return $this->status === self::STATUS_DELIVERED; }
    public function isInRoute(): bool    { return $this->status === self::STATUS_IN_ROUTE; }
    public function isOrdered(): bool    { return $this->status === self::STATUS_ORDERED; }
}
