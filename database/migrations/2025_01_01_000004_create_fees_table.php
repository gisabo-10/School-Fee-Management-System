<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('fee_category_id')->nullable()->constrained('fee_categories')->onDelete('set null');
            $table->string('fee_type');
            $table->string('class');
            $table->decimal('amount', 12, 2);
            $table->string('academic_year');
            $table->string('term')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('late_penalty', 12, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};
