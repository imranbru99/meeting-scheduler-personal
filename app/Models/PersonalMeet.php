<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalMeet extends Model
{
    protected $table = 'personal_meets';

    protected $fillable = ['person', 'when_at', 'where', 'need'];

    protected $casts = ['when_at' => 'datetime'];
}
