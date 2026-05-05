<?php

namespace App\Http\Controllers;

use App\Models\KhuonMat;
use App\Models\SinhVien;
use Illuminate\Http\JsonResponse;

class NhanDienController extends Controller
{
    /** GET / — Trang chủ nhận diện */
    public function index()
    {
        return view('index');
    }
    public function index_2()
    {
        return view('index_2');
    }

    /**
     * GET /api/khuonmat/all-directions
     * Tất cả hướng của từng sinh viên — script.js dùng API này
     */
    public function allDirections(): JsonResponse
    {
        $data = KhuonMat::with(['sinhVien', 'huongKhuonMats'])
            ->where('is_locked', false)
            ->get()
            ->map(fn($km) => [
                'mssv'       => $km->mssv,
                'hoten'      => $km->sinhVien?->hoten ?? '',
                'lop'        => $km->sinhVien?->lop   ?? '',
                'ngaysinh'   => $km->sinhVien?->ngaysinh,
                'anhdaidien' => $km->anhdaidien,
                'directions' => $km->huongKhuonMats->map(fn($h) => [
                    'huong'     => $h->huong,
                    'vector_dt' => is_array($h->vector_dt)
                        ? $h->vector_dt
                        : json_decode($h->vector_dt, true),
                ])->values(),
            ]);

        return response()->json($data);
    }

    /**
     * GET /api/khuonmat/descriptors
     * Vector trung bình — giữ lại để dùng nếu cần
     */
    public function descriptors(): JsonResponse
    {
        $data = KhuonMat::with('sinhVien')
            ->whereNotNull('vector_dt_tong')
            ->where('is_locked', false)
            ->get()
            ->map(fn($km) => [
                'mssv'           => $km->mssv,
                'hoten'          => $km->sinhVien?->hoten ?? '',
                'lop'            => $km->sinhVien?->lop   ?? '',
                'ngaysinh'       => $km->sinhVien?->ngaysinh,
                'anhdaidien'     => $km->anhdaidien,
                'vector_dt_tong' => $km->vector_dt_tong,
            ]);

        return response()->json($data);
    }

    /**
     * GET /api/sinhvien/{mssv}
     * Thông tin chi tiết một sinh viên
     */
    public function sinhVienInfo(string $mssv): JsonResponse
    {
        $sv = SinhVien::with('khuonMat')->where('mssv', $mssv)->first();
        if (!$sv) return response()->json(['error' => 'Không tìm thấy'], 404);

        return response()->json([
            'mssv'       => $sv->mssv,
            'hoten'      => $sv->hoten,
            'lop'        => $sv->lop,
            'ngaysinh'   => $sv->ngaysinh,
            'anhdaidien' => $sv->khuonMat?->anhdaidien ?? '',
        ]);
    }
}
