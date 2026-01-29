<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Services\GenerationService;
use Illuminate\Support\Facades\Storage;

class GenerationController extends Controller
{
    public function __construct(private readonly GenerationService $generations) {}

    public function show(Generation $generation)
    {
        $this->generations->assertOwner($generation, auth()->user());
        $generation->load(['module.project']);

        return view('generations.show', compact('generation'));
    }

    public function download(Generation $generation)
    {
        $this->generations->assertOwner($generation, auth()->user());
        $path = $this->generations->getDownloadDiskPath($generation);

        return Storage::disk('local')->download($path, "generation-{$generation->id}.zip");
    }
}
