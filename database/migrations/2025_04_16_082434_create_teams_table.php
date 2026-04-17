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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45);
            $table->unsignedInteger('created_by');
            $table->unsignedInteger('updated_by')->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('teams')->insert(
            array(
                [
                'name' => 'IT',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => NOW(),
                'updated_at' => NOW(),
                ],
                [
                'name' => 'USER',
                'created_by' => '2',
                'updated_by' => '2',
                'created_at' => NOW(),
                'updated_at' => NOW(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
