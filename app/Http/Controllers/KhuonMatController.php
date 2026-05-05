<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKhuonMatRequest;
use App\Services\KhuonMatService;
use Illuminate\Http\JsonResponse;

class KhuonMatController extends Controller
{
    public function __construct(
        protected KhuonMatService $service
    ) {}

    /** Step 1 – Nhập thông tin sinh viên */
    public function them()
    {
        return view('them');
    }
    public function quet_2()
    {
        return view('quet_2');
    }
    /** Step 2 – Quét khuôn mặt */
    public function quet()
    {
        return view('quet');
    }

    /** Step 3 – Xác nhận và hoàn tất */
    public function khuonmat()
    {
        return view('khuonmat');
    }

    /**
     * Lưu tất cả 3 bảng cùng lúc (gọi từ khuonmat.blade.php qua fetch POST)
     */
    public function store(StoreKhuonMatRequest $request): JsonResponse
    {
        try {
            $khuonMat = $this->service->luuTatCa($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Đăng ký khuôn mặt thành công.',
                'data'    => [
                    'idkm' => $khuonMat->idkm,
                    'mssv' => $khuonMat->mssv,
                ],
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi máy chủ: ' . $e->getMessage(),
            ], 500);
        }
    }
}
