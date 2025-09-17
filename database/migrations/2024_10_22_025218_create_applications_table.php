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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->unique();
            $table->string('modelname', 45)->unique();
            $table->string('status', 10);
            $table->string('haschild', 4);
            $table->string('appparent_id', 4)->default('0');
            $table->string('approute', 45)->nullable();
            $table->string('apptable', 45);
            $table->string('appicon', 45);
            $table->unsignedInteger('appposition')->unique();
            $table->string('task', 3);
            $table->string('created_by', 4);
            $table->string('updated_by', 4)->nullable();
            $table->timestamps();
        });

        // Insert some stuff
        DB::table('applications')->insert(
            array(
                [
                'name' => 'Dashboard',
                'modelname' => 'Dashboard',
                'status' => 'Enabled',
                'haschild' => 'YES',
                'appparent_id' => 'N/A',
                'approute' => 'dashboard.index',
                'apptable' => 'dashboards',
                'appicon' => 'bi bi-house',
                'appposition' => '1',
                'task' => 'YES',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'Application',
                'modelname' => 'Application',
                'status' => 'Enabled',
                'haschild' => 'YES',
                'appparent_id' => 'N/A',
                'approute' => 'application.index',
                'apptable' => 'applications',
                'appicon' => 'bi bi-app',
                'appposition' => '2',
                'task' => 'YES',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'Setting',
                'modelname' => 'Setting',
                'status' => 'Enabled',
                'haschild' => 'YES',
                'appparent_id' => 'N/A',
                'approute' => NULL,
                'apptable' => 'settings',
                'appicon' => 'bi bi-gear',
                'appposition' => '3',
                'task' => 'YES',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
                [
                'name' => 'Permission',
                'modelname' => 'Permission',
                'status' => 'Enabled',
                'haschild' => 'YES',
                'appparent_id' => '3',
                'approute' => 'permission.index',
                'apptable' => 'permissions',
                'appicon' => 'bi bi-person-dash',
                'appposition' => '29',
                'task' => 'YES',
                'created_by' => '1',
                'updated_by' => '1',
                'created_at' => Now(),
                'updated_at' => Now(),
                ],
            )
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
