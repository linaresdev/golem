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
        Schema::create('routors', function (Blueprint $table) {
            $table->id();
            $table->string("type")->default("entry"); // entry|page|prefix
            $table->string("slug", 250);
            $table->bigInteger("parent")->default(0);
            $table->string("controller", 250)->nullable();
            $table->char("state", 1)->default(0); // 0=inactivo,1=activo,2=detenido
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routors');
    }
};
