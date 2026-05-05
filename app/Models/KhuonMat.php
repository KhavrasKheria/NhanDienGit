<?php
 
// ════════════════════════════════════════════════════════════════
//  app/Models/KhuonMat.php  — thêm is_locked vào fillable & casts
// ════════════════════════════════════════════════════════════════
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
 
class KhuonMat extends Model
{
    protected $table      = 'khuonmat';
    protected $primaryKey = 'idkm';
    public $timestamps    = false;
 
    protected $fillable = [
        'mssv',
        'anhdaidien',
        'vector_dt_tong',
        'is_locked',       // ← thêm mới
    ];
 
    protected $casts = [
        'vector_dt_tong' => 'array',
        'is_locked'      => 'boolean', // ← thêm mới
    ];
 
    public function sinhVien()
    {
        return $this->belongsTo(SinhVien::class, 'mssv', 'mssv');
    }
 
    public function huongKhuonMats()
    {
        return $this->hasMany(HuongKhuonMat::class, 'idkm', 'idkm');
    }
 
    public function tinhVaTuDongCapNhatVectorTong(): void
    {
        $huongs = $this->huongKhuonMats()->get();
        if ($huongs->isEmpty()) return;
 
        $size = 128;
        $tong = array_fill(0, $size, 0.0);
        foreach ($huongs as $huong) {
            $vec = is_array($huong->vector_dt) ? $huong->vector_dt : json_decode($huong->vector_dt, true);
            foreach ($vec as $i => $val) { $tong[$i] += (float) $val; }
        }
        $count   = $huongs->count();
        $trungBinh = array_map(fn($v) => $v / $count, $tong);
        $this->update(['vector_dt_tong' => $trungBinh]);
    }
}