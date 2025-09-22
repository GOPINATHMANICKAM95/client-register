<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegisterClient extends Model
{
    protected $table = 'register_client';
    protected $fillable = ['name', 'email', 'company_name', 'whatsapp_no'];
}

