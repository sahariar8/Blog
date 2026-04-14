<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeService extends Command
{
    /**
     * Command signature
     */
    protected $signature = 'make:service {name}';

    /**
     * Command description
     */
    protected $description = 'Create a new Service class';

    /**
     * Execute command
     */
    public function handle(): void
    {
        $name = $this->argument('name');

        // Normalize path (support nested folders)
        $name = str_replace('\\', '/', $name);

        $path = app_path('Services/' . $name . '.php');

        $directory = dirname($path);

        // Create directory if not exists
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        // Check already exists
        if (File::exists($path)) {
            $this->error('Service already exists!');
            return;
        }

        // Class name
        $className = class_basename($name);

        // Namespace
        $dir = dirname($name);

        if ($dir === '.' || $dir === '/') {
            $namespace = 'App\\Services';
        } else {
            $namespace = 'App\\Services\\' . str_replace('/', '\\', $dir);
        }

        // Stub content
        $stub = "<?php

declare(strict_types=1);

namespace {$namespace};

class {$className}
{
    public function __construct()
    {
        //
    }
}
";

        File::put($path, $stub);

        $this->info("Service {$className} created successfully.");
    }
}