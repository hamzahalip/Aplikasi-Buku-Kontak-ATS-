<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Assign user_id = 1 (admin) to existing groups without user_id
        DB::table('groups')->whereNull('user_id')->update(['user_id' => 1]);

        // Assign user_id = 1 (admin) to existing companies without user_id
        DB::table('companies')->whereNull('user_id')->update(['user_id' => 1]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Optionally, set user_id back to null if needed
        DB::table('groups')->where('user_id', 1)->update(['user_id' => null]);
        DB::table('companies')->where('user_id', 1)->update(['user_id' => null]);
    }
};
