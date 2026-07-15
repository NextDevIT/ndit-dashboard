<?php

namespace NextDevIT\NditDashboard\Console\Commands;

use Illuminate\Console\Command;

class UpdateStyleCommand extends Command {
    protected $signature = 'ndit-dashboard:update-style';

    protected $description = 'Update published ndit-dashboard styles with the latest version';

    public function handle(): int {
        $publishedStylesPath = resource_path('views/vendor/ndit-dashboard/partials/styles.blade.php');

        if (! file_exists($publishedStylesPath)) {
            $this->warn('  ⚠ styles.blade.php is not published yet. Run ndit-dashboard:publish or ndit-dashboard:publish --views first.');

            return self::SUCCESS;
        }

        $this->call('ndit-dashboard:publish-style', ['--force' => true]);

        return self::SUCCESS;
    }
}
