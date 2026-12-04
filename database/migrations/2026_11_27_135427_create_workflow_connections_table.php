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
        Schema::create('workflow_connections', function (Blueprint $table) {
            $table->id();


            $table->foreignId('from_node_id')
                ->constrained('workflow_nodes')
                ->cascadeOnDelete();


            $table->foreignId('to_node_id')
                ->constrained('workflow_nodes')
                ->cascadeOnDelete();


            $table->string('source_output')->nullable();


            $table->string('target_input')->nullable();

            $table->timestamps();

            $table->index(['from_node_id', 'to_node_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflow_connections');
    }
};
