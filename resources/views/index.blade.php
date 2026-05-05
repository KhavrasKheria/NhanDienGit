<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nhận Diện Khuôn Mặt</title>
    <script defer src="{{ asset('js/face-api.min.js') }}"></script>
    <script defer src="{{ asset('js/script.js') }}"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=JetBrains+Mono:wght@400;500&family=DM+Sans:wght@400;500&display=swap');

        :root {
            --bg: #050508;
            --surface: #0d0d14;
            --border: #18182a;
            --accent: #00d4aa;
            --purple: #6c63ff;
            --danger: #ff5e6c;
            --warn: #ffb547;
            --text: #e2e2ef;
            --muted: #44445a;
            --mono: 'JetBrains Mono', monospace;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            width: 100vw;
            height: 100vh;
            overflow: hidden;
            display: grid;
            grid-template-rows: 54px 1fr;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 65% 55% at 28% 50%, rgba(0, 212, 170, 0.04) 0%, transparent 65%),
                radial-gradient(ellipse 55% 65% at 78% 30%, rgba(108, 99, 255, 0.04) 0%, transparent 65%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Topbar ── */
        .topbar {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
            background: rgba(13, 13, 20, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 15px;
        }

        .brand-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 8px var(--accent);
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: 1;
                transform: scale(1)
            }

            50% {
                opacity: .45;
                transform: scale(.7)
            }
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #face-status {
            font-family: var(--mono);
            font-size: 11px;
            padding: 5px 14px;
            border-radius: 100px;
            background: rgba(0, 212, 170, 0.07);
            border: 1px solid rgba(0, 212, 170, 0.2);
            color: var(--accent);
            transition: all .3s;
            white-space: nowrap;
        }

        #face-status[data-state="error"] {
            background: rgba(255, 94, 108, .1);
            border-color: rgba(255, 94, 108, .3);
            color: var(--danger);
        }

        #face-status[data-state="unknown"] {
            background: rgba(255, 181, 71, .1);
            border-color: rgba(255, 181, 71, .3);
            color: var(--warn);
        }

        #face-status[data-state="found"] {
            background: rgba(108, 99, 255, .1);
            border-color: rgba(108, 99, 255, .3);
            color: var(--purple);
        }

        #face-status[data-state="loading"],
        #face-status[data-state="scanning"] {
            background: rgba(255, 255, 255, .04);
            border-color: rgba(255, 255, 255, .08);
            color: var(--muted);
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 8px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 12px;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
        }

        .btn-nav.teal {
            background: rgba(0, 212, 170, .08);
            border: 1px solid rgba(0, 212, 170, .22);
            color: var(--accent);
        }

        .btn-nav.purple {
            background: rgba(108, 99, 255, .1);
            border: 1px solid rgba(108, 99, 255, .25);
            color: var(--purple);
        }

        .btn-nav.teal:hover {
            background: rgba(0, 212, 170, .15);
            transform: translateY(-1px);
        }

        .btn-nav.purple:hover {
            background: rgba(108, 99, 255, .2);
            transform: translateY(-1px);
        }

        /* ── Main ── */
        .main {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .video-wrapper {
            position: relative;
        }

        #video {
            display: block;
            border-radius: 4px;
            transform: scaleX(-1);
        }

        #overlay-canvas {
            position: absolute;
            top: 0;
            left: 0;
            pointer-events: none;
            transform: scaleX(-1);
        }

        /* Scan line */
        .scan-line {
            position: absolute;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            box-shadow: 0 0 10px var(--accent);
            animation: scan 3s linear infinite;
            pointer-events: none;
            z-index: 5;
        }

        @keyframes scan {
            0% {
                top: 0%;
                opacity: 1;
            }

            48% {
                opacity: 1;
            }

            50% {
                top: 100%;
                opacity: 0;
            }

            51% {
                top: 0%;
                opacity: 0;
            }

            53% {
                opacity: 1;
            }

            100% {
                top: 100%;
                opacity: 1;
            }
        }

        /* Frame corners */
        .v-frame {
            position: absolute;
            inset: -4px;
            pointer-events: none;
        }

        .v-frame::before,
        .v-frame::after,
        .v-frame .cb,
        .v-frame .cl {
            content: '';
            position: absolute;
            width: 22px;
            height: 22px;
            border-color: var(--accent);
            border-style: solid;
            box-shadow: 0 0 6px rgba(0, 212, 170, .4);
        }

        .v-frame::before {
            top: 0;
            left: 0;
            border-width: 2px 0 0 2px;
        }

        .v-frame::after {
            top: 0;
            right: 0;
            border-width: 2px 2px 0 0;
        }

        .v-frame .cb {
            bottom: 0;
            right: 0;
            border-width: 0 2px 2px 0;
        }

        .v-frame .cl {
            bottom: 0;
            left: 0;
            border-width: 0 0 2px 2px;
        }

        /* ── Direction Indicator ── */
        #direction-indicator {
            position: absolute;
            bottom: 56px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(13, 13, 20, .9);
            border: 1px solid var(--border);
            border-radius: 100px;
            padding: 7px 20px;
            backdrop-filter: blur(10px);
            z-index: 10;
            transition: opacity .25s, border-color .25s;
        }

        #direction-indicator[data-huong="chinh_dien"] {
            border-color: rgba(0, 212, 170, .35);
        }

        #direction-indicator[data-huong="trai"],
        #direction-indicator[data-huong="phai"] {
            border-color: rgba(108, 99, 255, .35);
        }

        #direction-indicator[data-huong="tren"],
        #direction-indicator[data-huong="duoi"] {
            border-color: rgba(255, 181, 71, .35);
        }

        .dir-icon {
            font-size: 18px;
            line-height: 1;
        }

        .dir-text {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--text);
            letter-spacing: .5px;
        }

        /* ── Rescan button ── */
        #rescan-btn {
            position: absolute;
            bottom: 56px;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 100px;
            background: rgba(108, 99, 255, .15);
            border: 1px solid rgba(108, 99, 255, .4);
            color: var(--purple);
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            backdrop-filter: blur(10px);
            z-index: 10;
            opacity: 0;
            pointer-events: none;
            transition: opacity .3s, transform .35s cubic-bezier(.34, 1.56, .64, 1),
                background .2s, box-shadow .2s;
        }

        #rescan-btn:hover {
            background: rgba(108, 99, 255, .25);
            box-shadow: 0 8px 24px rgba(108, 99, 255, .3);
        }

        #rescan-btn svg {
            flex-shrink: 0;
        }

        /* HUD */
        .hud {
            position: absolute;
            bottom: 18px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 10;
        }

        .hud-chip {
            background: rgba(13, 13, 20, .85);
            border: 1px solid var(--border);
            border-radius: 7px;
            padding: 5px 11px;
            font-family: var(--mono);
            font-size: 10px;
            color: var(--muted);
            backdrop-filter: blur(8px);
            letter-spacing: .5px;
        }

        .hud-chip span {
            color: var(--accent);
        }

        /* ── Result panel ── */
        .result-panel {
            position: absolute;
            right: 28px;
            top: 50%;
            transform: translateY(-50%) translateX(24px);
            width: 275px;
            background: rgba(13, 13, 20, 0.96);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 22px 20px;
            backdrop-filter: blur(22px);
            text-align: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity .35s ease, transform .4s cubic-bezier(.34, 1.56, .64, 1);
        }

        .result-panel.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(-50%) translateX(0);
        }

        .result-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            border-radius: 18px 18px 0 0;
        }

        .result-panel.state-found::before {
            background: linear-gradient(90deg, var(--accent), var(--purple));
        }

        .result-panel.state-unknown::before {
            background: linear-gradient(90deg, var(--danger), #ff9966);
        }

        .result-panel.state-noface::before {
            background: var(--border);
        }

        /* Badge */
        .r-badge-wrap {
            margin-bottom: 14px;
        }

        .r-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 100px;
            font-family: var(--mono);
            font-size: 10px;
            letter-spacing: .8px;
            font-weight: 500;
        }

        .badge-found {
            background: rgba(0, 212, 170, .12);
            border: 1px solid rgba(0, 212, 170, .3);
            color: var(--accent);
        }

        .badge-unknown {
            background: rgba(255, 94, 108, .12);
            border: 1px solid rgba(255, 94, 108, .3);
            color: var(--danger);
        }

        .badge-noface {
            background: rgba(68, 68, 90, .15);
            border: 1px solid rgba(68, 68, 90, .3);
            color: var(--muted);
        }

        /* Avatar */
        .r-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 12px;
            display: block;
        }

        .r-avatar-svg {
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .03);
            border: 2px solid var(--border);
        }

        .r-avatar-svg svg {
            width: 46px;
            height: 46px;
        }

        .state-found .r-avatar {
            border: 2px solid var(--accent);
            box-shadow: 0 0 16px rgba(0, 212, 170, .25);
        }

        .state-found .r-avatar-svg {
            border-color: var(--accent);
        }

        .state-unknown .r-avatar-svg {
            border-color: var(--danger);
        }

        .state-noface .r-avatar-svg {
            border-color: var(--muted);
        }

        /* Text */
        .r-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 3px;
        }

        .r-name-unknown {
            color: var(--danger);
        }

        .r-name-noface {
            color: var(--muted);
        }

        .r-mssv {
            font-family: var(--mono);
            font-size: 11px;
            color: var(--accent);
            letter-spacing: 1px;
            margin-bottom: 11px;
        }

        .r-details {
            display: flex;
            flex-direction: column;
            gap: 4px;
            margin-bottom: 11px;
        }

        .r-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 12px;
            color: var(--muted);
        }

        .r-icon {
            font-size: 13px;
        }

        .r-desc {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.6;
            margin-top: 8px;
        }

        /* Direction match */
        .r-direction-match {
            background: rgba(255, 255, 255, .025);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 9px 12px;
            margin-bottom: 11px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .r-dir-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }

        .r-dir-label {
            color: var(--muted);
        }

        .r-dir-val {
            font-family: var(--mono);
            font-size: 10px;
            font-weight: 500;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .r-dir-val.matched {
            background: rgba(0, 212, 170, .12);
            color: var(--accent);
        }

        .r-dir-val.current {
            background: rgba(108, 99, 255, .12);
            color: var(--purple);
        }

        /* Confidence */
        .r-conf-wrap {}

        .r-conf-top {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .r-conf-lbl {
            color: var(--muted);
        }

        .r-conf-pct {
            font-family: var(--mono);
            color: var(--accent);
            font-weight: 500;
        }

        .r-conf-track {
            height: 5px;
            background: var(--border);
            border-radius: 3px;
            overflow: hidden;
        }

        .r-conf-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--purple), var(--accent));
            border-radius: 3px;
            transition: width .6s ease;
        }
        /* Recognition time */
