<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\HuongKhuonMat;

class StoreKhuonMatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUploadMode = $this->input('mode') === 'upload';

        return [
            // ── Sinh viên ──────────────────────────────────────────────
            'mssv'              => ['required', 'string', 'max:20'],
            'hoten'             => ['required', 'string', 'max:100'],
            'lop'               => ['required', 'string', 'max:50'],
            'ngaysinh'          => ['required', 'date', 'before:today'],

            // ── Phương thức quét ───────────────────────────────────────
            'mode'              => ['nullable', 'string', 'in:live,upload'],

            // ── Khuôn mặt ─────────────────────────────────────────────
            'anhdaidien'        => ['nullable', 'string'],

            // Mode upload: vector_dt_tong null (server tự trích xuất)
            // Mode live:   vector_dt_tong bắt buộc
            'vector_dt_tong'    => $isUploadMode
                ? ['nullable', 'string']
                : ['required', 'string'],

            // ── Hướng khuôn mặt ───────────────────────────────────────
            'directions'             => ['required', 'array', 'size:5'],
            'directions.*.huong'     => ['required', 'string', 'in:' . implode(',', HuongKhuonMat::ALL_HUONG)],
            'directions.*.url_anh'   => ['nullable', 'string'],

            // Mode upload: vector_dt mỗi hướng null (server tự trích xuất)
            // Mode live:   vector_dt mỗi hướng bắt buộc
            'directions.*.vector_dt' => $isUploadMode
                ? ['nullable', 'string']
                : ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'mssv.required'                   => 'Mã số sinh viên không được để trống.',
            'mssv.max'                        => 'Mã số sinh viên tối đa 20 ký tự.',
            'hoten.required'                  => 'Họ tên không được để trống.',
            'lop.required'                    => 'Lớp không được để trống.',
            'ngaysinh.required'               => 'Ngày sinh không được để trống.',
            'ngaysinh.date'                   => 'Ngày sinh không hợp lệ.',
            'ngaysinh.before'                 => 'Ngày sinh phải trước ngày hôm nay.',
            'mode.in'                         => 'Phương thức không hợp lệ. Chỉ chấp nhận: live, upload.',
            'vector_dt_tong.required'         => 'Vector tổng không được để trống (chế độ quét trực tiếp).',
            'directions.required'             => 'Cần đủ 5 hướng khuôn mặt.',
            'directions.size'                 => 'Phải có đúng 5 hướng khuôn mặt.',
            'directions.*.huong.required'     => 'Tên hướng không được để trống.',
            'directions.*.huong.in'           => 'Hướng không hợp lệ. Chỉ chấp nhận: chinh_dien, trai, phai, tren, duoi.',
            'directions.*.vector_dt.required' => 'Vector mỗi hướng không được để trống (chế độ quét trực tiếp).',
        ];
    }

    /**
     * Chuẩn hoá dữ liệu trước khi validate:
     * - Decode JSON string → array nếu cần
     * - Đặt mode mặc định là 'live' nếu không có
     */
    protected function prepareForValidation(): void
    {
        // Decode directions nếu gửi dạng JSON string
        if (is_string($this->directions)) {
            $this->merge([
                'directions' => json_decode($this->directions, true) ?? [],
            ]);
        }

        // Đặt mode mặc định
        if (!$this->has('mode') || !in_array($this->mode, ['live', 'upload'])) {
            $this->merge(['mode' => 'live']);
        }

        // Mode upload: đảm bảo vector_dt_tong = null thay vì string rỗng
        if ($this->input('mode') === 'upload') {
            if (empty($this->input('vector_dt_tong'))) {
                $this->merge(['vector_dt_tong' => null]);
            }

            // Đảm bảo vector_dt từng hướng = null nếu rỗng
            $directions = $this->input('directions', []);
            $directions = array_map(function ($d) {
                if (isset($d['vector_dt']) && empty($d['vector_dt'])) {
                    $d['vector_dt'] = null;
                }
                return $d;
            }, $directions);
            $this->merge(['directions' => $directions]);
        }
    }
}
