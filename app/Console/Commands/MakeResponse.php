<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeResponse extends Command
{
    protected $signature = 'make:response {name}';
    protected $description = 'Create a new Response class';

    public function handle()
    {
        $name = $this->argument('name');

        $path = app_path("Http/Responses/{$name}.php");

        if (File::exists($path)) {
            $this->error("Response already exists!");
            return;
        }

        File::ensureDirectoryExists(app_path('Http/Responses'));

        $stub = "<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;

class {$name} implements LogoutResponseContract
{
    public function toResponse(\$request)
    {
        return redirect('/');
    }
}";

        File::put($path, $stub);

        $this->info("Response {$name} created successfully.");
    }
}
