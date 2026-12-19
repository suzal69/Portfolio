<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Raw sender IPs are wiped and the column now stores a salted hash,
     * keeping abuse fingerprints without retaining personal data.
     */
    public function up(): void
    {
        DB::table('contact_messages')->update(['submitted_ip' => null]);

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->renameColumn('submitted_ip', 'submitted_ip_hash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->renameColumn('submitted_ip_hash', 'submitted_ip');
        });
    }
};
