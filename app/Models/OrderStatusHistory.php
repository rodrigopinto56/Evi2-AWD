<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'changed_by_user_id',
        'old_status',
        'new_status',
        'changed_at',
    ];

    protected $dates = ['changed_at'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** History record belongs to an Order */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /** History record was recorded by a User */
    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
