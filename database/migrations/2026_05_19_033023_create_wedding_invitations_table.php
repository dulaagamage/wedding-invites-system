<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wedding_invitations', function (Blueprint $table) {
            $table->id();
            $table->string('token', 100)->unique();
            $table->string('bride_name');
            $table->string('groom_name');
            $table->date('wedding_date');
            $table->time('wedding_time')->nullable();
            $table->text('venue_address')->nullable();
            $table->string('map_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wedding_invitations');
    }
};