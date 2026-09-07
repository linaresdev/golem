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
        if( Schema::hasTable("users") )
        {
            Schema::table('users', function ( Blueprint $table )
            {
                $table->string('firstname', 30)->nullable()->after("email_verified_at");
                $table->string('lastname', 30)->nullable()->after("firstname");
                $table->string('user', 30)->nullable()->after("lastname");
                $table->string('rnc', 30)->nullable()->after("user");
                $table->string('smartphone', 30)->nullable()->after("rnc");
                $table->string('avatar', 30)->nullable()->after("smartphone");
                $table->char('state', 1)->default(0)->after("password");                
                $table->text('meta')->nullable()->after("remember_token");
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        ## Schema::dropIfExists('users');

        Schema::table("users", function(Blueprint $table)
        {
            $table->dropColumn([
                "firsname",
                "lastname",
                "user",
                "rnc",
                "smartphone",
                "avatar",
                "state",
                "meta"
            ]);
        });
    }
};