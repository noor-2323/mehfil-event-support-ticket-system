<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tickets')
            ->where('status', 'new')
            ->update(['status' => 'Open']);

        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->default('Open')->change();
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('status')->default('new')->change();
        });

        DB::table('tickets')
            ->where('status', 'Open')
            ->update(['status' => 'new']);
    }
};