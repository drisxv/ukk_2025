<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create("tanggapan", function (Blueprint $table) {
            $table->id();
            $table->dateTime("tgl_tanggapan");
            $table->text("isi_tanggapan");
            $table->unsignedBigInteger("user_id");
            $table
                ->foreign("user_id")
                ->references("id")
                ->on("users")
                ->onDelete("cascade");
            $table->unsignedBigInteger("pengaduan_id");
            $table
                ->foreign("pengaduan_id")
                ->references("id")
                ->on("pengaduan")
                ->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("tanggapan");
    }
};
