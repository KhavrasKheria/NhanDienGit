<?php

namespace App\Services;

use App\Models\SinhVien;
use App\Models\KhuonMat;
use App\Models\HuongKhuonMat;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class KhuonMatService
{
    /**
     * Lưu toàn bộ dữ liệu 3 bảng trong một transaction duy nhất.
     * Hỗ trợ 2 mode:
     *   - 'live'   : vector_dt_tong & vector_dt từng hướng đã có sẵn (face-api.js)
     *   - 'upload' : descriptors đã được tính bởi face-api.js phía client và gửi kèm
     */
    public function luuTatCa(array $data): KhuonMat
    {
        return DB::transaction(function () use ($data) {

            $mode = $data['mode'] ?? 'live';

            // ── 1. Upsert bảng sinhvien ──────────────────────────────
            $sinhVien = SinhVien::updateOrCreate(
                ['mssv' => $data['mssv']],
                [
                    'hoten'    => $data['hoten'],
                    'lop'      => $data['lop'],
                    'ngaysinh' => $data['ngaysinh'],
                ]
            );

            // ── 2. Xóa khuôn mặt cũ nếu có (cascade xóa huongkhuonmat) ──
            KhuonMat::where('mssv', $sinhVien->mssv)->delete();

            // ── 3. Lưu ảnh đại diện ra disk ──────────────────────────
            $pathAnhDaiDien = $this->luuBase64(
                $data['anhdaidien'] ?? null,
                $data['mssv'],
                'avatar'
            );

            // ── 4. Xử lý vector tổng ─────────────────────────────────
            // Ưu tiên: dùng vector_dt_tong client gửi lên (cả live lẫn upload)
            // Fallback: tự tính trung bình từ vector_dt của từng hướng
            // Nếu vẫn null: throw lỗi — không để insert null vào DB
            $vectorTong = null;

            if (!empty($data['vector_dt_tong'])) {
                $vectorTong = is_array($data['vector_dt_tong'])
                    ? json_encode($data['vector_dt_tong'])
                    : $data['vector_dt_tong']; // đã là JSON string
            }

            // Fallback: tính từ vector các hướng nếu client không gửi vector_tong
            if (is_null($vectorTong) && !empty($data['directions'])) {
                $collected = [];
                foreach ($data['directions'] as $d) {
                    if (!empty($d['vector_dt'])) {
                        $decoded = is_array($d['vector_dt'])
                            ? $d['vector_dt']
                            : json_decode($d['vector_dt'], true);
                        if (is_array($decoded)) {
                            $collected[] = $decoded;
                        }
                    }
                }
                if (!empty($collected)) {
                    $vectorTong = json_encode(self::tinhVectorTrungBinh($collected));
                }
            }

            // Không có vector nào hợp lệ → báo lỗi rõ ràng, không crash DB
            if (is_null($vectorTong)) {
                throw new \RuntimeException(
                    'Không có vector khuôn mặt hợp lệ. ' .
                        'Vui lòng chụp lại hoặc chọn ảnh có khuôn mặt rõ ràng.'
                );
            }

            // ── 5. Tạo bản ghi khuonmat ──────────────────────────────
            $khuonMat = KhuonMat::create([
                'mssv'           => $sinhVien->mssv,
                'anhdaidien'     => $pathAnhDaiDien,
                'vector_dt_tong' => $vectorTong,
                'is_locked'      => false, // vector đã có → không cần lock
            ]);

            // ── 6. Lưu ảnh & vector từng hướng ──────────────────────
            $huongRows = [];

            foreach ($data['directions'] as $d) {
                $huong   = $d['huong'];
                $pathAnh = $this->luuBase64($d['url_anh'] ?? null, $data['mssv'], $huong);

                $vectorHuong = null;
                if (!empty($d['vector_dt'])) {
                    $vectorHuong = is_array($d['vector_dt'])
                        ? json_encode($d['vector_dt'])
                        : $d['vector_dt']; // đã là JSON string
                }

                $huongRows[] = new HuongKhuonMat([
                    'huong'     => $huong,
                    'url_anh'   => $pathAnh,
                    'vector_dt' => $vectorHuong,
                ]);
            }

            $khuonMat->huongKhuonMats()->saveMany($huongRows);

            return $khuonMat->load('sinhVien', 'huongKhuonMats');
        });
    }

    /**
     * Lưu chuỗi base64 thành file ảnh thật ra storage/app/public.
     * Trả về đường dẫn tương đối lưu vào DB.
     * Nếu không phải base64 data URI thì trả về chuỗi gốc.
     *
     * @param  string|null  $base64   data:image/jpeg;base64,...
     * @param  string       $mssv     Tổ chức theo thư mục MSSV
     * @param  string       $ten      Tên file: avatar | chinh_dien | trai | ...
     * @return string                 VD: "khuonmat/DH52111178/avatar_1710000000.jpg"
     */
    protected function luuBase64(?string $base64, string $mssv, string $ten): string
    {
        if (empty($base64)) return '';

        // Không phải data URI → đã là path, trả nguyên
        if (!str_starts_with($base64, 'data:image/')) {
            return $base64;
        }

        // Parse: data:image/jpeg;base64,<data>
        if (!preg_match('/data:image\/(\w+);base64,(.+)/s', $base64, $m)) {
            Log::warning("KhuonMatService::luuBase64 — không parse được base64 cho {$mssv}/{$ten}");
            return '';
        }

        $ext    = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
        $binary = base64_decode($m[2]);

        if ($binary === false) {
            Log::warning("KhuonMatService::luuBase64 — base64_decode thất bại cho {$mssv}/{$ten}");
            return '';
        }

        $path = 'khuonmat/' . $mssv . '/' . $ten . '_' . time() . '.' . $ext;

        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /**
     * Tính vector trung bình từ mảng các descriptor (128 chiều).
     */
    public static function tinhVectorTrungBinh(array $descriptors): array
    {
        if (empty($descriptors)) return array_fill(0, 128, 0.0);

        $size = count($descriptors[0]);
        $tong = array_fill(0, $size, 0.0);

        foreach ($descriptors as $desc) {
            foreach ($desc as $i => $val) {
                $tong[$i] += (float) $val;
            }
        }

        $count = count($descriptors);
        return array_map(fn($v) => $v / $count, $tong);
    }

    /**
     * Tính khoảng cách Euclidean giữa hai vector.
     */
    public static function khoangCachEuclidean(array $v1, array $v2): float
    {
        $sum = 0.0;
        foreach ($v1 as $i => $val) {
            $sum += ($val - ($v2[$i] ?? 0)) ** 2;
        }
        return sqrt($sum);
    }

    /**
     * Nhận diện sinh viên từ vector khuôn mặt.
     * Bỏ qua các bản ghi đang bị khoá (is_locked = true, chưa có vector).
     */
    public function nhanDien(array $vectorQuery, float $nguong = 0.6): ?SinhVien
    {
        $tatCa = KhuonMat::with('sinhVien')
            ->whereNotNull('vector_dt_tong')
            ->where('is_locked', false)
            ->get();

        $minDist = PHP_FLOAT_MAX;
        $ketQua  = null;

        foreach ($tatCa as $km) {
            $vectorTong = is_array($km->vector_dt_tong)
                ? $km->vector_dt_tong
                : json_decode($km->vector_dt_tong, true);

            if (!is_array($vectorTong)) continue;

            $dist = self::khoangCachEuclidean($vectorQuery, $vectorTong);

            if ($dist < $minDist) {
                $minDist = $dist;
                $ketQua  = $km;
            }
        }

        return ($minDist <= $nguong && $ketQua !== null) ? $ketQua->sinhVien : null;
    }

    /**
     * Cập nhật vector cho khuôn mặt sau khi trích xuất từ ảnh (dùng cho mode upload).
     * Gọi từ Job bất đồng bộ hoặc Python service.
     *
     * @param  int    $idkm
     * @param  array  $directionVectors  [['huong'=>'chinh_dien','vector'=>[...]], ...]
     */
    public function capNhatVectorSauUpload(int $idkm, array $directionVectors): void
    {
        DB::transaction(function () use ($idkm, $directionVectors) {

            $khuonMat   = KhuonMat::findOrFail($idkm);
            $allVectors = [];

            foreach ($directionVectors as $item) {
                $huong  = $item['huong'];
                $vector = $item['vector']; // array 128 chiều

                HuongKhuonMat::where('idkm', $idkm)
                    ->where('huong', $huong)
                    ->update(['vector_dt' => json_encode($vector)]);

                $allVectors[] = $vector;
            }

            $vectorTong = self::tinhVectorTrungBinh($allVectors);

            $khuonMat->update([
                'vector_dt_tong' => json_encode($vectorTong),
                'is_locked'      => false,
            ]);
        });
    }
}
