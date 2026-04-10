<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderEvidence extends Model
{
    // Evidence type constants
    protected $table = 'order_evidences';
    const TYPE_DELIVERY_EVIDENCE = 'DELIVERY_EVIDENCE';
    const TYPE_LOADED_UNIT       = 'LOADED_UNIT';

    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'uploaded_by_user_id',
        'type',
        'photo_url',
        'uploaded_at',
    ];

    protected $dates = ['uploaded_at'];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** Evidence belongs to an Order */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /** Evidence was uploaded by a User (Route) */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }
}
