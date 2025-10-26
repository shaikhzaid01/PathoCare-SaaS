<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateTenantDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-tenant-database';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenantName = $this->ask('Enter tenant name');
        $dbName = 'tenant_' . strtolower($tenantName);
        DB::statement("CREATE DATABASE {$dbName}");
        $this->info("Tenant DB created: {$dbName}");
    }
}
