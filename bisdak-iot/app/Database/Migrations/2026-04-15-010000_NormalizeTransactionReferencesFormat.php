<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NormalizeTransactionReferencesFormat extends Migration
{
    public function up()
    {
        $db = $this->db;

        $transactions = $db->table('transactions')
            ->select('transaction_id, transaction_date, created_at')
            ->orderBy('transaction_date', 'ASC')
            ->orderBy('transaction_id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($transactions)) {
            return;
        }

        // Step 1: move refs to temporary values to avoid unique collisions while re-numbering.
        foreach ($transactions as $txn) {
            $tmpRef = 'TMP-TXN-' . (int) $txn['transaction_id'];
            $db->table('transactions')
                ->where('transaction_id', (int) $txn['transaction_id'])
                ->update(['transaction_ref' => $tmpRef]);
        }

        // Step 2: assign TXN-YYYY-0001 style refs sequentially per year.
        $yearCounters = [];
        foreach ($transactions as $txn) {
            $rawDate = $txn['transaction_date'] ?? $txn['created_at'] ?? null;
            $timestamp = $rawDate ? strtotime((string) $rawDate) : false;
            $year = $timestamp ? date('Y', $timestamp) : date('Y');

            if (!isset($yearCounters[$year])) {
                $yearCounters[$year] = 1;
            }

            $newRef = sprintf('TXN-%s-%04d', $year, $yearCounters[$year]);

            $db->table('transactions')
                ->where('transaction_id', (int) $txn['transaction_id'])
                ->update(['transaction_ref' => $newRef]);

            $yearCounters[$year]++;
        }
    }

    public function down()
    {
        // Intentionally irreversible: original random references cannot be reconstructed.
    }
}
