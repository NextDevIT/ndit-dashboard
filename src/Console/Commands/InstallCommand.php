<?php

namespace NextDevIT\NditDashboard\Console\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command {
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'ndit-dashboard:install 
                            {--force : Overwrite existing files}';

    /**
     * The console command description.
     */
    protected $description = 'Install Ndit Dashboard package resources';

    /**
     * Execute the console command.
     */
    public function handle(): int {
        $this->info('');
        $this->info('  ╔════════════════════════════════════════╗');
        $this->info('  ║                                        ║');
        $this->info('  ║     Ndit Dashboard Installation        ║');
        $this->info('  ║                                        ║');
        $this->info('  ╚════════════════════════════════════════╝');
        $this->info('');

        // Check dependencies
        $this->info('Checking dependencies...');

        if (! $this->checkNditInstalled()) {
            $this->error('   ✗ nextdevit/ndit package is not installed');
            $this->error('   Please install it first: composer require nextdevit/ndit');

            return self::FAILURE;
        }
        $this->info('   ✓ nextdevit/ndit is installed');

        if (! $this->checkNditLoginInstalled()) {
            $this->warn('   ⚠ nextdevit/ndit-login package is not installed');
            $this->warn('   Some features may be limited. Install with: composer require nextdevit/ndit-login');
        } else {
            $this->info('   ✓ nextdevit/ndit-login is installed');
        }

        $this->info('');

        // Run ndit:install without seeding
        $this->info('Setting up Ndit framework...');
        if (! $this->runNditInstall()) {
            return self::FAILURE;
        }
        $this->info('   ✓ Ndit framework setup complete');

        $this->info('');

        // Publish config
        $this->info('Publishing configuration...');
        $this->callSilently('vendor:publish', [
            '--tag' => 'ndit-dashboard-config',
            '--force' => $this->option('force'),
        ]);
        $this->info('   ✓ Configuration published to config/ndit-dashboard.php');

        // Ask about views publishing
        $this->info('');
        $this->info('View Publishing Options:');

        if ($this->confirm('Would you like to publish all dashboard views?', false)) {
            $this->info('Publishing all views...');
            $this->callSilently('vendor:publish', [
                '--tag' => 'ndit-dashboard-views',
                '--force' => $this->option('force'),
            ]);
            $this->info('   ✓ All views published to resources/views/vendor/ndit-dashboard/');
        } else {
            // Ask about admin views only
            if ($this->confirm('Would you like to publish admin views only?', false)) {
                $this->info('Publishing admin views...');
                $this->callSilently('vendor:publish', [
                    '--tag' => 'ndit-dashboard-views-admin',
                    '--force' => $this->option('force'),
                ]);
                $this->info('   ✓ Admin views published to resources/views/vendor/ndit-dashboard/');
            }

            // Ask about user views only
            if ($this->confirm('Would you like to publish user views only?', false)) {
                $this->info('Publishing user views...');
                $this->callSilently('vendor:publish', [
                    '--tag' => 'ndit-dashboard-views-user',
                    '--force' => $this->option('force'),
                ]);
                $this->info('   ✓ User views published to resources/views/vendor/ndit-dashboard/');
            }
        }

        // Check if user model has required trait
        $this->info('');
        $this->info('Checking User model...');
        if ($this->checkUserModelHasTrait()) {
            $this->info('   ✓ User model has HasNditRoles trait');
        } else {
            $this->warn('   ⚠ User model may not have HasNditRoles trait');
            $this->warn('   Run: php artisan ndit:prepare-user-model');
        }

        // Ask to create super user
        $this->info('');
        if ($this->confirm('Would you like to create a super user now?', true)) {
            $this->call('ndit-dashboard:createsuperuser');
        }

        $this->info('');
        $this->info('  ╔════════════════════════════════════════╗');
        $this->info('  ║                                        ║');
        $this->info('  ║   Ndit Dashboard installed!            ║');
        $this->info('  ║                                        ║');
        $this->info('  ╚════════════════════════════════════════╝');
        $this->info('');
        $this->info('  Next steps:');
        $this->info('  1. Make sure you have an admin user with the "admin" or "super-admin" role');
        $this->info('  2. Login and visit /dashboard to access the admin panel');
        $this->info('  3. Review config/ndit-dashboard.php for more customization');
        $this->info('');
        $this->info('  Dashboard Features:');
        $this->info('  - User Management   : View, create, edit, suspend users');
        $this->info('  - Role Management   : CRUD roles, assign privileges');
        $this->info('  - Privilege Mgmt    : CRUD privileges, assign to roles');
        $this->info('  - Profile Settings  : Users can update their profile');
        $this->info('  - Package Settings  : Configure Ndit & Ndit Login');
        $this->info('');
        $this->info('  Helpful commands:');
        $this->info('  - ndit-dashboard:version   : Show version info');
        $this->info('  - ndit:assign-role         : Assign role to a user');
        $this->info('  - ndit:list-users          : List all users');
        $this->info('');

        return self::SUCCESS;
    }

    /**
     * Check if Ndit package is installed.
     */
    protected function checkNditInstalled(): bool {
        return class_exists(\NextDevIT\Ndit\Providers\NditServiceProvider::class);
    }

    /**
     * Check if Ndit Login package is installed.
     */
    protected function checkNditLoginInstalled(): bool {
        return class_exists(\NextDevIT\NditLogin\Providers\NditLoginServiceProvider::class);
    }

    /**
     * Check if User model has HasNditRoles trait.
     */
    protected function checkUserModelHasTrait(): bool {
        $userModel = config('ndit-dashboard.user_model', config('ndit.models.user', 'App\\Models\\User'));

        if (! class_exists($userModel)) {
            return false;
        }

        return method_exists($userModel, 'nditRoleSlugs');
    }

    /**
     * Run ndit:install and ndit-login:install without seeding.
     */
    protected function runNditInstall(): bool {
        try {
            // Run ndit:install
            $exitCode = \Illuminate\Support\Facades\Artisan::call('ndit:install', [
                '--no-interaction' => true,
            ]);

            if ($exitCode !== 0) {
                return false;
            }

            // Run ndit-login:install
            $exitCode = \Illuminate\Support\Facades\Artisan::call('ndit-login:install', [
                '--no-interaction' => true,
            ]);

            if ($exitCode !== 0) {
                return false;
            }

            return true;
        } catch (\Exception $e) {
            $this->error('Failed to run installation commands: '.$e->getMessage());

            return false;
        }
    }
}
