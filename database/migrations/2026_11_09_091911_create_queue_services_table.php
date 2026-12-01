<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('queue_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('queue_id')->constrained('queues')->onDelete('cascade');
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->decimal('biaya', 12, 2)->default(0);
            $table->enum('status', ['confirmed', 'pending', 'rejected'])->default('confirmed');
            $table->text('catatan')->nullable();
            $table->enum('added_by', ['petugas', 'montor'])->default('petugas');
            $table->timestamps();
        });

        // Make service_id in queues nullable to support queues where services are managed via queue_services
        Schema::table('queues', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->change();
        });

        // Backfill existing queues into queue_services
        $existingQueues = DB::table('queues')->whereNotNull('service_id')->get();
        foreach ($existingQueues as $q) {
            $service = DB::table('services')->find($q->service_id);
            if ($service) {
                DB::table('queue_services')->insert([
                    'queue_id' => $q->id,
                    'service_id' => $service->id,
                    'biaya' => $service->biaya,
                    'status' => 'confirmed',
                    'catatan' => null,
                    'added_by' => 'petugas',
                    'created_at' => $q->created_at ?? now(),
                    'updated_at' => $q->updated_at ?? now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_services');

        Schema::table('queues', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable(false)->change();
        });
    }
};
