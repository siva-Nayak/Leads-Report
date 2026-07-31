<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bsd_management_records', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable()->index();
            $table->string('complaint_type')->nullable();
            $table->string('incident_aging')->nullable();
            $table->string('repeat_count')->nullable();
            $table->string('bsd_vendor')->nullable();
            $table->string('brand')->nullable();
            $table->string('bsd_vendor_id')->nullable();
            $table->string('case_id')->unique();
            $table->string('client_order_id')->nullable()->index();
            $table->string('product')->nullable();
            $table->date('purchase_date')->nullable();
            $table->string('first_name')->nullable()->index();
            $table->string('state')->nullable()->index();
            $table->string('city')->nullable();
            $table->string('mobile_phone')->nullable()->index();
            $table->date('service_promise_date')->nullable();
            $table->dateTime('partner_acknowledged_on')->nullable();
            $table->string('ageing')->nullable();
            $table->string('owner')->nullable()->index();
            $table->string('dependency')->nullable();
            $table->string('call_status')->nullable();
            $table->date('closure_date')->nullable();
            $table->text('issue_details')->nullable();
            $table->string('replacement_status')->nullable();
            $table->text('brand_comments')->nullable();
            $table->string('bucket')->nullable();
            $table->string('five_sc')->nullable();
            $table->string('contact')->nullable();
            $table->string('uploaded_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bsd_management_records');
    }
};
