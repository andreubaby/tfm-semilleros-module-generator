<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projects) {}

    public function index()
    {
        $projects = $this->projects->listForUser(auth()->user());
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $project = $this->projects->createForUser(auth()->user(), $data);
        return redirect()->route('projects.show', $project);
    }

    public function show(Project $project)
    {
        $this->projects->assertOwner($project, auth()->user());
        $project = $this->projects->loadProjectDetail($project);

        return view('projects.show', compact('project'));
    }
}
