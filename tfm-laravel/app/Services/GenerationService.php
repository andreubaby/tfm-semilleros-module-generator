<?php

namespace App\Services;

use App\Generators\ModuleGeneratorService;
use App\Models\Generation;
use App\Models\ModuleDefinition;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class GenerationService
{
    public function __construct(
        private readonly ModuleGeneratorService $generator
    ) {}

    public function generateZip(ModuleDefinition $module, User $user): Generation
    {
        $module->loadMissing('project');
        abort_unless($module->project->owner_user_id === $user->id, 403);

        $specJson = json_encode($module->spec_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $hash = hash('sha256', $specJson);

        $generation = Generation::create([
            'module_id' => $module->id,
            'user_id' => $user->id,
            'spec_hash' => $hash,
            'llm_used' => false,
            'result_path' => null,
            'summary' => null,
        ]);

        // Carpeta de trabajo de esta generación (relativa al disk "local")
        $baseDir = "generations/{$generation->id}";

        // Asegura directorios
        Storage::disk('local')->makeDirectory($baseDir);

        // 1) Generar paquete autocontenido
        $package = $this->generator->buildPackage($module);

        // 2) Escribir archivos generados al storage, bajo la carpeta de la generación
        foreach ($package['files'] as $relPath => $content) {
            Storage::disk('local')->put("{$baseDir}/{$relPath}", $content);
        }

        // 3) Crear ZIP final en el mismo disk (IMPORTANTE: usar Storage::path)
        $zipRelPath = "generations/{$generation->id}.zip";

        // Asegura que existe el directorio padre del ZIP
        Storage::disk('local')->makeDirectory(dirname($zipRelPath));

        $dirAbsPath = Storage::disk('local')->path($baseDir);
        $zipAbsPath = Storage::disk('local')->path($zipRelPath);

        $this->zipDirectory($dirAbsPath, $zipAbsPath);

        // 4) Persistir resultado
        $generation->update([
            'result_path' => $zipRelPath,
            'summary' => [
                'module' => $module->slug,
                'entity' => $package['entity'],
                'table' => $package['table'],
                'migration_file' => $package['migration_file'],
                'generated_files' => array_keys($package['files']),
                'note' => 'v1: paquete autocontenido (migration + model + readme + spec)',
            ],
        ]);

        $module->update(['status' => 'generated']);

        return $generation;
    }

    public function assertOwner(Generation $generation, User $user): void
    {
        $generation->loadMissing('module.project');
        abort_unless($generation->module->project->owner_user_id === $user->id, 403);
    }

    public function getDownloadDiskPath(Generation $generation): string
    {
        if (!$generation->result_path || !Storage::disk('local')->exists($generation->result_path)) {
            abort(404, 'ZIP no encontrado.');
        }
        return $generation->result_path;
    }

    private function zipDirectory(string $dirAbsPath, string $zipAbsPath): void
    {
        $zip = new ZipArchive();
        if ($zip->open($zipAbsPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            abort(500, 'No se pudo crear el ZIP.');
        }

        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dirAbsPath, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            /** @var \SplFileInfo $file */
            $filePath = $file->getRealPath();
            $relativePath = Str::replaceFirst($dirAbsPath . DIRECTORY_SEPARATOR, '', $filePath);
            $zip->addFile($filePath, $relativePath);
        }

        $zip->close();
    }
}
