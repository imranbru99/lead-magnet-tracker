<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadMagnet extends Model
{
    protected $table = 'lead_magnets';

    protected $fillable = ['name', 'downloads', 'feeds', 'live'];

    protected $casts = ['live' => 'boolean'];
}
