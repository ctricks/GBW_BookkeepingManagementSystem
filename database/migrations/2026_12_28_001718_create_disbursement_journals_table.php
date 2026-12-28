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
        Schema::create('disbursement_journals', function (Blueprint $table) {
            $table->id();
            $Date = date('Y-m-d');
            $table->string('TIN_Number', 255 )->nullable();
            $table->string('Particular', 255 )->nullable();
            $table->string('Reference', 255 )->nullable();
            $table->decimal('COA_Code', 10, 2 )->nullable();
            $table->decimal('Amount', 10, 2 )->nullable();
            $table->boolean('IsActive')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disbursement_journals');
    }
};
