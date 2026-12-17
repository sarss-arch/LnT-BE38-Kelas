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
        Schema::create('item_details', function (Blueprint $table) {
            $table->id();
            $table->decimal("weight");
            $table->decimal("length");
            $table->decimal("width");
            $table->decimal("height");
            $table->string("manufacturer");
            $table->unsignedBigInteger("item_id");
            $table->timestamps();
            $table->foreign("item_id")
                ->references("id")
                ->on("items")
                ->onUpdate("cascade")
                ->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_details');
    }
};
