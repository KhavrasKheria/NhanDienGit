<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
/**
 * Thêm cột is_locked vào bảng khuonmat.
 * Khi is_locked = 1 → sinh viên bị loại khỏi vùng nhận diện
 * nhưng dữ liệu vẫn còn nguyên trong DB.
 *
 * Đặt file tại: database/migrations/xxxx_add_is_locked_to_khuonmat.php
 * Chạy: php artisan migrate
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('khuonmat', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false)->after('vector_dt_tong');
        });
    }
 
    public function down(): void
    {
        Schema::table('khuonmat', function (Blueprint $table) {
            $table->dropColumn('is_locked');
        });
    }
};