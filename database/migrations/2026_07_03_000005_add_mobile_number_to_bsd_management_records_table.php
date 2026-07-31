<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bsd_management_records', function (Blueprint $table) {
            if (! Schema::hasColumn('bsd_management_records', 'mobile_number')) {
                $table->string('mobile_number')->nullable()->after('mobile_phone')->index();
            }

            if (! Schema::hasColumn('bsd_management_records', 'uploaded_at')) {
                $table->timestamp('uploaded_at')->nullable()->after('uploaded_file')->index();
            }
        });

        DB::table('bsd_management_records')
            ->whereNull('mobile_number')
            ->update(['mobile_number' => DB::raw('mobile_phone')]);

        DB::table('bsd_management_records')
            ->whereNull('uploaded_at')
            ->update(['uploaded_at' => DB::raw('updated_at')]);
    }

    public function down(): void
    {
        Schema::table('bsd_management_records', function (Blueprint $table) {
            if (Schema::hasColumn('bsd_management_records', 'uploaded_at')) {
                $table->dropColumn('uploaded_at');
            }

            if (Schema::hasColumn('bsd_management_records', 'mobile_number')) {
                $table->dropColumn('mobile_number');
            }
        });
    }
};
