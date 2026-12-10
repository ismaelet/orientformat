<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            DB::table('results_tests')->where('testId', 56)->delete();
            DB::table('results_tests_archive')->where('testId', 56)->delete();
        });
    }

    public function down(): void
    {
        // Deleted results cannot be restored.
    }
};
