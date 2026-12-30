<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. All money columns hold whole rupees.
     */
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->unsignedTinyInteger('age');
            $table->date('age_recorded_on');
            $table->string('gender', 10);
            $table->string('mobile', 20)->nullable()->index();
            $table->string('address')->nullable();
            $table->string('conditions')->nullable();
            $table->string('allergies')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('treatments', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->unsignedInteger('price');
            $table->timestamps();
        });

        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('dose')->nullable();
            $table->string('frequency')->nullable();
            $table->string('duration')->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->dateTime('starts_at')->index();
            $table->string('treatment');
            $table->string('reason')->nullable();
            $table->string('status', 20)->default('Scheduled');
            $table->timestamps();
        });

        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->date('visited_on')->index();
            $table->text('complaint')->nullable();
            $table->json('teeth')->nullable();
            $table->text('diagnosis');
            $table->text('treatment_done')->nullable();
            $table->text('precautions')->nullable();
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('discount')->default(0);
            $table->unsignedBigInteger('total');
            $table->timestamps();
        });

        Schema::create('visit_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->string('description');
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('rate');
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->string('medicine');
            $table->string('dose')->nullable();
            $table->string('frequency')->nullable();
            $table->string('duration')->nullable();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->string('mode', 20);
            $table->date('paid_on');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['payments', 'prescription_items', 'visit_items', 'visits', 'appointments', 'medicines', 'treatments', 'patients'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
