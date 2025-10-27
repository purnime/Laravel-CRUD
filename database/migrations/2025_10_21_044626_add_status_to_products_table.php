<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\MainStatusEnum;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $statusValues = array_map(fn($case) => $case->value, MainStatusEnum::cases());

            $table->enum('status', $statusValues)
                  ->default(MainStatusEnum::INACTIVE->value)
                  ->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
