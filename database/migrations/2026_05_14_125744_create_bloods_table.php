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
    Schema::create('bloods', function (Blueprint $table) {
        $table->id();
        $table->string('donor');
        $table->string('type');   // A+, A-, etc.
        $table->integer('bags');
        $table->string('status'); // available, used, expired
        $table->date('donated_at');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bloods');
    }
};
