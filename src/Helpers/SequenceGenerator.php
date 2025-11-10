<?php

namespace DayatDev\OracleSequence\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class SequenceGenerator
{
    /**
     * Return next value of sequence. If sequence not exists, try create and return nextval.
     *
     * @param string $sequence Sequence name (optionally with schema "SCHEMA.SEQ_NAME")
     * @param string|null $connection DB connection name (optional)
     * @return int
     * @throws Exception
     */
    public function nextval(string $sequence, ?string $connection = null): int
    {
        $conn = $connection ? DB::connection($connection) : DB::connection();
        $sequence = strtoupper($sequence);

        try {
            $row = $conn->selectOne("SELECT {$sequence}.NEXTVAL AS val FROM DUAL");
            if ($row && (property_exists($row, 'val') || isset($row->VAL))) {
                return (int) ($row->val ?? $row->VAL);
            }
            throw new Exception("Unexpected result when selecting NEXTVAL for {$sequence}");
        } catch (Exception $e) {
            Log::warning("Sequence {$sequence} unavailable. Attempting to create. Reason: " . $e->getMessage());

            try {
                $conn->statement("CREATE SEQUENCE {$sequence} START WITH 1 INCREMENT BY 1 NOCACHE");
                $row = $conn->selectOne("SELECT {$sequence}.NEXTVAL AS val FROM DUAL");
                return (int) ($row->val ?? $row->VAL);
            } catch (Exception $ex) {
                Log::error("Failed to create sequence {$sequence}: " . $ex->getMessage());
                throw $ex;
            }
        }
    }

    /**
     * Optionally helper to ensure sequence exists (without returning nextval)
     */
    public function ensureExists(string $sequence, ?string $connection = null): bool
    {
        $conn = $connection ? DB::connection($connection) : DB::connection();
        $sequence = strtoupper($sequence);

        try {
            $conn->statement("CREATE SEQUENCE {$sequence} START WITH 1 INCREMENT BY 1 NOCACHE");
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}
