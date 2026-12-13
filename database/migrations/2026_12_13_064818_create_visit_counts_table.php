<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Anonymous visit totals (admin dashboard → "All visits"): one row per day (site timezone), source,
     * campaign, device type and landing page. No IP address, cookie or ID, so every visitor is counted,
     * also those who never answer the cookie banner. "campaign" is '' rather than null so the unique key matches.
     */
    public function up(): void
    {
        Schema::create('visit_counts', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('source', 120);
            $table->string('campaign', 100)->default('');
            $table->string('device', 20);
            $table->string('page', 200)->default('/');
            $table->unsignedInteger('visits')->default(0);

            $table->unique(['date', 'source', 'campaign', 'device', 'page']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_counts');
    }
};
