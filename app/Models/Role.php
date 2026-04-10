<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    // Constants for role IDs
    const ADMIN      = 1;
    const SALES      = 2;
    const PURCHASING = 3;
    const WAREHOUSE  = 4;
    const ROUTE      = 5;


    /** A role belongs to many users */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
