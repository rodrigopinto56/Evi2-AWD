<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'customer_number',
        'name_or_company',
        'fiscal_name',
        'rfc',
        'fiscal_address',
        'email',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /** A customer can have many orders */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
