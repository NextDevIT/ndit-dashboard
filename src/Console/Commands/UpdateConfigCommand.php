<?php

namespace NextDevIT\NditDashboard\Console\Commands;

use Illuminate\Console\Command;

class UpdateConfigCommand extends Command {
    protected $signature = 'ndit-dashboard:update-config {--with-backup : Create backup before publishing}';

    protected $description = 'Update ndit-dashboard config with the latest version';

    public function handle(): int {
        $appConfigPath = config_path('ndit-dashboard.php');

        if ($this->option('with-backup')) {
            $backupFilename = 'ndit-dashboard-backup-'.date('Y-m-d-His').'.txt';
            $backupPath = config_path($backupFilename);

            if (file_exists($appConfigPath)) {
                copy($appConfigPath, $backupPath);
                $this->info("  ✓ Backup created: {$backupFilename}");
            }
        }

        $this->call('vendor:publish', [
            '--tag' => 'ndit-dashboard-config',
            '--force' => true,
        ]);

        $this->callSilent('ndit:update-config');
        $this->callSilent('ndit-login:update-config');

        return self::SUCCESS;
    }
}
