<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('last_name', 80);
            $table->string('first_name', 80);
            $table->string('middle_name', 80)->nullable();

            $table->string('address', 1024);
            $table->string('contact_no', 20);
            $table->string('email_address', 80)->unique();

            $table->string('password', 255);

            $table->unsignedTinyInteger('permissions');

            // FIX: missing in your SQL but required for FK
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->dateTime('create_time')->nullable();
            $table->dateTime('update_time')->nullable();

            // indexes
            $table->index('last_name');
            $table->index('created_by');
            $table->index('updated_by');

            // foreign keys (self-reference)
            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
