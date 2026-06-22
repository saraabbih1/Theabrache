<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone');
            $table->text('address');
            $table->string('city');
            $table->string('country')->default('Morocco');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('customers'); }
};
