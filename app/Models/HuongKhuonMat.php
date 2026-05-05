<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HuongKhuonMat extends Model
{
    protected $table = 'huongkhuonmat';
    protected $primaryKey = 'idhkm';
    public $timestamps = false;

    // Danh sách các hướng hợp lệ
    const HUONG_CHINH_DIEN = 'chinh_dien';
    const HUONG_TRAI       = 'trai';
    const HUONG_PHAI       = 'phai';
    const HUONG_TREN       = 'tren';
    const HUONG_DUOI       = 'duoi';

    const ALL_HUONG = [
        self::HUONG_CHINH_DIEN,
        self::HUONG_TRAI,
        self::HUONG_PHAI,
        self::HUONG_TREN,
        self::HUONG_DUOI,
    ];

    protected $fillable = [
        'idkm',
        'huong',
        'url_anh',
        'vector_dt',
    ];

    protected $casts = [
        'vector_dt' => 'array',
    ];

    /**
     * Hướng khuôn mặt thuộc về một khuôn mặt
     */
    public function khuonMat(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(KhuonMat::class, 'idkm', 'idkm');
    }
}