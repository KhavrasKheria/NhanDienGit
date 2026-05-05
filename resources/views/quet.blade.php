<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký Khuôn Mặt</title>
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
            --error: #ff4d6d;
            --warning: #ffb347;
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
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 50% at 20% 20%, rgba(108, 99, 255, .12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(255, 101, 132, .08) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        .page-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 660px;
            padding: 24px;
        }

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

        .header {
            text-align: center;
            margin-bottom: 32px;
            animation: fadeUp .4s ease both;
        }

        .step-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(108, 99, 255, .1);
            border: 1px solid rgba(108, 99, 255, .3);
            border-radius: 100px;
            padding: 6px 16px;
            font-size: 12px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 16px;
        }

        .step-badge::before {
            content: '02';
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 14px;
        }

        h1 {
            font-family: 'Syne', sans-serif;
            font-size: 34px;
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
            margin-top: 8px;
            color: var(--muted);
            font-size: 14px;
        }

        /* Steps */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 28px;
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
            transition: all .3s;
        }

        .step.done .step-circle {
            background: var(--success);
            color: #000;
        }

        .step.active .step-circle {
            background: var(--accent);
            color: #fff;
            box-shadow: 0 0 20px rgba(108, 99, 255, .5);
        }

        .step.inactive .step-circle {
            background: var(--border);
            color: var(--muted);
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

        .step.done .step-label {
            color: var(--success);
        }

        .step-line {
            width: 60px;
            height: 1px;
            background: var(--border);
            margin-bottom: 20px;
        }

        /* Model loading banner */
        .model-banner {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(108, 99, 255, .08);
            border: 1px solid rgba(108, 99, 255, .2);
            border-radius: 10px;
            padding: 11px 14px;
            margin-bottom: 20px;
            font-size: 12px;
            color: var(--accent);
            transition: all .4s;
        }

        .model-banner.ready {
            background: rgba(0, 212, 170, .07);
            border-color: rgba(0, 212, 170, .2);
            color: var(--success);
        }

        .model-banner.error {
            background: rgba(255, 77, 109, .07);
            border-color: rgba(255, 77, 109, .2);
            color: var(--error);
        }

        .spinner {
            width: 14px;
            height: 14px;
            border: 2px solid rgba(108, 99, 255, .3);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            flex-shrink: 0;
        }

        .model-banner.ready .spinner,
        .model-banner.error .spinner {
            display: none;
        }

        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 32px;
            position: relative;
            overflow: hidden;
            animation: fadeUp .5s ease both;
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

        /* Upload progress */
        .upload-progress {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
        }

        .upload-bar-bg {
            flex: 1;
            height: 5px;
            background: var(--border);
            border-radius: 100px;
            overflow: hidden;
        }

        .upload-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--accent), var(--success));
            border-radius: 100px;
            transition: width .4s ease;
        }

        .upload-count {
            font-size: 12px;
            color: var(--muted);
            white-space: nowrap;
        }

        .upload-count span {
            color: var(--text);
            font-weight: 600;
        }

        /* Grid */
        .upload-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .upload-slot:first-child {
            grid-column: 1 / -1;
        }

        .upload-slot {
            position: relative;
            border-radius: 12px;
            border: 1.5px dashed var(--border);
            background: var(--input-bg);
            overflow: hidden;
            transition: border-color .25s, background .25s;
            cursor: pointer;
            user-select: none;
        }

        .upload-slot.state-checking {
            pointer-events: none;
            border-style: solid;
            border-color: var(--warning);
        }

        .upload-slot.state-ok {
            border-style: solid;
            border-color: var(--success);
        }

        .upload-slot.state-fail {
            border-style: solid;
            border-color: var(--error);
        }

        .upload-slot:hover:not(.state-checking) {
            border-color: var(--accent);
            background: rgba(108, 99, 255, .05);
        }

        .upload-slot:first-child .slot-inner {
            padding: 28px 20px;
        }

        .slot-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 20px 12px;
            min-height: 110px;
            pointer-events: none;
        }

        .slot-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(108, 99, 255, .12);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-slot.state-ok .slot-icon {
            background: rgba(0, 212, 170, .12);
        }

        .upload-slot.state-fail .slot-icon {
            background: rgba(255, 77, 109, .12);
        }

        .slot-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            text-align: center;
        }

        .upload-slot.state-ok .slot-label {
            color: var(--success);
        }

        .upload-slot.state-fail .slot-label {
            color: var(--error);
        }

        .upload-slot.state-checking .slot-label {
            color: var(--warning);
        }

        .slot-sub {
            font-size: 10px;
            color: var(--muted);
        }

        /* Preview */
        .slot-preview {
            position: absolute;
            inset: 0;
            object-fit: cover;
            width: 100%;
            height: 100%;
            display: none;
            border-radius: 11px;
        }

        .upload-slot.has-image .slot-preview {
            display: block;
        }

        .upload-slot.has-image .slot-inner {
            opacity: 0;
        }

        /* Badge */
        .slot-status-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            border-radius: 100px;
            width: 26px;
            height: 26px;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            z-index: 5;
        }

        .upload-slot.has-image .slot-status-badge {
            display: flex;
        }

        .upload-slot.state-ok .slot-status-badge {
            background: var(--success);
            color: #000;
        }

        .upload-slot.state-fail .slot-status-badge {
            background: var(--error);
            color: #fff;
        }

        .upload-slot.state-checking .slot-status-badge {
            background: rgba(255, 179, 71, .95);
            color: #000;
        }

        /* Badge spinner (checking) */
        .badge-spin {
            display: none;
            width: 13px;
            height: 13px;
            border: 2px solid rgba(0, 0, 0, .2);
            border-top-color: #000;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .upload-slot.state-checking .badge-icon {
            display: none;
        }

        .upload-slot.state-checking .badge-spin {
            display: block;
        }

        /* Error tip */
        .slot-error-tip {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 77, 109, .92);
            color: #fff;
            font-size: 10px;
            font-weight: 500;
            padding: 5px 8px;
            text-align: center;
            display: none;
            backdrop-filter: blur(4px);
            z-index: 5;
            line-height: 1.4;
        }

        .upload-slot.state-fail .slot-error-tip {
            display: block;
        }

        /* Remove */
        .slot-remove {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(255, 101, 132, .9);
            color: #fff;
            border: none;
            border-radius: 100px;
            width: 22px;
            height: 22px;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            line-height: 1;
            z-index: 10;
        }

        .upload-slot.has-image:hover .slot-remove {
            display: flex;
        }

        input[type="file"] {
            display: none;
        }

        /* Summary */
        .validation-summary {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 12px;
            transition: all .3s;
        }

        .validation-summary.hidden {
            display: none;
        }

        .validation-summary.checking {
            background: rgba(255, 179, 71, .08);
            border: 1px solid rgba(255, 179, 71, .25);
            color: var(--warning);
        }

        .validation-summary.partial {
            background: rgba(255, 77, 109, .07);
            border: 1px solid rgba(255, 77, 109, .2);
            color: var(--error);
        }

        .validation-summary.progress {
            background: rgba(108, 99, 255, .07);
            border: 1px solid rgba(108, 99, 255, .2);
            color: var(--accent);
        }

        .validation-summary.all-ok {
            background: rgba(0, 212, 170, .07);
            border: 1px solid rgba(0, 212, 170, .2);
            color: var(--success);
        }

        /* Btn next */
        .btn-next {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: all .3s;
            letter-spacing: .4px;
            background: linear-gradient(135deg, var(--accent), #8b5cf6);
            color: #fff;
        }

        .btn-next:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(108, 99, 255, .4);
        }

        .btn-next:disabled {
            opacity: .35;
            cursor: not-allowed;
            transform: none;
        }

        /* Info note */
        .info-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: rgba(108, 99, 255, .05);
            border: 1px solid rgba(108, 99, 255, .15);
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

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>

