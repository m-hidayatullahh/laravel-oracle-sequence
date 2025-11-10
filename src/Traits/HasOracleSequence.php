<?php

namespace DayatDev\OracleSequence\Traits;

use DayatDev\OracleSequence\Facades\OracleSequence;

trait HasOracleSequence
{
    protected static function bootHasOracleSequence()
    {
        static::creating(function ($model) {
            $pk = $model->getKeyName();
            if ($model->{$pk}) {
                return;
            }

            $seq = property_exists($model, 'sequenceName') ? $model->sequenceName : strtoupper($model->getTable()) . '_SEQ';

            $connection = $model->getConnectionName();

            $model->{$pk} = OracleSequence::nextval($seq, $connection);
        });
    }
}
