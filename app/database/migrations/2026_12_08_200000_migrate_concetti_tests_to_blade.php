<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tests')
            ->whereIn('id', $this->testIds())
            ->update(['template' => 'blade']);
    }

    public function down(): void
    {
        DB::table('tests')
            ->whereIn('id', $this->testIds())
            ->update(['template' => 'test']);
    }

    private function testIds(): array
    {
        return DB::table('tests')
            ->join('sections', 'sections.id', '=', 'tests.sectionId')
            ->where('tests.slug', 'concetti')
            ->whereIn('sections.slug', ['ricordare', 'ricordare-avanzato'])
            ->pluck('tests.id')
            ->all();
    }
};
