<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class studentdata extends Model
{
    //

    protected $fillable=[
        'surname','fullname','fathername','mothername','dob','email','mobile','gender','class','address',
    ];
}
