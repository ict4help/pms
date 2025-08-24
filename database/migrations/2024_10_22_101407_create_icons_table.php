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
        Schema::create('icons', function (Blueprint $table) {
            $table->id();
            $table->string('iconcode', 45)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('icons')->insert([
            [
                'iconcode' => 'bi bi-binoculars',
            ],
            [
                'iconcode' => 'bi bi-pencil-square',
            ],
            [
                'iconcode' => 'bi bi-trash3-fill',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('icons');
    }
};
