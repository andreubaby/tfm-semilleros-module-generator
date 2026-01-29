<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Generation extends Model
{
    protected $casts = ['summary' => 'array'];

    public function module() { return $this->belongsTo(ModuleDefinition::class, 'module_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
