<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blood extends Model
{
protected $fillable = ['donor', 'type', 'bags', 'status', 'donated_at'];}