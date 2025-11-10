<?php

use DayatDev\OracleSequence\Helpers\SequenceGenerator;
use Orchestra\Testbench\TestCase;

class SequenceGeneratorTest extends TestCase
{
    protected function getPackageProviders($app) {
        return [\DayatDev\OracleSequence\OracleSequenceServiceProvider::class];
    }

    public function test_nextval_creates_sequence_and_returns_int()
    {
        $gen = new SequenceGenerator();
        $seqName = 'TST_SEQ_' . time();
        $val = $gen->nextval($seqName);
        $this->assertIsInt($val);
    }
}
