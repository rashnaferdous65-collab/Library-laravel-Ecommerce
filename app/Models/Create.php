
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Create extends Model
{
     protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
    ];
}
