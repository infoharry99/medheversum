<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('parent_name');
            $table->unsignedTinyInteger('child_age');
            $table->string('phone', 30);
            $table->string('program');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_requests');
    }
};
