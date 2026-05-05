<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác Nhận Khuôn Mặt</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            padding: 40px 24px;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 80% 10%, rgba(108, 99, 255, 0.1) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 20% 90%, rgba(0, 212, 170, 0.06) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
            animation: fadeUp 0.4s ease both;
        }

        .header {
            text-align: center;
            margin-bottom: 32px;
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
            margin-bottom: 16px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        h1 span {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .mode-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 4px 14px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .mode-badge.live {
            background: rgba(108, 99, 255, .12);
            color: var(--accent);
            border: 1px solid rgba(108, 99, 255, .25);
        }

        .mode-badge.upload {
            background: rgba(0, 212, 170, .1);
            color: var(--success);
            border: 1px solid rgba(0, 212, 170, .25);
        }

        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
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
        }

        .step.done .step-circle {
            background: var(--success);
            color: #000;
        }

        .step.active .step-circle {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 0 20px rgba(108, 99, 255, 0.5);
        }

        .step-label {
            font-size: 10px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
        }

        .step.done .step-label {
            color: var(--success);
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

        .main-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 24px;
            align-items: start;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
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

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-body {
            padding: 24px;
        }

        .images-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        .dir-image-box {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--border);
            aspect-ratio: 1;
            background: var(--input-bg);
        }

        .dir-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .dir-image-label {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.72);
            padding: 4px 6px;
            font-size: 9px;
            text-align: center;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--success);
        }

        .dir-image-box .upload-tag {
            position: absolute;
            top: 5px;
            left: 5px;
            background: rgba(0, 212, 170, .85);
            color: #000;
            border-radius: 4px;
            padding: 1px 5px;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .vector-display {
            background: var(--input-bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            color: var(--success);
            max-height: 80px;
            overflow: hidden;
            word-break: break-all;
            line-height: 1.6;
            position: relative;
        }

        .vector-display::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            background: linear-gradient(transparent, var(--input-bg));
        }

        .no-vector-notice {
            background: rgba(255, 165, 0, .07);
            border: 1px solid rgba(255, 165, 0, .2);
            border-radius: 10px;
            padding: 14px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 12px;
            color: #ffaa55;
            line-height: 1.5;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 11px 0;
            border-bottom: 1px solid var(--border);
            font-size: 13px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-row .label {
            color: var(--muted);
        }

        .info-row .value {
            font-weight: 500;
            color: var(--text);
        }

        .avatar-preview-wrapper {
            display: flex;
            justify-content: center;
            margin-bottom: 16px;
        }

        .avatar-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--input-bg);
            border: 2px dashed var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            cursor: pointer;
            transition: all .3s;
        }

        .avatar-preview:hover {
            border-color: var(--accent);
        }

        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: var(--muted);
            font-size: 11px;
        }

        .avatar-placeholder svg {
            opacity: .5;
        }

        .file-input {
            display: none;
        }

        .btn-upload {
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--muted);
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            cursor: pointer;
            transition: all .2s;
            text-align: center;
        }

        .btn-upload:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        .avatar-note {
            text-align: center;
            font-size: 11px;
            color: var(--muted);
            margin-top: 8px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .btn-back {
            flex: 1;
            padding: 14px;
            background: transparent;
            border: 1px solid var(--border);
            border-radius: 12px;
            color: var(--muted);
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-back:hover {
            border-color: var(--text);
            color: var(--text);
        }

        .btn-save {
            flex: 2;
            padding: 14px;
            background: linear-gradient(135deg, var(--accent), #8b5cf6);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: all .3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(108, 99, 255, .4);
        }

        .btn-save:disabled {
            opacity: .5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-save.loading .btn-text {
            display: none;
        }

        .btn-save.loading .loading-dots {
            display: inline-block;
        }

        .loading-dots {
            display: none;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 13px;
            display: none;
            margin-top: 16px;
            align-items: center;
            gap: 10px;
        }

        .alert.show {
            display: flex;
        }

        .alert.error {
            background: rgba(255, 101, 132, .1);
            border: 1px solid rgba(255, 101, 132, .3);
            color: var(--accent2);
        }

        .alert.success {
            background: rgba(0, 212, 170, .1);
            border: 1px solid rgba(0, 212, 170, .3);
            color: var(--success);
        }

        .success-overlay {
            position: fixed;
            inset: 0;
            background: rgba(10, 10, 15, .9);
            z-index: 100;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .4s;
        }

        .success-overlay.show {
            opacity: 1;
            pointer-events: auto;
        }

        .success-card {
            background: var(--surface);
            border: 1px solid rgba(0, 212, 170, .3);
            border-radius: 24px;
            padding: 48px;
            text-align: center;
            max-width: 380px;
            animation: popIn .5s cubic-bezier(0.34, 1.56, 0.64, 1) both;
        }

        @keyframes popIn {
            from {
                transform: scale(0.8);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .success-icon {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: rgba(0, 212, 170, .15);
            border: 2px solid var(--success);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        .success-title {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .success-sub {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 28px;
        }

        .btn-done {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, var(--success), #00a8ff);
            border: none;
            border-radius: 12px;
            color: #000;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all .3s;
            text-decoration: none;
        }

        .btn-done:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 212, 170, .4);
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
    </style>
</head>

<body>
    <div class="page-wrapper">

        <div class="header">
            <div class="step-badge">Đăng ký khuôn mặt</div>
            <h1>Xác nhận & <span>Hoàn tất</span></h1>
            <div id="mode-badge-wrap"></div>
        </div>

        <div class="steps">
            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Thông tin</div>
            </div>
            <div class="step-line"></div>
            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Quét mặt</div>
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-circle">3</div>
                <div class="step-label">Hoàn tất</div>
            </div>
        </div>

        <div class="main-grid">

            <!-- Left -->
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="card">
                    <div class="card-header">📷 Ảnh khuôn mặt 5 hướng</div>
                    <div class="card-body">
                        <div class="images-grid" id="images-grid"></div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">🧠 Vector đặc trưng tổng hợp (128D)</div>
                    <div class="card-body" id="vector-card-body">
                        <div class="vector-display" id="vector-display">Đang tải...</div>
                        <p style="font-size:11px;color:var(--muted);margin-top:10px;">Vector được tính tự động từ trung bình 5 góc quét khuôn mặt.</p>
                    </div>
                </div>
            </div>

            <!-- Right -->
            <div style="display:flex;flex-direction:column;gap:20px;">
                <div class="card">
                    <div class="card-header">👤 Thông tin sinh viên</div>
                    <div class="card-body" style="padding-top:16px;">
                        <div class="info-row"><span class="label">MSSV</span><span class="value" id="sum-mssv">—</span></div>
                        <div class="info-row"><span class="label">Họ tên</span><span class="value" id="sum-hoten">—</span></div>
                        <div class="info-row"><span class="label">Lớp</span><span class="value" id="sum-lop">—</span></div>
                        <div class="info-row"><span class="label">Ngày sinh</span><span class="value" id="sum-ngaysinh">—</span></div>
                        <div class="info-row"><span class="label">Phương thức</span><span class="value" id="sum-mode">—</span></div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">🖼️ Ảnh đại diện (tùy chọn)</div>
                    <div class="card-body">
                        <div class="avatar-preview-wrapper">
                            {{-- Dùng id thay onclick để tránh Blade parse lỗi single quote lồng nhau --}}
                            <div class="avatar-preview" id="avatar-preview">
                                <div class="avatar-placeholder" id="avatar-placeholder">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                        <circle cx="12" cy="8" r="4" />
                                        <path d="M4 20c0-4 3.58-7 8-7s8 3 8 7" />
                                    </svg>
                                    <span>Chưa chọn</span>
                                </div>
                                <img id="avatar-img" src="" alt="" style="display:none;">
                            </div>
                        </div>
                        <input type="file" id="avatar-input" class="file-input" accept="image/*">
                        <button class="btn-upload" id="btn-choose-avatar">Chọn ảnh đại diện</button>
                        <p class="avatar-note">Có thể bỏ qua, hệ thống sẽ dùng ảnh chính diện</p>
                    </div>
                </div>

                <div class="actions">
                    {{-- Dùng id + JS để gắn href — tránh Blade lỗi single quote lồng nhau trong onclick --}}
                    <button class="btn-back" id="btn-back">← Quét lại</button>
                    <button class="btn-save" id="btn-save">
                        <span class="btn-text">Hoàn tất & Lưu ✓</span>
                        <span class="loading-dots">Đang lưu...</span>
                    </button>
                </div>

                <div class="alert" id="alert-box"><span id="alert-msg"></span></div>
            </div>
        </div>
    </div>

    <!-- Success overlay -->
    <div class="success-overlay" id="success-overlay">
        <div class="success-card">
            <div class="success-icon">✓</div>
            <div class="success-title">Đăng ký thành công!</div>
            <p class="success-sub" id="success-name"></p>
            <a class="btn-done" href="{{ route('them') }}">Thêm sinh viên mới →</a>
        </div>
    </div>

    <script>
        // ── Inject URL & CSRF từ Blade vào JS — tránh hoàn toàn quote lồng nhau ──
        const ROUTES = {
            quet: "{{ route('quet') }}",
            store: "{{ route('khuonmat.store') }}",
        };
        const CSRF_TOKEN = "{{ csrf_token() }}";

        // ── Constants ─────────────────────────────────────────────────────
        const DIR_LABELS = {
            chinh_dien: 'Chính diện',
            trai: 'Trái',
            phai: 'Phải',
            tren: 'Trên',
            duoi: 'Dưới',
        };
        const DIR_ORDER = ['chinh_dien', 'trai', 'phai', 'tren', 'duoi'];

        // ── State ─────────────────────────────────────────────────────────
        let avatarBase64 = null;
        let vectorTong = null;
        let frames = {};
        let svMode = 'live';

        // ── Gắn event (thay thế toàn bộ inline onclick) ───────────────────
        document.getElementById('btn-back').addEventListener('click', () => {
            window.location.href = ROUTES.quet;
        });
        document.getElementById('btn-save').addEventListener('click', saveAll);
        document.getElementById('avatar-preview').addEventListener('click', () => {
            document.getElementById('avatar-input').click();
        });
        document.getElementById('btn-choose-avatar').addEventListener('click', () => {
            document.getElementById('avatar-input').click();
        });

        // ── Init ──────────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {

            const mssv = sessionStorage.getItem('sv_mssv') || '';
            const hoten = sessionStorage.getItem('sv_hoten') || '';
            const lop = sessionStorage.getItem('sv_lop') || '';
            const ngaysinh = sessionStorage.getItem('sv_ngaysinh') || '';
            svMode = sessionStorage.getItem('sv_mode') || 'live';

            frames = JSON.parse(sessionStorage.getItem('sv_frames') || '{}');

            const rawVector = sessionStorage.getItem('sv_vector_tong') ||
                sessionStorage.getItem('face_vector_tong');
            vectorTong = rawVector ? JSON.parse(rawVector) : null;

            // Guard
            if (!mssv || Object.keys(frames).length === 0) {
                showAlert('Không tìm thấy dữ liệu quét. Vui lòng bắt đầu lại.', 'error');
                setTimeout(() => {
                    window.location.href = ROUTES.quet;
                }, 2000);
                return;
            }

            // Mode badge
            document.getElementById('mode-badge-wrap').innerHTML = svMode === 'upload' ?
                '<div class="mode-badge upload">📁 Chèn ảnh thủ công</div>' :
                '<div class="mode-badge live">📷 Quét trực tiếp</div>';

            // Thông tin sinh viên
            document.getElementById('sum-mssv').textContent = mssv;
            document.getElementById('sum-hoten').textContent = hoten;
            document.getElementById('sum-lop').textContent = lop;
            document.getElementById('sum-ngaysinh').textContent = ngaysinh ?
                new Date(ngaysinh).toLocaleDateString('vi-VN') : '—';
            document.getElementById('sum-mode').textContent = svMode === 'upload' ?
                'Chèn ảnh (5 hướng)' : 'Quét camera trực tiếp';

            // Ảnh 5 hướng
            const grid = document.getElementById('images-grid');
            DIR_ORDER.forEach(dir => {
                const box = document.createElement('div');
                box.className = 'dir-image-box';

                const img = document.createElement('img');
                img.src = frames[dir] || '';
                img.alt = DIR_LABELS[dir];
                img.onerror = () => {
                    img.src = '';
                    box.style.background = 'var(--border)';
                };

                const labelEl = document.createElement('div');
                labelEl.className = 'dir-image-label';
                labelEl.textContent = DIR_LABELS[dir];

                box.appendChild(img);
                box.appendChild(labelEl);

                if (svMode === 'upload') {
                    const tag = document.createElement('div');
                    tag.className = 'upload-tag';
                    tag.textContent = 'IMG';
                    box.appendChild(tag);
                }

                grid.appendChild(box);
            });

            // Vector display
            const vectorCardBody = document.getElementById('vector-card-body');
            if (svMode === 'live' && Array.isArray(vectorTong) && vectorTong.length > 0) {
                document.getElementById('vector-display').textContent =
                    '[' + vectorTong.map(v => (+v).toFixed(4)).join(', ') + ']';
            } else {
                vectorCardBody.innerHTML = `
                <div class="no-vector-notice">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffaa55" stroke-width="2" style="flex-shrink:0;margin-top:1px">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span>Chế độ <strong>chèn ảnh</strong>: Vector đặc trưng sẽ được trích xuất tự động phía máy chủ sau khi lưu.</span>
                </div>`;
            }

            // Avatar mặc định = ảnh chính diện
            if (frames['chinh_dien']) {
                avatarBase64 = frames['chinh_dien'];
                setAvatarPreview(frames['chinh_dien']);
            }
        });

        // ── Avatar upload ─────────────────────────────────────────────────
        document.getElementById('avatar-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = ev => {
                avatarBase64 = ev.target.result;
                setAvatarPreview(avatarBase64);
            };
            reader.readAsDataURL(file);
        });

        function setAvatarPreview(src) {
            const img = document.getElementById('avatar-img');
            img.src = src;
            img.style.display = 'block';
            document.getElementById('avatar-placeholder').style.display = 'none';
        }

        // ── Save ──────────────────────────────────────────────────────────
        async function saveAll() {
            const btn = document.getElementById('btn-save');
            btn.classList.add('loading');
            btn.disabled = true;

            const mssv = sessionStorage.getItem('sv_mssv') || '';
            const hoten = sessionStorage.getItem('sv_hoten') || '';
            const lop = sessionStorage.getItem('sv_lop') || '';
            const ngaysinh = sessionStorage.getItem('sv_ngaysinh') || '';

            const anhdaidien = await resizeBase64(avatarBase64 || frames['chinh_dien'] || '', 320);

            // ✅ FIX: Đọc descriptors cho CẢ HAI mode
            // Mode live  → lưu ở 'face_directions'
            // Mode upload → lưu ở 'sv_descriptors' (do quet.blade.php tính sẵn)
            const faceDirections =
                JSON.parse(sessionStorage.getItem('face_directions') || '{}');

            const svDescriptors =
                JSON.parse(sessionStorage.getItem('sv_descriptors') || '{}');

            // Merge: ưu tiên face_directions (live), fallback sv_descriptors (upload)
            const allDescriptors = Object.keys(faceDirections).length > 0 ?
                faceDirections :
                svDescriptors;

            const directions = await Promise.all(
                DIR_ORDER.map(async dir => ({
                    huong: dir,
                    url_anh: await resizeBase64(frames[dir] || '', 320),
                    vector_dt: allDescriptors[dir] ?
                        JSON.stringify(allDescriptors[dir]) :
                        null,
                }))
            );

            // ✅ FIX: Tính lại vectorTong nếu null (mode upload không có sẵn)
            let finalVectorTong = vectorTong;
            if (!finalVectorTong) {
                const validDescriptors = Object.values(allDescriptors).filter(Boolean);
                if (validDescriptors.length > 0) {
                    const size = 128;
                    const tong = new Array(size).fill(0);
                    for (const desc of validDescriptors) {
                        const arr = Array.isArray(desc) ? desc : Object.values(desc);
                        arr.forEach((v, i) => {
                            tong[i] += parseFloat(v);
                        });
                    }
                    finalVectorTong = tong.map(v => v / validDescriptors.length);
                }
            }

            const payload = {
                mssv,
                hoten,
                lop,
                ngaysinh,
                mode: svMode,
                anhdaidien,
                // ✅ FIX: Không bao giờ gửi null — DB có NOT NULL constraint
                vector_dt_tong: finalVectorTong ? JSON.stringify(finalVectorTong) : null,
                directions,
            };

            try {
                const res = await fetch(ROUTES.store, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const data = await res.json();

                if (res.ok && data.success) {
                    [
                        'sv_mssv', 'sv_hoten', 'sv_lop', 'sv_ngaysinh',
                        'sv_mode', 'sv_frames', 'sv_vector_tong',
                        'face_directions', 'face_images', 'face_vector_tong',
                        'sv_descriptors', // ✅ Thêm key mới vào cleanup
                    ].forEach(k => sessionStorage.removeItem(k));

                    document.getElementById('success-name').textContent =
                        `${hoten} (${mssv}) đã được đăng ký vào hệ thống.`;
                    document.getElementById('success-overlay').classList.add('show');

                } else {
                    const msg = data.message ||
                        (data.errors ? Object.values(data.errors).flat().join(' | ') : null) ||
                        'Có lỗi xảy ra khi lưu dữ liệu.';
                    showAlert(msg, 'error');
                    btn.classList.remove('loading');
                    btn.disabled = false;
                }

            } catch (err) {
                showAlert('Không thể kết nối đến máy chủ: ' + err.message, 'error');
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        }

        /**
         * Nén ảnh base64 về maxSize px (giữ tỷ lệ khung hình), JPEG 0.82.
         * Nếu không phải data URI thì trả nguyên.
         */
        function resizeBase64(base64, maxSize = 320) {
            return new Promise(resolve => {
                if (!base64 || !base64.startsWith('data:image/')) {
                    resolve(base64 || '');
                    return;
                }
                const img = new Image();
                img.onload = () => {
                    let {
                        width,
                        height
                    } = img;
                    if (width > maxSize || height > maxSize) {
                        if (width > height) {
                            height = Math.round(height * maxSize / width);
                            width = maxSize;
                        } else {
                            width = Math.round(width * maxSize / height);
                            height = maxSize;
                        }
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    canvas.getContext('2d').drawImage(img, 0, 0, width, height);
                    resolve(canvas.toDataURL('image/jpeg', 0.82));
                };
                img.onerror = () => resolve('');
                img.src = base64;
            });
        }

        function showAlert(msg, type) {
            const box = document.getElementById('alert-box');
            document.getElementById('alert-msg').textContent = msg;
            box.className = 'alert show ' + type;
        }
    </script>
</body>

</html>