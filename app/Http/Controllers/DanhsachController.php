<?php

namespace App\Http\Controllers;

use App\Models\SinhVien;
use App\Models\KhuonMat;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DanhSachController extends Controller
{
    /**
     * Trang danh sách sinh viên
     * GET /danhsach
     */
    public function index()
    {
        $sinhViens = SinhVien::with([
            'khuonMat',
            'khuonMat.huongKhuonMats',
        ])
        ->orderBy('hoten')
        ->get()
        ->map(function ($sv) {
            // Gắn is_locked từ bảng khuonmat vào sinhvien để blade dùng dễ hơn
            $sv->is_locked = $sv->khuonMat?->is_locked ?? false;
            return $sv;
        });

        return view('danhsach', [
            'sinhViens' => $sinhViens,
            'total'     => $sinhViens->count(),
            'active'    => $sinhViens->where('is_locked', false)->count(),
            'locked'    => $sinhViens->where('is_locked', true)->count(),
        ]);
    }

    /**
     * Khóa hoặc mở khóa nhận diện của một sinh viên
     * POST /sinhvien/{mssv}/toggle-lock
     *
     * Body: { "lock": true|false }
     *
     * Khi lock = true  → is_locked = 1 (loại khỏi vùng nhận diện, dữ liệu còn nguyên)
     * Khi lock = false → is_locked = 0 (đưa trở lại nhận diện)
     */
    public function toggleLock(Request $request, string $mssv): JsonResponse
    {
        $request->validate([
            'lock' => 'required|boolean',
        ]);

        $khuonMat = KhuonMat::where('mssv', $mssv)->first();

        if (!$khuonMat) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy dữ liệu khuôn mặt của sinh viên này.',
            ], 404);
        }

        $khuonMat->update(['is_locked' => $request->boolean('lock')]);

        $action = $request->boolean('lock') ? 'khóa' : 'mở khóa';

        return response()->json([
            'success'   => true,
            'is_locked' => $khuonMat->is_locked,
            'message'   => "Đã {$action} nhận diện thành công.",
        ]);
    }
}