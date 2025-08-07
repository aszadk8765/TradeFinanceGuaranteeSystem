<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('guarantees', function (Blueprint $table) {
        $table->id();

        $table->string('reference_id')->unique();
        $table->enum('type', ['Bank', 'Bid Bond', 'Insurance', 'Surety']);
        $table->decimal('amount', 15, 2);
        $table->string('currency', 10);
        $table->date('valid_until');

        $table->string('applicant_name');
        $table->text('applicant_address');

        $table->string('beneficiary_name');
        $table->text('beneficiary_address');

        $table->enum('status', ['Draft', 'Under Review', 'Applied', 'Issued'])->default('Draft');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    // public function down(): void
    // {
    //     Schema::dropIfExists('guarantees');
    // }
};
