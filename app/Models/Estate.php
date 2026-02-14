<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estate extends Model
{
    //
    protected $table='estates';
    protected $fillable=([
        'name',
        'area',
        'location',
        'date_launched',
        'description',
        'adminemail',
        'useremail',
    ]);
}
