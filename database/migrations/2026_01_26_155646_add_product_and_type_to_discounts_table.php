<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->foreignId('product_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            $table->string('discount_type')->default('percentage')->after('name');
            $table->decimal('discount_value', 5, 2)->nullable()->after('discount_type');
            $table->string('label')->nullable()->after('discount_value');
        });
    }

    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropColumn(['product_id', 'discount_type', 'discount_value', 'label']);
        });
    }
};
