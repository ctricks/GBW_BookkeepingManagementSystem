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
        Schema::create('chart_of_account', function (Blueprint $table) {
            $table->id();
            $table->integer('AccountCode')->nullable()->default(-1);
            $table->integer('AccountCategory')->nullable()->default(-1);
            $table->string('AccountNameDescription', 200)->unique();
            $table->integer('NormalBalance')->nullable()->default(-1);
            $table->integer('UploadedBy')->nullable()->default(-1);
            $table->integer('UpdatedBy')->nullable()->default(-1);
            $table->integer('isActive')->nullable()->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chart_of_account');
    }
};
