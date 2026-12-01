<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ProposalStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_id')->constrained()->cascadeOnDelete();
            $table->foreignId('provider_id')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('price_minor');
            $table->unsignedSmallInteger('delivery_days');
            $table->text('message');
            $table->string('status')->default(ProposalStatus::Pending->value);
            $table->timestamps();

            $table->unique(['job_id', 'provider_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
