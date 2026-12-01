<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * References created by non-staff accounts through the work form wait for staff
 * review before they appear on public pages. Existing rows are treated as reviewed.
 */
return new class extends Migration
{
    private const TABLES = ['dosen', 'penulis', 'jurnal', 'penerbit'];

    public function up(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                $blueprint->boolean('needs_review')->default(false)->after('aktif');
                $blueprint->index(['needs_review', 'aktif'], $table.'_review_queue_index');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $table) {
            Schema::table($table, function (Blueprint $blueprint) use ($table): void {
                $blueprint->dropIndex($table.'_review_queue_index');
                $blueprint->dropColumn('needs_review');
            });
        }
    }
};
