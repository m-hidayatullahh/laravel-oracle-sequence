<?php

namespace DayatDev\OracleSequence\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateSequenceCommand extends Command
{
    protected $signature = 'oracle-sequence:create {name} {--connection=}';
    protected $description = 'Create Oracle sequence (manual)';

    public function handle()
    {
        $name = strtoupper($this->argument('name'));
        $connection = $this->option('connection');

        $conn = $connection ? DB::connection($connection) : DB::connection();

        try {
            $conn->statement("CREATE SEQUENCE {$name} START WITH 1 INCREMENT BY 1 NOCACHE");
            $this->info("Sequence {$name} created.");
        } catch (\Exception $e) {
            $this->error("Failed: " . $e->getMessage());
        }
    }
}
