<?php

namespace DayatDev\OracleSequence\Facades;

use Illuminate\Support\Facades\Facade;

class OracleSequence extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'oracle-sequence';
    }
}
