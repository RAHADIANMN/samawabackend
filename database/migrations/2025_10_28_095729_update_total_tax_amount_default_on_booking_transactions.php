<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('total_tax_amount')->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('booking_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('total_tax_amount')->change();
        });
    }
};
