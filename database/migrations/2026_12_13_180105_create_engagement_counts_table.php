<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Anonymous engagement totals (admin dashboard → "All visits"): one row per day (site timezone) and step
     * reached (scroll depth, section, time on the page, action). No IP address, cookie or ID.
     * Steps: App\Models\EngagementCount::STEPS.
     */
    public function up(): void
    {
        Schema::create('engagement_counts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('metric', 20);
            $table->string('step', 40);
            $table->unsignedInteger('visits')->default(0);

            $table->unique(['date', 'metric', 'step']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('engagement_counts');
    }
};