<body>
    <div class="page-wrapper">

        <a href="{{ route('them') }}" class="btn-back-home">← Quay về bước nhập thông tin</a>

        <div class="header">
            <div class="step-badge">Đăng ký khuôn mặt</div>
            <h1>Tải Lên <span>Khuôn Mặt</span></h1>
            <p class="subtitle">Tải 5 ảnh khuôn mặt theo từng hướng — face-api.js kiểm tra ngay trên trình duyệt</p>
        </div>

        <div class="steps">
            <div class="step done">
                <div class="step-circle">✓</div>
                <div class="step-label">Thông tin</div>
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-circle">2</div>
                <div class="step-label">Quét mặt</div>
            </div>
            <div class="step-line"></div>
            <div class="step inactive">
                <div class="step-circle">3</div>
                <div class="step-label">Hoàn tất</div>
            </div>
        </div>

        <!-- Model loading banner -->
        <div class="model-banner" id="model-banner">
            <div class="spinner"></div>
            <span id="model-banner-text">Đang tải mô hình face-api.js...</span>
        </div>

        <div class="card">

            <div class="upload-progress">
                <div class="upload-bar-bg">
                    <div class="upload-bar-fill" id="upload-bar" style="width:0%"></div>
                </div>
                <div class="upload-count"><span id="upload-count-num">0</span>/5 ảnh hợp lệ</div>
            </div>

            <div class="validation-summary hidden" id="val-summary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span id="val-summary-text"></span>
            </div>

            <div class="upload-grid">

                <!-- Chính diện -->
                <div class="upload-slot" id="slot-chinh_dien" onclick="triggerUpload('chinh_dien')">
                    <input type="file" id="file-chinh_dien" accept="image/*" onchange="handleFile(event,'chinh_dien')">
                    <img class="slot-preview" id="preview-chinh_dien" alt="">
                    <div class="slot-status-badge" id="badge-chinh_dien">
                        <span class="badge-icon" id="badge-icon-chinh_dien"></span>
                        <div class="badge-spin"></div>
                    </div>
                    <button class="slot-remove" onclick="removeImage(event,'chinh_dien')">×</button>
                    <div class="slot-error-tip" id="err-chinh_dien"></div>
                    <div class="slot-inner">
                        <div class="slot-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="3" />
                                <circle cx="12" cy="10" r="3" />
                                <path d="M6 21v-1a6 6 0 0112 0v1" />
                            </svg>
                        </div>
                        <div class="slot-label">Chính diện</div>
                        <div class="slot-sub">Nhìn thẳng vào camera</div>
                    </div>
                </div>

                <!-- Trái -->
                <div class="upload-slot" id="slot-trai" onclick="triggerUpload('trai')">
                    <input type="file" id="file-trai" accept="image/*" onchange="handleFile(event,'trai')">
                    <img class="slot-preview" id="preview-trai" alt="">
                    <div class="slot-status-badge" id="badge-trai">
                        <span class="badge-icon" id="badge-icon-trai"></span>
                        <div class="badge-spin"></div>
                    </div>
                    <button class="slot-remove" onclick="removeImage(event,'trai')">×</button>
                    <div class="slot-error-tip" id="err-trai"></div>
                    <div class="slot-inner">
                        <div class="slot-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                                <polyline points="15 18 9 12 15 6" />
                            </svg>
                        </div>
                        <div class="slot-label">Hướng Trái</div>
                        <div class="slot-sub">Nghiêng mặt sang trái</div>
                    </div>
                </div>

                <!-- Phải -->
                <div class="upload-slot" id="slot-phai" onclick="triggerUpload('phai')">
                    <input type="file" id="file-phai" accept="image/*" onchange="handleFile(event,'phai')">
                    <img class="slot-preview" id="preview-phai" alt="">
                    <div class="slot-status-badge" id="badge-phai">
                        <span class="badge-icon" id="badge-icon-phai"></span>
                        <div class="badge-spin"></div>
                    </div>
                    <button class="slot-remove" onclick="removeImage(event,'phai')">×</button>
                    <div class="slot-error-tip" id="err-phai"></div>
                    <div class="slot-inner">
                        <div class="slot-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </div>
                        <div class="slot-label">Hướng Phải</div>
                        <div class="slot-sub">Nghiêng mặt sang phải</div>
                    </div>
                </div>

                <!-- Trên -->
                <div class="upload-slot" id="slot-tren" onclick="triggerUpload('tren')">
                    <input type="file" id="file-tren" accept="image/*" onchange="handleFile(event,'tren')">
                    <img class="slot-preview" id="preview-tren" alt="">
                    <div class="slot-status-badge" id="badge-tren">
                        <span class="badge-icon" id="badge-icon-tren"></span>
                        <div class="badge-spin"></div>
                    </div>
                    <button class="slot-remove" onclick="removeImage(event,'tren')">×</button>
                    <div class="slot-error-tip" id="err-tren"></div>
                    <div class="slot-inner">
                        <div class="slot-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                                <polyline points="18 15 12 9 6 15" />
                            </svg>
                        </div>
                        <div class="slot-label">Hướng Trên</div>
                        <div class="slot-sub">Ngước mặt lên trên</div>
                    </div>
                </div>

                <!-- Dưới -->
                <div class="upload-slot" id="slot-duoi" onclick="triggerUpload('duoi')">
                    <input type="file" id="file-duoi" accept="image/*" onchange="handleFile(event,'duoi')">
                    <img class="slot-preview" id="preview-duoi" alt="">
                    <div class="slot-status-badge" id="badge-duoi">
                        <span class="badge-icon" id="badge-icon-duoi"></span>
                        <div class="badge-spin"></div>
                    </div>
                    <button class="slot-remove" onclick="removeImage(event,'duoi')">×</button>
                    <div class="slot-error-tip" id="err-duoi"></div>
                    <div class="slot-inner">
                        <div class="slot-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                        <div class="slot-label">Hướng Dưới</div>
                        <div class="slot-sub">Cúi mặt xuống dưới</div>
                    </div>
                </div>

            </div>

            <button class="btn-next" id="btn-upload-next" onclick="proceedFromUpload()" disabled>
                Tiếp theo — Xác nhận &amp; Lưu →
            </button>

            <div class="info-note">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#6c63ff" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span>Tải lên 5 ảnh khuôn mặt theo đúng từng hướng. face-api.js sẽ phân tích ngay trên trình duyệt — không cần gọi server. Chỉ khi cả 5 ảnh phát hiện được khuôn mặt mới có thể tiếp tục.</span>
            </div>

        </div>
    </div>

    {{-- Cùng phiên bản face-api với script.js chính --}}
    <script src="{{ asset('js/face-api.min.js') }}"></script>

    <script>
        // ─── Dữ liệu bước 1 ───────────────────────────────────────────────
        const sv = {
            mssv: sessionStorage.getItem('sv_mssv') || '',
            hoten: sessionStorage.getItem('sv_hoten') || '',
            lop: sessionStorage.getItem('sv_lop') || '',
            ngaysinh: sessionStorage.getItem('sv_ngaysinh') || '',
        };
        if (!sv.mssv) window.location.href = "{{ route('them') }}";

        // ─── State ────────────────────────────────────────────────────────
        const SLOT_KEYS = ['chinh_dien', 'trai', 'phai', 'tren', 'duoi'];
        const slots = {};
        SLOT_KEYS.forEach(k => {
            slots[k] = {
                base64: null,
                descriptor: null,
                status: null,
                error: ''
            };
        });

        let modelsReady = false;

        // ─── Tải model face-api.js ────────────────────────────────────────
        // Dùng cùng thư mục /models như script.js chính
        async function loadModels() {
            const banner = document.getElementById('model-banner');
            const bannerText = document.getElementById('model-banner-text');
            try {
                await Promise.all([
                    faceapi.nets.tinyFaceDetector.loadFromUri('/models'),
                    faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                    faceapi.nets.faceRecognitionNet.loadFromUri('/models'),
                ]);
                modelsReady = true;
                banner.className = 'model-banner ready';
                bannerText.textContent = '✅ Mô hình AI sẵn sàng — có thể tải ảnh lên';
                setTimeout(() => {
                    banner.style.display = 'none';
                }, 2500);
            } catch (e) {
                banner.className = 'model-banner error';
                bannerText.textContent = '❌ Không thể tải mô hình. Kiểm tra thư mục /public/models.';
                console.error('face-api load error:', e);
            }
        }

        // ─── Detect khuôn mặt trong 1 HTMLImageElement ───────────────────
        // Thử lần lượt nhiều cấu hình khác nhau để bắt được mọi góc đầu
        // (chính diện, ngước lên, cúi xuống thường khó hơn trái/phải)
        async function detectFace(imgEl) {
            // Các cấu hình thử lần lượt: inputSize lớn + scoreThreshold thấp dần
            const configs = [{
                    inputSize: 512,
                    scoreThreshold: 0.3
                },
                {
                    inputSize: 416,
                    scoreThreshold: 0.25
                },
                {
                    inputSize: 320,
                    scoreThreshold: 0.2
                },
                {
                    inputSize: 608,
                    scoreThreshold: 0.2
                },
            ];

            for (const cfg of configs) {
                const result = await faceapi
                    .detectSingleFace(imgEl, new faceapi.TinyFaceDetectorOptions(cfg))
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (result) return result.descriptor;
            }

            // Fallback: resize ảnh về canvas 640×640 rồi thử lại
            // (ảnh quá to hoặc tỉ lệ lạ đôi khi gây miss)
            try {
                const canvas = document.createElement('canvas');
                canvas.width = canvas.height = 640;
                const ctx = canvas.getContext('2d');

                // Vẽ ảnh vừa khung, căn giữa, nền đen
                const scale = Math.min(640 / imgEl.naturalWidth, 640 / imgEl.naturalHeight);
                const w = imgEl.naturalWidth * scale;
                const h = imgEl.naturalHeight * scale;
                const ox = (640 - w) / 2;
                const oy = (640 - h) / 2;
                ctx.fillStyle = '#000';
                ctx.fillRect(0, 0, 640, 640);
                ctx.drawImage(imgEl, ox, oy, w, h);

                for (const cfg of [{
                            inputSize: 512,
                            scoreThreshold: 0.2
                        },
                        {
                            inputSize: 416,
                            scoreThreshold: 0.15
                        },
                    ]) {
                    const result = await faceapi
                        .detectSingleFace(canvas, new faceapi.TinyFaceDetectorOptions(cfg))
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (result) return result.descriptor;
                }
            } catch (_) {
                /* bỏ qua nếu canvas lỗi */ }

            return null;
        }

        // ─── Trigger input file ───────────────────────────────────────────
        function triggerUpload(key) {
            if (!modelsReady) {
                alert('Mô hình AI đang tải, vui lòng chờ vài giây...');
                return;
            }
            if (slots[key].status === 'checking') return;
            document.getElementById('file-' + key).click();
        }

        // ─── Xử lý file được chọn ────────────────────────────────────────
        function handleFile(event, key) {
            const file = event.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Vui lòng chọn file ảnh hợp lệ (.jpg, .png, .webp...)');
                return;
            }
            if (file.size > 10 * 1024 * 1024) {
                alert('Ảnh quá lớn. Vui lòng chọn ảnh dưới 10MB.');
                return;
            }

            const reader = new FileReader();
            reader.onload = async (e) => {
                const base64 = e.target.result;

                // Hiển thị preview ngay lập tức
                document.getElementById('preview-' + key).src = base64;
                document.getElementById('slot-' + key).classList.add('has-image');

                // Chuyển sang trạng thái đang kiểm tra
                slots[key].base64 = base64;
                slots[key].descriptor = null;
                setSlotStatus(key, 'checking', '');
                updateUI();

                // Tạo Image element để feed vào face-api
                const img = new Image();
                img.onload = async () => {
                    try {
                        const descriptor = await detectFace(img);
                        if (descriptor) {
                            slots[key].descriptor = descriptor;
                            setSlotStatus(key, 'ok', '');
                        } else {
                            setSlotStatus(key, 'fail', 'Không phát hiện được mặt. Thử: đủ sáng hơn, mặt chiếm lớn hơn trong ảnh, không che mắt/mũi.');
                        }
                    } catch (err) {
                        console.error('face detect error:', err);
                        setSlotStatus(key, 'fail', 'Lỗi xử lý ảnh. Thử chọn ảnh khác.');
                    }
                    updateUI();
                };
                img.src = base64;
            };
            reader.readAsDataURL(file);
        }

        // ─── Cập nhật UI của 1 slot ───────────────────────────────────────
        function setSlotStatus(key, status, errorMsg) {
            slots[key].status = status;
            slots[key].error = errorMsg;

            const slotEl = document.getElementById('slot-' + key);
            const badgeIcon = document.getElementById('badge-icon-' + key);
            const errEl = document.getElementById('err-' + key);

            slotEl.classList.remove('state-checking', 'state-ok', 'state-fail');

            switch (status) {
                case 'checking':
                    slotEl.classList.add('state-checking');
                    badgeIcon.textContent = '';
                    errEl.textContent = '';
                    break;
                case 'ok':
                    slotEl.classList.add('state-ok');
                    badgeIcon.textContent = '✓';
                    errEl.textContent = '';
                    break;
                case 'fail':
                    slotEl.classList.add('state-fail');
                    badgeIcon.textContent = '✕';
                    errEl.textContent = errorMsg;
                    break;
            }
        }

        // ─── Xoá ảnh ─────────────────────────────────────────────────────
        function removeImage(event, key) {
            event.stopPropagation();
            slots[key] = {
                base64: null,
                descriptor: null,
                status: null,
                error: ''
            };

            const slotEl = document.getElementById('slot-' + key);
            slotEl.classList.remove('has-image', 'state-checking', 'state-ok', 'state-fail');
            document.getElementById('preview-' + key).src = '';
            document.getElementById('badge-icon-' + key).textContent = '';
            document.getElementById('err-' + key).textContent = '';
            document.getElementById('file-' + key).value = '';

            updateUI();
        }

        // ─── Cập nhật toàn bộ UI ─────────────────────────────────────────
        function updateUI() {
            const okCount = SLOT_KEYS.filter(k => slots[k].status === 'ok').length;
            const failCount = SLOT_KEYS.filter(k => slots[k].status === 'fail').length;
            const checking = SLOT_KEYS.some(k => slots[k].status === 'checking');
            const uploaded = SLOT_KEYS.filter(k => slots[k].base64 !== null).length;

            // Progress bar theo ảnh OK
            document.getElementById('upload-bar').style.width = (okCount / 5 * 100) + '%';
            document.getElementById('upload-count-num').textContent = okCount;

            // Summary
            const sumEl = document.getElementById('val-summary');
            const sumTxt = document.getElementById('val-summary-text');
            sumEl.className = 'validation-summary';

            if (uploaded === 0) {
                sumEl.classList.add('hidden');
            } else if (checking) {
                sumEl.classList.add('checking');
                sumTxt.textContent = '⏳ Đang phân tích khuôn mặt, vui lòng chờ...';
            } else if (okCount === 5) {
                sumEl.classList.add('all-ok');
                sumTxt.textContent = '✅ Cả 5 ảnh đều phát hiện khuôn mặt hợp lệ! Có thể tiếp tục.';
            } else if (failCount > 0) {
                sumEl.classList.add('partial');
                sumTxt.textContent = `⚠ ${failCount} ảnh không phát hiện được khuôn mặt — vui lòng chụp lại ảnh bị lỗi.`;
            } else {
                sumEl.classList.add('progress');
                sumTxt.textContent = `Đã xác nhận ${okCount}/5 ảnh. Tiếp tục tải lên các hướng còn lại.`;
            }

            // Nút tiếp theo: đủ 5 ok + không còn checking
            document.getElementById('btn-upload-next').disabled = !(okCount === 5 && !checking);
        }

        // ─── Chuyển sang bước xác nhận ───────────────────────────────────
        function proceedFromUpload() {
            if (SLOT_KEYS.filter(k => slots[k].status === 'ok').length < 5) return;

            const frames = {};
            const descriptors = {};
            SLOT_KEYS.forEach(k => {
                frames[k] = slots[k].base64;
                descriptors[k] = Array.from(slots[k].descriptor); // Float32Array → plain Array
            });

            sessionStorage.setItem('sv_mode', 'upload');
            sessionStorage.setItem('sv_frames', JSON.stringify(frames));
            // descriptor sẵn cho bước khuonmat nếu cần dùng
            sessionStorage.setItem('sv_descriptors', JSON.stringify(descriptors));

            window.location.href = "{{ route('khuonmat') }}";
        }

        // ─── Khởi tạo ────────────────────────────────────────────────────
        loadModels();
    </script>
</body>

</html>