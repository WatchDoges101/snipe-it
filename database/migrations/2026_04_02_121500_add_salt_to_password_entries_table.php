<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('password_entries', function (Blueprint $table) {
            $table->string('salt', 64)->nullable()->after('name');
        });

        DB::table('password_entries')
            ->whereNull('salt')
            ->orderBy('id')
            ->chunkById(200, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('password_entries')
                        ->where('id', $row->id)
                        ->update(['salt' => Str::random(32)]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('password_entries', function (Blueprint $table) {
            $table->dropColumn('salt');
        });
    }
};
