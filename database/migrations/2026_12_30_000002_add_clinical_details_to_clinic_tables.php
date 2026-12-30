<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. Text columns holding lists contain JSON arrays.
     */
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->text('conditions')->nullable()->change();
            $table->text('allergies')->nullable()->change();
            $table->string('current_medicines')->nullable();
            $table->text('vitals')->nullable();
            $table->text('sensitivities')->nullable();
            $table->string('sensitivity_note')->nullable();
            $table->string('allergy_note')->nullable();
        });

        $this->convertPatientLists(fn (string $text): string => json_encode(
            array_values(array_filter(array_map(trim(...), explode(',', $text)), fn (string $part): bool => $part !== '')),
        ));

        Schema::table('treatments', function (Blueprint $table) {
            $table->unsignedInteger('price')->nullable()->change();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->nullable();
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->string('timing')->nullable();
        });

        Schema::table('prescription_items', function (Blueprint $table) {
            $table->string('timing')->nullable();
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->string('visit_time', 5)->nullable();
            $table->text('vitals')->nullable();
            $table->text('findings')->nullable();
            $table->text('plan')->nullable();
            $table->text('instructions')->nullable();
        });

        Schema::table('appointments', function (Blueprint $table) {
            $table->string('type', 20)->default('booking');
            $table->foreignId('visit_id')->nullable()->comment('The visit a follow-up was booked from')->constrained()->nullOnDelete();
        });

        DB::table('appointments')->where('treatment', 'Follow-up')->update(['type' => 'followup']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('visit_id');
            $table->dropColumn('type');
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->dropColumn(['visit_time', 'vitals', 'findings', 'plan', 'instructions']);
        });

        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropColumn('timing');
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->dropColumn('timing');
        });

        DB::table('treatments')->whereNull('price')->update(['price' => 0]);

        Schema::table('treatments', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'sort_order']);
            $table->unsignedInteger('price')->nullable(false)->change();
        });

        $this->convertPatientLists(fn (string $json): string => mb_substr(implode(', ', json_decode($json, true) ?? []), 0, 255));

        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['current_medicines', 'vitals', 'sensitivities', 'sensitivity_note', 'allergy_note']);
            $table->string('conditions')->nullable()->change();
            $table->string('allergies')->nullable()->change();
        });
    }

    /**
     * @param  Closure(string): string  $convert
     */
    private function convertPatientLists(Closure $convert): void
    {
        foreach (DB::table('patients')->get(['id', 'conditions', 'allergies']) as $patient) {
            DB::table('patients')->where('id', $patient->id)->update([
                'conditions' => $patient->conditions === null ? null : $convert($patient->conditions),
                'allergies' => $patient->allergies === null ? null : $convert($patient->allergies),
            ]);
        }
    }
};
