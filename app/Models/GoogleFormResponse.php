<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleFormResponse extends Model
{
    protected $table = 'google_form_responses';
    protected $fillable = ['payload',];
    protected $casts = ['payload' => 'object', ];
}
