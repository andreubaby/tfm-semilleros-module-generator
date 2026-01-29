<?php

namespace App\Generators;

use App\Models\ModuleDefinition;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ModuleGeneratorService
{
    public function buildPackage(ModuleDefinition $module): array
    {
        $spec = $module->spec_json;
        $moduleMeta = $spec['module'] ?? [];

        $slug = $module->slug;
        $name = $module->name;
        $entity = $moduleMeta['entity'] ?? Str::studly(Str::singular($slug));
        $table = $moduleMeta['table'] ?? Str::snake(Str::pluralStudly($entity));
        $description = $moduleMeta['description'] ?? 'Sin descripción';

        $fields = $spec['fields'] ?? [];
        $columns = $this->renderMigrationColumns($fields);
        $fillable = $this->renderFillable($fields);
        $fieldsMd = $this->renderFieldsMarkdown($fields);

        $timestamp = now()->format('Y_m_d_His');
        $migrationFile = "{$timestamp}_create_{$table}_table.php";

        $base = "modules/{$slug}";

        $files = [];

        // spec.json
        $files["{$base}/spec.json"] = json_encode($spec, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // README
        $readme = $this->renderStub('readme.stub', [
            'name' => $name,
            'slug' => $slug,
            'entity' => $entity,
            'table' => $table,
            'description' => $description,
            'migration_file' => $migrationFile,
            'fields_md' => $fieldsMd,
        ]);
        $files["{$base}/README.md"] = $readme;

        // Migration
        $migration = $this->renderStub('migration.stub', [
            'table' => $table,
            'columns' => $columns,
        ]);
        $files["{$base}/database/migrations/{$migrationFile}"] = $migration;

        // Model
        $model = $this->renderStub('model.stub', [
            'entity' => $entity,
            'table' => $table,
            'fillable' => $fillable,
        ]);
        $files["{$base}/app/Models/{$entity}.php"] = $model;

        return [
            'slug' => $slug,
            'entity' => $entity,
            'table' => $table,
            'migration_file' => $migrationFile,
            'files' => $files, // [relativePath => content]
        ];
    }

    private function renderStub(string $stubName, array $vars): string
    {
        $path = app_path("Generators/Templates/{$stubName}");
        $stub = File::get($path);

        foreach ($vars as $key => $value) {
            $stub = str_replace('{{'.$key.'}}', (string)$value, $stub);
        }

        return $stub;
    }

    private function renderMigrationColumns(array $fields): string
    {
        // indent ya pensado para el stub
        $lines = [];

        foreach ($fields as $f) {
            $name = $f['name'];
            $type = $f['type'] ?? 'string';
            $required = (bool)($f['required'] ?? false);

            $line = $this->mapFieldToMigrationLine($name, $type, $f);

            // nullable si no es required
            if (!$required && !Str::contains($line, '->nullable()')) {
                $line .= '->nullable()';
            }

            $lines[] = "            {$line};";
        }

        return $lines ? implode("\n", $lines) . "\n" : '';
    }

    private function mapFieldToMigrationLine(string $name, string $type, array $f): string
    {
        return match ($type) {
            'string' => "\$table->string('{$name}', " . (int)($f['max'] ?? 255) . ")",
            'text' => "\$table->text('{$name}')",
            'integer' => "\$table->integer('{$name}')",
            'boolean' => "\$table->boolean('{$name}')",
            'date' => "\$table->date('{$name}')",
            'datetime' => "\$table->dateTime('{$name}')",
            'enum' => "\$table->enum('{$name}', " . $this->phpArray($f['values'] ?? []) . ")",
            default => "\$table->string('{$name}')",
        };
    }

    private function renderFillable(array $fields): string
    {
        $lines = [];
        foreach ($fields as $f) {
            $lines[] = "        '{$f['name']}',";
        }
        return $lines ? implode("\n", $lines) : '';
    }

    private function renderFieldsMarkdown(array $fields): string
    {
        if (!$fields) return "_Sin campos_";

        $lines = [];
        foreach ($fields as $f) {
            $req = !empty($f['required']) ? '✅ requerido' : '➖ opcional';
            $type = $f['type'] ?? 'string';
            $extra = [];

            if (isset($f['max'])) $extra[] = "max={$f['max']}";
            if (isset($f['min'])) $extra[] = "min={$f['min']}";
            if (!empty($f['values'])) $extra[] = "values=" . implode('|', $f['values']);

            $extras = $extra ? ' (' . implode(', ', $extra) . ')' : '';
            $lines[] = "- `{$f['name']}` **{$type}** — {$req}{$extras}";
        }

        return implode("\n", $lines);
    }

    private function phpArray(array $values): string
    {
        $escaped = array_map(fn ($v) => "'" . str_replace("'", "\\'", (string)$v) . "'", $values);
        return '[' . implode(', ', $escaped) . ']';
    }
}
