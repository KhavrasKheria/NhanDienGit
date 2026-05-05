<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sinh Viên</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap');

        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --border: #1e1e2e;
            --accent: #6c63ff;
            --accent2: #ff6584;
            --text: #e8e8f0;
            --muted: #555570;
            --input-bg: #16161f;
            --success: #00d4aa;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(108, 99, 255, 0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(255, 101, 132, 0.08) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 560px;
            padding: 24px;
        }

        /* Nút quay về */
        .btn-back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, .04);
            border: 1px solid var(--border);
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            text-decoration: none;
            margin-bottom: 24px;
            transition: all .2s;
        }

        .btn-back-home:hover {
            color: var(--text);
            border-color: rgba(255, 255, 255, .15);
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(108, 99, 255, 0.1);
            border: 1px solid rgba(108, 99, 255, 0.3);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 20px;
        }

        .step-badge::before {
            content: '01';
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 14px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.1;
        }

        h1 span {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .subtitle {
            margin-top: 10px;
            color: var(--muted);
            font-size: 14px;
        }

        /* Steps */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin-bottom: 36px;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }

        .step-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            transition: all 0.3s;
        }

        .step.active .step-circle {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 0 20px rgba(108, 99, 255, 0.5);
        }

        .step.inactive .step-circle {
            background: var(--border);
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .step-label {
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .step.active .step-label {
            color: var(--accent);
        }

        .step-line {
            width: 60px;
            height: 1px;
            background: var(--border);
            margin-bottom: 20px;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 36px;
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
        }

        /* Form */
        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        input,
        select {
            width: 100%;
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 13px 16px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            transition: all 0.2s;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.1);
        }

        input::placeholder {
            color: var(--muted);
        }

        select option {
            background: var(--surface);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* Validation */
        .error-msg {
            font-size: 12px;
            color: var(--accent2);
            margin-top: 5px;
            display: none;
        }

        .form-group.error input {
            border-color: var(--accent2);
        }

        .form-group.error .error-msg {
            display: block;
        }

        /* Buttons */
        .btn-next {
            width: 100%;
            margin-top: 8px;
            padding: 15px;
            background: linear-gradient(135deg, var(--accent), #8b5cf6);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(108, 99, 255, 0.4);
        }

        .btn-next:active {
            transform: translateY(0);
        }

        .btn-icon {
            margin-left: 8px;
            display: inline-block;
            transition: transform 0.3s;
        }

        .btn-next:hover .btn-icon {
            transform: translateX(4px);
        }

        /* Info note */
        .info-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: rgba(108, 99, 255, 0.05);
            border: 1px solid rgba(108, 99, 255, 0.15);
            border-radius: 10px;
            padding: 12px 14px;
            margin-top: 20px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
        }

        .info-note svg {
            flex-shrink: 0;
            margin-top: 1px;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card {
            animation: fadeUp 0.5s ease both;
        }

        .header {
            animation: fadeUp 0.4s ease both;
        }
    </style>
</head>

<body>
    <div class="page-wrapper">

        <!-- Nút quay về trang chủ -->
        <a href="{{ route('index') }}" class="btn-back-home">← Quay về trang nhận diện</a>

        <div class="header">
            <div class="step-badge">Đăng ký khuôn mặt</div>
            <h1>Thêm <span>Sinh Viên</span></h1>
            <p class="subtitle">Nhập thông tin để bắt đầu đăng ký nhận diện khuôn mặt</p>
        </div>

        <div class="steps">
            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-label">Thông tin</div>
            </div>
            <div class="step-line"></div>
            <div class="step inactive">
                <div class="step-circle">2</div>
                <div class="step-label">Quét mặt</div>
            </div>
            <div class="step-line"></div>
            <div class="step inactive">
                <div class="step-circle">3</div>
                <div class="step-label">Hoàn tất</div>
            </div>
        </div>

        <div class="card">
            <form id="formSinhVien" novalidate>
                @csrf
                <div class="form-group" id="group-mssv">
                    <label>Mã số sinh viên</label>
                    <input type="text" id="mssv" name="mssv" placeholder="VD: DH52111178" maxlength="20" />
                    <div class="error-msg">Vui lòng nhập mã số sinh viên</div>
                </div>

                <div class="form-group" id="group-hoten">
                    <label>Họ và tên</label>
                    <input type="text" id="hoten" name="hoten" placeholder="Nguyễn Văn A" maxlength="100" />
                    <div class="error-msg">Vui lòng nhập họ và tên</div>
                </div>

                <div class="form-row">
                    <div class="form-group" id="group-lop">
                        <label>Lớp</label>
                        <input type="text" id="lop" name="lop" placeholder="VD: D21_TH11" maxlength="50" />
                        <div class="error-msg">Vui lòng nhập lớp</div>
                    </div>
                    <div class="form-group" id="group-ngaysinh">
                        <label>Ngày sinh</label>
                        <input type="date" id="ngaysinh" name="ngaysinh" />
                        <div class="error-msg">Vui lòng chọn ngày sinh</div>
                    </div>
                </div>

                <button type="submit" class="btn-next">
                    Tiếp theo — Quét khuôn mặt <span class="btn-icon">→</span>
                </button>
            </form>

            <div class="info-note">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                Dữ liệu chỉ được lưu sau khi hoàn tất tất cả bước. Hệ thống sẽ chụp ảnh khuôn mặt ở nhiều góc độ khác nhau.
            </div>
        </div>
    </div>

    <script>
        document.getElementById('formSinhVien').addEventListener('submit', function(e) {
            e.preventDefault();

            const fields = ['mssv', 'hoten', 'lop', 'ngaysinh'];
            let valid = true;

            fields.forEach(field => {
                const input = document.getElementById(field);
                const group = document.getElementById('group-' + field);
                if (!input.value.trim()) {
                    group.classList.add('error');
                    valid = false;
                } else {
                    group.classList.remove('error');
                }
            });

            if (!valid) return;

            // Lưu vào sessionStorage để các trang tiếp theo dùng
            sessionStorage.setItem('sv_mssv', document.getElementById('mssv').value.trim());
            sessionStorage.setItem('sv_hoten', document.getElementById('hoten').value.trim());
            sessionStorage.setItem('sv_lop', document.getElementById('lop').value.trim());
            sessionStorage.setItem('sv_ngaysinh', document.getElementById('ngaysinh').value);

            // Chuyển sang trang quét khuôn mặt
            window.location.href = "{{ route('quet') }}";
        });

        // Xóa lỗi khi nhập
        ['mssv', 'hoten', 'lop', 'ngaysinh'].forEach(id => {
            document.getElementById(id).addEventListener('input', function() {
                document.getElementById('group-' + id).classList.remove('error');
            });
        });
    </script>
</body>

</html>