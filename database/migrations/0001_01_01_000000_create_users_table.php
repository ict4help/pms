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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->string('username', 10)->unique();
            $table->string('role_id', 4);
            $table->string('team_id', 4);            
            $table->string('status', 8);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 100);
            $table->rememberToken();
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('users')->insert(
            array(
                [
                'name' => 'SuperAdmin',
                'username' => 'superadmin',
                'role_id' => '1',
                'team_id' => '1',                
                'status' => 'Active',
                'email' => 'superadmin@admin.com',
                'password' => '$2y$12$lygO253K/NAzYxaG.cPIZuTg9yBm0DU8TUGCBOsWDZUpeFf1sDN5S', //superadmin123456
                'created_by' => '1',
                ],
                [
                'name' => 'Admin',
                'username' => 'admin',
                'role_id' => '2',
                'team_id' => '1',
                'status' => 'Active',
                'email' => 'admin@admin.com',
                'password' => '$2y$12$4JqIW4q8DFoEoBVyAFo2jO2RcojWK4gfR93NeInXmatXRl2k9Yp4K', //admin123456
                'created_by' => '1',
                ],
                [
                'name' => 'User',
                'username' => 'user',
                'role_id' => '3',
                'team_id' => '1',                
                'status' => 'Active',
                'email' => 'user@admin.com',
                'password' => '$2y$12$Lkt9QD7MOOHsNfRG4GOPIObHfNppOMp9siHrAkPv9tD.X/KX/BXwy', //user123456
                'created_by' => '1',
                ],
            )
        );

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 45)->primary();
            $table->string('token', 100);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 100)->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
