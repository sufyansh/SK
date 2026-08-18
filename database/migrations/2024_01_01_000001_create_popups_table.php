<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('popups', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();          // storage path
            $table->string('button_text')->nullable();    // CTA label
            $table->string('button_url')->nullable();     // CTA link
            $table->enum('display_on', ['every_visit', 'once_per_session', 'once_per_day'])
                  ->default('once_per_session');
            $table->integer('delay_seconds')->default(1); // show after N seconds
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('popups');
    }
};
