<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop table if it exists
        Schema::dropIfExists('documents');

        // Create new documents table
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');          // reference to user
            $table->string('document_number')->unique();    // auto-generated DOC-XXXX
            $table->string('title');                        // document title
            $table->text('content');                        // document content
            $table->string('type', 50);                     // document type
            $table->string('file_path')->nullable();        // uploaded file path
            $table->timestamps();

            // Foreign key constraint: delete documents if user deleted
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
