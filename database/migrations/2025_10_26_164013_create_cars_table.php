<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('registration_number', 32)->nullable()->unique();
            $table->boolean('is_registered')->default(false);
            $table->timestamps();
        });

        $driver = DB::connection()->getDriverName();
        if ($driver !== 'sqlite') {
            DB::statement(
                "ALTER TABLE cars ADD CONSTRAINT chk_regnum 
                 CHECK (is_registered = 0 OR registration_number IS NOT NULL)"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
