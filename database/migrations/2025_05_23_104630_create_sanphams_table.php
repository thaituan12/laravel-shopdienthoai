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
        Schema::create('sanphams', function (Blueprint $table) {
            $table->id();
            $table->string('Ten');
           // $table->string('pro_slug')->unique();
            $table->text('MoTa')->nullable();
            $table->decimal('Gia', 10, 2);
            $table->integer('SoLuong');
            $table->integer('SoLuongDaBan')->default(0);
            $table->unsignedBigInteger('id_DanhMuc');
            $table->unsignedBigInteger('id_ThuongHieu');    
            $table->unsignedBigInteger('id_NhaCungCap');
            $table->integer('TrangThai')->default(1);
            $table->timestamps();
             $table->foreign('id_DanhMuc')->references('id')->on('danhmucs')->onDelete('cascade');
            $table->foreign('id_ThuongHieu')->references('id')->on('thuonghieus')->onDelete('cascade');
            $table->foreign('id_NhaCungCap')->references('id')->on('nhacungcaps')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sanphams');
    }
};

