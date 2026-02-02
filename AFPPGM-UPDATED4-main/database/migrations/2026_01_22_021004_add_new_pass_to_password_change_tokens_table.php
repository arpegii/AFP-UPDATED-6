<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('password_change_tokens', function ($table) {
        $table->string('new_pass')->after('token');
    });
}

public function down(): void
{
    Schema::table('password_change_tokens', function ($table) {
        $table->dropColumn('new_pass');
    });
}
};
