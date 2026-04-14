<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeDTO extends Command
{
    /**
     * Command signature
     */
    protected $signature = 'make:dto {name} {--fields=}';

    /**
     * Command description
     */
    protected $description = 'Create a DTO class';

    /**
     * Execute command
     */
    public function handle(): void
    {
        $name = $this->argument('name');
        $fields = $this->option('fields');

        // Normalize path (Post/CreatePostDTO)
        $name = str_replace('\\', '/', $name);

        $filePath = app_path("DTOs/{$name}.php");
        $directory = dirname($filePath);

        // Create folder if not exists
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Already exists check
        if (File::exists($filePath)) {
            $this->error("DTO already exists!");
            return;
        }

        // Class name
        $className = class_basename($name);

        // Namespace build
        $dir = dirname($name);
        $namespace = $dir === '.' 
            ? 'App\\DTOs' 
            : 'App\\DTOs\\' . str_replace('/', '\\', $dir);

        // Fields parse
        [$properties, $constructorParams, $assignments] = $this->buildFields($fields);

        // Stub
        $stub = <<<PHP
<?php

declare(strict_types=1);

namespace {$namespace};

readonly class {$className}
{
{$properties}

    public function __construct({$constructorParams})
    {
{$assignments}
    }

    public static function fromRequest(\$request): self
    {
        return new self(
{$this->buildRequestMap($fields)}
        );
    }
}

PHP;

        File::put($filePath, $stub);

        $this->info("✅ DTO {$className} created: {$filePath}");
    }

    /**
     * Build fields (properties + constructor)
     */
    private function buildFields(?string $fields): array
    {
        if (!$fields) {
            return ['', '', ''];
        }

        $fieldsArray = explode(',', $fields);

        $properties = '';
        $params = [];
        $assignments = '';

        foreach ($fieldsArray as $field) {
            $field = trim($field);

            $properties .= "    public readonly mixed \${$field};\n";

            $params[] = "mixed \${$field}";

            $assignments .= "        \$this->{$field} = \${$field};\n";
        }

        return [
            rtrim($properties),
            implode(', ', $params),
            rtrim($assignments)
        ];
    }

    /**
     * Map request to constructor
     */
    private function buildRequestMap(?string $fields): string
    {
        if (!$fields) {
            return "            // map request fields here";
        }

        $fieldsArray = explode(',', $fields);

        return collect($fieldsArray)
            ->map(fn($f) => "            \$request->{$f}")
            ->implode(",\n");
    }
}