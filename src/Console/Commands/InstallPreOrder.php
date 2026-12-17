<?php

namespace Webkul\PreOrder\Console\Commands;

use Illuminate\Console\Command;
use Webkul\PreOrder\Database\Seeders\DatabaseSeeder;
use Webkul\PreOrder\Providers\PreOrderServiceProvider;

class InstallPreOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pre-order:install
        {--skip-seeder : Skip seeding the pre-order attributes and settings.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the Bagisto PreOrder module (migrations, attributes, settings and assets).';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Installing the PreOrder module...');

        $this->newLine();

        $this->components->task('Running migrations', function () {
            $this->callSilent('migrate', [
                '--path' => dirname(__DIR__, 2).'/Database/Migrations',
                '--realpath' => true,
                '--force' => true,
            ]);
        });

        if (! $this->option('skip-seeder')) {
            $this->components->task('Seeding pre-order attributes and settings', function () {
                $this->callSilent('db:seed', [
                    '--class' => DatabaseSeeder::class,
                    '--force' => true,
                ]);
            });
        }

        $this->components->task('Publishing assets', function () {
            $this->callSilent('vendor:publish', [
                '--provider' => PreOrderServiceProvider::class,
                '--force' => true,
            ]);
        });

        $this->components->task('Clearing cache', function () {
            $this->callSilent('optimize:clear');
        });

        $this->newLine();

        $this->info('The PreOrder module has been installed successfully.');

        return self::SUCCESS;
    }
}
