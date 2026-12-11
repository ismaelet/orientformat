<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tests')->where('id', 188)->where('slug', 'gradi-di-certezza')
            ->update(['template' => 'blade']);
    }

    public function down(): void
    {
        DB::table('tests')->where('id', 188)->where('slug', 'gradi-di-certezza')
            ->update(['template' => 'test-next']);
    }
};
