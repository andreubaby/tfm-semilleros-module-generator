<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleDefinition extends Model
{
    protected $table = 'modules';
    protected $casts = ['spec_json' => 'array'];

    public function project() { return $this->belongsTo(Project::class); }
    public function generations() { return $this->hasMany(Generation::class, 'module_id'); }
}
