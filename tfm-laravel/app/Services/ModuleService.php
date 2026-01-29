<?php

namespace App\Services;

use App\Models\ModuleDefinition;
use App\Models\Project;
use App\Models\User;

class ModuleService
{
    public function createModule(Project $project, User $user, array $data): ModuleDefinition
    {
        abort_unless($project->owner_user_id === $user->id, 403);

        $spec = json_decode($data['spec_json'], true);
        if (!is_array($spec)) {
            abort(422, 'El JSON no es válido.');
        }

        // Canonical mínimo
        $spec['module'] = $spec['module'] ?? [];
        $spec['module']['slug'] = $spec['module']['slug'] ?? $data['slug'];
        $spec['module']['name'] = $spec['module']['name'] ?? $data['name'];

        return ModuleDefinition::create([
            'project_id' => $project->id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'input_mode' => $data['input_mode'],
            'input_text' => $data['input_text'] ?? null,
            'spec_json' => $spec,
            'status' => 'ready',
        ]);
    }

    public function assertOwner(ModuleDefinition $module, User $user): void
    {
        $module->loadMissing('project');
        abort_unless($module->project->owner_user_id === $user->id, 403);
    }

    public function getExampleSpecJson(): string
    {
        $exampleSpec = [
            "module" => [
                "name" => "Bandejero - Bandejas",
                "slug" => "bandejas",
                "entity" => "Tray",
                "table" => "trays",
                "description" => "Control de bandejas del semillero"
            ],
            "fields" => [
                ["name" => "variety", "type" => "string", "required" => true, "max" => 100],
                ["name" => "sowing_date", "type" => "date", "required" => true],
                ["name" => "status", "type" => "enum", "values" => ["sembrada","en_riego","lista","descartada"], "required" => true],
                ["name" => "irrigation_level", "type" => "integer", "min" => 0, "max" => 100, "required" => false],
                ["name" => "notes", "type" => "text", "required" => false]
            ],
            "permissions" => [
                "roles" => [
                    "admin" => ["create","read","update","delete"],
                    "dev" => ["create","read","update","delete"]
                ]
            ],
            "api" => [
                "base_path" => "/api/modules/bandejas",
                "auth" => "sanctum",
                "pagination" => true
            ]
        ];

        return json_encode($exampleSpec, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
