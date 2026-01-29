<?php


namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class ProjectService
{
    public function listForUser(User $user): Collection
    {
        return Project::withCount('modules')
            ->where('owner_user_id', $user->id)
            ->latest()
            ->get();
    }

    public function createForUser(User $user, array $data): Project
    {
        return Project::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'owner_user_id' => $user->id,
        ]);
    }

    public function assertOwner(Project $project, User $user): void
    {
        abort_unless($project->owner_user_id === $user->id, 403);
    }

    public function loadProjectDetail(Project $project): Project
    {
        $project->load([
            'modules' => fn($q) => $q->latest(),
            'modules.generations' => fn($q) => $q->latest(),
        ]);

        return $project;
    }
}
