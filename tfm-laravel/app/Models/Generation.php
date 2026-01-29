<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Generation extends Model
{
    protected $casts = ['summary' => 'array'];
    protected $fillable = ['module_id','user_id','spec_hash','llm_used','llm_model','prompt_snapshot','llm_raw_output','result_path','summary'];


    public function module() { return $this->belongsTo(ModuleDefinition::class, 'module_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
