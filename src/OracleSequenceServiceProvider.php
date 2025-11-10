<?php

namespace DayatDev\OracleSequence;

use Illuminate\Support\ServiceProvider;
use DayatDev\OracleSequence\Helpers\SequenceGenerator;

class OracleSequenceServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('oracle-sequence', function ($app) {
            return new SequenceGenerator();
        });

        // register facade alias so package discovery can register it
        $this->app->alias('oracle-sequence', SequenceGenerator::class);
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\GenerateSequenceCommand::class,
            ]);
        }
    }
}
