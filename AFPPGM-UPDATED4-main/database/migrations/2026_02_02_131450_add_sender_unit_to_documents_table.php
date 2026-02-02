<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::table('documents', function (Blueprint $table) {
        $table->string('sender_unit')->after('unit');
    });
}


    /**
     * Reverse the migrations.
     */
public function down()
{
    Schema::table('documents', function (Blueprint $table) {
        $table->dropColumn('sender_unit');
    });
}
};
