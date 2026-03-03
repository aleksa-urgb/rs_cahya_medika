<?php
// database/migrations/2024_01_01_000002_create_indicators_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicators', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->string('name');
            $table->string('short_name', 50);
            $table->text('description')->nullable();
            $table->text('formula')->nullable();
            $table->string('numerator_label')->nullable();
            $table->string('denominator_label')->nullable();
            $table->string('unit', 10)->default('%');
            $table->float('target_value');
            $table->enum('target_operator', ['>=', '<=', '>', '<'])->default('>=');
            $table->string('target_label')->nullable();
            $table->string('category', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['is_active', 'sort_order']);
        });

        Schema::create('indicator_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('indicator_id')->constrained()->onDelete('cascade');
            $table->smallInteger('period_year');
            $table->tinyInteger('period_month');
            $table->float('numerator')->default(0);
            $table->float('denominator')->default(0);
            $table->float('value')->nullable();
            $table->text('notes')->nullable();
            $table->string('data_source')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->enum('status', ['draft', 'submitted', 'verified', 'rejected'])->default('draft');
            $table->softDeletes();
            $table->timestamps();
            
            $table->unique(['user_id', 'indicator_id', 'period_year', 'period_month'], 'unique_indicator_period');
            $table->index(['period_year', 'period_month']);
            $table->index(['user_id', 'period_year', 'period_month']);
            $table->index('status');
        });

        Schema::create('monthly_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->smallInteger('period_year');
            $table->tinyInteger('period_month');
            $table->integer('total_indicators')->default(13);
            $table->integer('achieved_indicators')->default(0);
            $table->float('overall_score')->default(0);
            $table->enum('status', ['draft', 'submitted', 'approved'])->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'period_year', 'period_month']);
            $table->index(['period_year', 'period_month']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('action', 100);
            $table->string('model_type', 100)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('url', 1000)->nullable();
            $table->string('method', 10)->nullable();
            $table->timestamp('created_at')->useCurrent();
            
            $table->index(['user_id', 'created_at']);
            $table->index(['action', 'created_at']);
            $table->index(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('monthly_reports');
        Schema::dropIfExists('indicator_data');
        Schema::dropIfExists('indicators');
    }
};
