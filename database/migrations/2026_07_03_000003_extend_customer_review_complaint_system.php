<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (! Schema::hasColumn('complaints', 'customer_name')) {
                $table->string('customer_name')->nullable()->after('order_id');
            }
            if (! Schema::hasColumn('complaints', 'product_name')) {
                $table->string('product_name')->nullable()->after('customer_name');
            }
            if (! Schema::hasColumn('complaints', 'rating')) {
                $table->unsignedTinyInteger('rating')->nullable()->after('product_name');
            }
            if (! Schema::hasColumn('complaints', 'complaint_reason')) {
                $table->text('complaint_reason')->nullable()->after('complaint_type');
            }
            if (! Schema::hasColumn('complaints', 'review_text')) {
                $table->text('review_text')->nullable()->after('complaint_reason');
            }
            if (! Schema::hasColumn('complaints', 'remarks')) {
                $table->text('remarks')->nullable()->after('review_text');
            }
            if (! Schema::hasColumn('complaints', 'upload_date')) {
                $table->timestamp('upload_date')->nullable()->after('remarks');
            }
        });

        Schema::table('reviews', function (Blueprint $table) {
            if (! Schema::hasColumn('reviews', 'complaint_id')) {
                $table->unsignedBigInteger('complaint_id')->nullable()->after('review_id');
            }
            if (! Schema::hasColumn('reviews', 'review_text')) {
                $table->text('review_text')->nullable()->after('rating');
            }
            if (! Schema::hasColumn('reviews', 'complaint_reason')) {
                $table->text('complaint_reason')->nullable()->after('review_text');
            }
            if (! Schema::hasColumn('reviews', 'is_historical_resolved')) {
                $table->boolean('is_historical_resolved')->default(false)->after('complaint_reason');
            }
        });

        if (! Schema::hasTable('low_ratings')) {
            Schema::create('low_ratings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('complaint_id')->nullable();
                $table->string('order_id')->index();
                $table->unsignedTinyInteger('current_rating')->nullable();
                $table->text('complaint_reason')->nullable();
                $table->string('status')->default('Open');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('comparison_reports')) {
            Schema::create('comparison_reports', function (Blueprint $table) {
                $table->id();
                $table->string('order_id')->index();
                $table->string('customer_name')->nullable();
                $table->string('product_name')->nullable();
                $table->string('old_file')->nullable();
                $table->string('new_file')->nullable();
                $table->unsignedTinyInteger('old_rating')->nullable();
                $table->unsignedTinyInteger('new_rating')->nullable();
                $table->integer('difference')->default(0);
                $table->timestamp('generated_date')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('audit_logs')) {
            Schema::create('audit_logs', function (Blueprint $table) {
                $table->id();
                $table->string('order_id')->index();
                $table->text('old_reason')->nullable();
                $table->text('new_reason')->nullable();
                $table->string('updated_by')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('comparison_reports');
        Schema::dropIfExists('low_ratings');

        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['complaint_id', 'review_text', 'complaint_reason', 'is_historical_resolved']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'product_name', 'rating', 'complaint_reason', 'review_text', 'remarks', 'upload_date']);
        });
    }
};
