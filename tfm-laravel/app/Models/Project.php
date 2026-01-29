<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['name','description','owner_user_id'];
    public function owner() { return $this->belongsTo(User::class, 'owner_user_id'); }
    public function modules() { return $this->hasMany(ModuleDefinition::class, 'project_id'); }
}
