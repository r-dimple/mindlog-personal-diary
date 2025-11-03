<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RemoveDarkClasses extends Command
{
    protected $signature = 'views:remove-dark';
    protected $description = 'Remove Tailwind dark: classes from Blade files';

    public function handle()
    {
        $files = glob(resource_path('views/**/*.blade.php'));

        foreach ($files as $file) {
            $content = file_get_contents($file);
            $newContent = preg_replace('/dark:[^"\s>]*/', '', $content);
            file_put_contents($file, $newContent);
        }

        $this->info('✅ All dark: classes removed successfully.');
    }
}
