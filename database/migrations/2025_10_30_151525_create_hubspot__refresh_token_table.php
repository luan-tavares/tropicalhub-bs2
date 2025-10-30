<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hubspot__refresh_token', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('hubspot_portal_id')->unique();
            $table->string('domain');
            $table->text('refresh_token');
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hubspot__refresh_token');
    }
};