.r-time-wrap {
    margin-top: 10px;
    background: rgba(255, 255, 255, .025);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 9px 12px;
}

.r-time-row {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
}

.r-time-lbl {
    color: var(--muted);
    flex: 1;
    text-align: left;
}

.r-time-val {
    font-family: var(--mono);
    font-size: 10px;
    color: var(--purple);
    font-weight: 500;
    white-space: nowrap;
}
    </style>
</head>

<body>

    <header class="topbar">
        <div class="brand">
            <div class="brand-dot"></div>
            FaceID System Euclidean
        </div>
        <div class="topbar-right">
            <div id="face-status" data-state="loading">⏳ Đang khởi động...</div>
            <a href="{{ route('danhsach') }}" class="btn-nav teal">☰ Danh sách</a>
            <a href="{{ route('them') }}" class="btn-nav purple">+ Thêm sinh viên</a>
        </div>
    </header>

    <main class="main">
        <div class="video-wrapper">
            <div class="scan-line"></div>
            <div class="v-frame">
                <div class="cb"></div>
                <div class="cl"></div>
            </div>

            <video id="video" width="720" height="560" autoplay muted playsinline></video>
            <canvas id="overlay-canvas" width="720" height="560"></canvas>

            {{-- Indicator hướng đầu --}}
            <div id="direction-indicator" style="opacity:0;">
                <span class="dir-icon">😐</span>
                <span class="dir-text">Chính diện</span>
            </div>

            {{-- Nút quét lại (hiện sau khi nhận diện xong) --}}
            <button id="rescan-btn" onclick="rescan()">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="1 4 1 10 7 10" />
                    <path d="M3.51 15a9 9 0 1 0 .49-4.5" />
                </svg>
                Quét lại
            </button>
        </div>

        {{-- Panel kết quả --}}
        <div id="result-panel" class="result-panel"></div>

        <div class="hud">
            <div class="hud-chip">SO SÁNH <span>Tất cả hướng</span></div>
            <div class="hud-chip">MIN CONF <span>50%</span></div>
            <div class="hud-chip">ENGINE <span>face-api.js</span></div>
        </div>
    </main>

</body>

</html>