<?php

namespace NextDevIT\NditDashboard\Console\Commands;

use Illuminate\Console\Command;

class UpdateScriptCommand extends Command {
    protected $signature = 'ndit-dashboard:update-script';

    protected $description = 'Update published ndit-dashboard scripts with the latest version';

    public function handle(): int {
        $publishedScriptPath = resource_path('views/vendor/ndit-dashboard/partials/scripts.blade.php');

        if (! file_exists($publishedScriptPath)) {
            $this->warn('  ⚠ scripts.blade.php is not published yet. Run ndit-dashboard:publish or ndit-dashboard:publish --views first.');

            return self::SUCCESS;
        }

        $this->call('vendor:publish', [
            '--tag' => 'ndit-dashboard-scripts',
            '--force' => true,
        ]);

        return self::SUCCESS;
    }
}
