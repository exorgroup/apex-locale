<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * `loc_countries.eu_member` (LC2/001): whether the country is an EU member state, for VAT
 * treatment (intra-EU B2B reverse charge, B2C under OSS). First needed by apex-landlord's sales
 * report, which had its own hard-coded list.
 *
 * A new migration rather than an edit: the table has shipped (v0.1.0, TBX, Apex Till). It runs
 * after the create migration's seeder, so it sets the flag on the rows that seeder inserted.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('loc_countries', 'eu_member')) {
            Schema::table('loc_countries', function (Blueprint $table) {
                $table->boolean('eu_member')->default(false)->after('cash_rounding');
            });
        }

        DB::table('loc_countries')
            ->whereIn('iso2', require __DIR__.'/../data/eu_members.php')
            ->update(['eu_member' => true]);
    }

    public function down(): void
    {
        Schema::table('loc_countries', function (Blueprint $table) {
            $table->dropColumn('eu_member');
        });
    }
};
