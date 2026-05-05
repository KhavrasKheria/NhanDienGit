<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SinhVien extends Model
{
    protected $table = 'sinhvien';
    protected $primaryKey = 'mssv';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'mssv',
        'hoten',
        'lop',
        'ngaysinh',
    ];

    protected $casts = [
        'ngaysinh' => 'date',
    ];

    /**
     * Một sinh viên có một khuôn mặt
     */
    public function khuonMat(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(KhuonMat::class, 'mssv', 'mssv');
    }
}