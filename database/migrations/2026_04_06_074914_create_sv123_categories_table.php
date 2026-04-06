<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Hàm UP: Dùng để TẠO bảng khi bạn chạy lệnh migrate.
     */
    public function up(): void
    {
        Schema::create('sv123_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Hàm DOWN: Dùng để XÓA bảng khi bạn muốn hoàn tác (rollback).
     */
    public function down(): void
    {
        // Đây chính là dòng bạn đang thắc mắc
        Schema::dropIfExists('sv123_categories');
    }
};