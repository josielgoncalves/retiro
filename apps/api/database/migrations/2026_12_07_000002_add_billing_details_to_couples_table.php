<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->string('financial_responsible_name')->nullable();
            $table->text('financial_responsible_cpf')->nullable();
            $table->string('congregation')->nullable();
            $table->string('congregation_leader')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('couples', function (Blueprint $table) {
            $table->dropColumn(['financial_responsible_name', 'financial_responsible_cpf', 'congregation', 'congregation_leader']);
        });
    }
};
