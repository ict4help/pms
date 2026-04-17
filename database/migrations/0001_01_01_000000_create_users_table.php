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
            $table->unsignedInteger('role_id');
            $table->unsignedInteger('team_id');            
            $table->string('status', 8);
            $table->string('email', 45)->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password', 100);
            $table->rememberToken()->nullable();
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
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
                'password' => Hash::make('superadmin123456'),
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'System',
                'username' => 'system',
                'role_id' => '3',
                'team_id' => '2',                
                'status' => 'Inactive',
                'email' => 'system@admin.com',
                'password' => Hash::make('9!e4FQ2o6!oO@rn9'),
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => Now(),
                'updated_at' => Now(),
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
