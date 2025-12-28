<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'date_of_birth',
    ];
}
