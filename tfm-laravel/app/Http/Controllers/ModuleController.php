<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ModuleDefinition;
use App\Services\ModuleService;
use App\Services\GenerationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ModuleController extends Controller
{
    public function __construct(
        private readonly ModuleService $modules,
        private readonly GenerationService $generations,
    ) {
        Log::info('ModuleController instantiated');
    }

    public function create(Project $project)
    {
        Log::info('ENTER modules.create', [
            'project_id' => $project->id,
            'user_id' => auth()->id(),
            'route' => request()->path(),
        ]);

        $exampleSpecJson = $this->modules->getExampleSpecJson();

        return view('modules.create', compact('project', 'exampleSpecJson'));
    }

    public function store(Request $request, Project $project)
    {
        Log::info('ENTER modules.store', [
            'project_id' => $project->id,
            'user_id' => auth()->id(),
            'payload_keys' => array_keys($request->all()),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'input_mode' => ['required', 'in:json,text,yaml'],
            'input_text' => ['nullable', 'string', 'max:20000'],
            'spec_json' => ['required', 'string', 'max:200000'],
        ]);

        Log::info('VALID modules.store', [
            'name' => $data['name'],
            'slug' => $data['slug'],
        ]);

        $module = $this->modules->createModule($project, auth()->user(), $data);

        Log::info('CREATED module', [
            'module_id' => $module->id,
            'project_id' => $project->id,
        ]);

        return redirect()->route('modules.show', $module);
    }

    public function show(ModuleDefinition $module)
    {
        Log::info('ENTER modules.show', [
            'module_id' => $module->id,
            'user_id' => auth()->id(),
        ]);

        $this->modules->assertOwner($module, auth()->user());

        $module->load(['project', 'generations' => fn ($q) => $q->latest()]);

        Log::info('LOADED modules.show', [
            'generations_count' => $module->generations->count(),
        ]);

        return view('modules.show', compact('module'));
    }

    public function generate(ModuleDefinition $module)
    {
        Log::info('ENTER modules.generate', [
            'module_id' => $module->id,
            'user_id' => auth()->id(),
            'route' => request()->path(),
        ]);

        $this->modules->assertOwner($module, auth()->user());

        Log::info('OWNER OK modules.generate', [
            'module_id' => $module->id,
        ]);

        $generation = $this->generations->generateZip($module, auth()->user());

        Log::info('ZIP GENERATED', [
            'generation_id' => $generation->id,
            'result_path' => $generation->result_path,
        ]);

        return redirect()->route('generations.show', $generation);
    }
}
