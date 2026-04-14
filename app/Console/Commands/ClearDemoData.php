<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\ActivityFile;
use App\Models\Company;
use App\Models\Contact;
use App\Models\Lead;
use App\Models\Setting;
use Illuminate\Console\Command;

class ClearDemoData extends Command
{
    protected $signature = 'app:clear-demo-data {--confirm : Skip confirmation prompt}';

    protected $description = 'Clear all data except demo users';

    public function handle(): int
    {
        if (! $this->option('confirm') && ! $this->confirm('This will delete all data. Continue?')) {
            return Command::SUCCESS;
        }

        $this->info('Clearing activity files...');
        ActivityFile::query()->delete();

        $this->info('Clearing activities...');
        Activity::query()->delete();

        $this->info('Clearing leads...');
        Lead::query()->delete();

        $this->info('Clearing contacts...');
        Contact::query()->delete();

        $this->info('Clearing companies...');
        Company::query()->delete();

        $this->info('Clearing settings...');
        Setting::query()->delete();

        $this->info('Done! All data cleared, users preserved.');

        return Command::SUCCESS;
    }
}
