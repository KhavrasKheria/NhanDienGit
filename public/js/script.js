// ══════════════════════════════════════════════════════════════════
//  public/js/script.js
//  - So sánh tất cả hướng trong CSDL
//  - Phát hiện hướng đầu realtime
//  - Dừng hẳn khi nhận diện thành công (MIN_CONF >= 50%)
//  - Có nút "Quét lại" để tiếp tục
// ══════════════════════════════════════════════════════════════════

const video = document.getElementById("video");
const STATUS_EL = document.getElementById("face-status");
const RESULT_EL = document.getElementById("result-panel");
const DIR_EL = document.getElementById("direction-indicator");
const RESCAN_EL = document.getElementById("rescan-btn");

// ── Cấu hình ──────────────────────────────────────────────────────
const THRESHOLD = 0.8; // FaceMatcher cutoff (tối đa khoảng cách descriptor)
const MIN_CONF = 40; // % tối thiểu để chấp nhận kết quả
const INTERVAL_MS = 150; // ms m60ỗi vòng detect

// ── State ─────────────────────────────────────────────────────────
let allDescriptors = []; // dữ liệu từ API
let detectionLoop = null;
let isScanning = false;
let lastState = "";
let recognitionStartTime = null;

// Nhãn hướng
const HUONG_LABEL = {
    chinh_dien: "Chính diện",
    trai: "Nhìn trái",
    phai: "Nhìn phải",
    tren: "Ngước lên",
    duoi: "Cúi xuống",
};
const HUONG_ICON = {
    chinh_dien: "😐",
    trai: "👈",
    phai: "👉",
    tren: "☝️",
    duoi: "👇",
};

// ══════════════════════════════════════════════════════════════════
//  1. Khởi động
// ══════════════════════════════════════════════════════════════════
async function init() {
    setStatus("loading", "Đang tải mô hình AI...");
    try {
        await Promise.all([
            faceapi.nets.tinyFaceDetector.loadFromUri("/models"),
            faceapi.nets.faceLandmark68Net.loadFromUri("/models"),
            faceapi.nets.faceRecognitionNet.loadFromUri("/models"),
        ]);
    } catch (e) {
        setStatus("error", "Không thể tải mô hình AI");
        console.error(e);
        return;
    }

    setStatus("loading", "Đang tải dữ liệu khuôn mặt...");
    await loadDescriptors();
    startCamera();
}

// ══════════════════════════════════════════════════════════════════
//  2. Tải tất cả hướng từ API
// ══════════════════════════════════════════════════════════════════
async function loadDescriptors() {
    try {
        const res = await fetch("/api/khuonmat/all-directions");
        const data = await res.json();

        if (!data || data.length === 0) {
            setStatus("warning", "Chưa có dữ liệu khuôn mặt");
            return;
        }

        allDescriptors = data.map((sv) => ({
            mssv: sv.mssv,
            hoten: sv.hoten,
            lop: sv.lop,
            ngaysinh: sv.ngaysinh,
            anhdaidien: sv.anhdaidien,
            directions: (sv.directions ?? []).map((d) => ({
                huong: d.huong,
                descriptor: new Float32Array(
                    typeof d.vector_dt === "string"
                        ? JSON.parse(d.vector_dt)
                        : d.vector_dt,
                ),
            })),
        }));

        setStatus("ready", `Sẵn sàng — ${data.length} sinh viên`);
    } catch (e) {
        setStatus("error", "Không thể tải dữ liệu");
        console.error(e);
    }
}

// ══════════════════════════════════════════════════════════════════
//  3. Mở camera
// ══════════════════════════════════════════════════════════════════
function startCamera() {
    navigator.mediaDevices
        .getUserMedia({ video: { width: 720, height: 560 } })
        .then((s) => {
            video.srcObject = s;
            video.play();
        })
        .catch(() => setStatus("error", "Không thể mở camera"));
}

// ══════════════════════════════════════════════════════════════════
//  4. Bắt đầu vòng lặp nhận diện
// ══════════════════════════════════════════════════════════════════
video.addEventListener("play", () => {
    const canvas = document.getElementById("overlay-canvas");
    const displaySize = {
        width: video.videoWidth || 720,
        height: video.videoHeight || 560,
    };
    faceapi.matchDimensions(canvas, displaySize);

    startScanning(canvas, displaySize);
});

function startScanning(canvas, displaySize) {
    if (isScanning) return;
    isScanning = true;

    const ctx = canvas.getContext("2d");

    detectionLoop = setInterval(async () => {
        if (!isScanning) return;
        if (!recognitionStartTime) recognitionStartTime = Date.now();

        const detections = await faceapi
            .detectAllFaces(
                video,
                new faceapi.TinyFaceDetectorOptions({ inputSize: 320 }),
            )
            .withFaceLandmarks()
            .withFaceDescriptors();

        const resized = faceapi.resizeResults(detections, displaySize);
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // ── TRẠNG THÁI 3: Không phát hiện khuôn mặt ─────────────
        if (resized.length === 0) {
            if (lastState !== "noface") {
                lastState = "noface";
                setStatus("scanning", "Đang quét...");
                renderNoFace();
                showDirection(null);
            }
            return;
        }

        const det = resized[0];
        const { x, y, width, height } = det.detection.box;

        // Vẽ scan-box
        drawScanBox(ctx, x, y, width, height, "#00d4aa");

        // Phát hiện hướng đầu
        const headDir = detectHeadDirection(det.landmarks);
        showDirection(headDir);

        if (allDescriptors.length === 0) return;

        // So sánh tất cả hướng
        const best = findBestMatch(det.descriptor);
        if (!best) return;

        const conf =
            best.distance <= THRESHOLD
                ? Math.round((1 - best.distance / THRESHOLD) * 100)
                : 0;

        // ── TRẠNG THÁI 2: Không có trong CSDL ────────────────────
        if (conf < MIN_CONF) {
            if (lastState !== "unknown") {
                lastState = "unknown";
                setStatus("unknown", "Không nhận ra");
                renderUnknown();
            }
            return;
        }

        // ── TRẠNG THÁI 1: Nhận diện thành công ───────────────────
        // Dừng hẳn vòng lặp
        stopScanning();

        // Vẽ khung thành công lên canvas rồi giữ nguyên
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        drawSuccessBox(ctx, x, y, width, height);

        setStatus("found", `Nhận diện thành công (${conf}%)`);
        const elapsedMs = Date.now() - recognitionStartTime;
        renderFound(best.sv, conf, best.huong, headDir, elapsedMs);
        showRescanBtn(true);
    }, INTERVAL_MS);
}

// ══════════════════════════════════════════════════════════════════
//  5. Dừng / tiếp tục quét
// ══════════════════════════════════════════════════════════════════
function stopScanning() {
    isScanning = false;
    if (detectionLoop) {
        clearInterval(detectionLoop);
        detectionLoop = null;
    }
}

// Nút Quét lại
function rescan() {
    // Reset state
    lastState = "";
    recognitionStartTime = null;
    showRescanBtn(false);
    showDirection(null);

    // Xóa canvas
    const canvas = document.getElementById("overlay-canvas");
    canvas.getContext("2d").clearRect(0, 0, canvas.width, canvas.height);

    // Reload descriptors (để pick up sinh viên mới) rồi quét lại
    setStatus("loading", "Đang tải lại dữ liệu...");
    loadDescriptors().then(() => {
        const displaySize = {
            width: video.videoWidth || 720,
            height: video.videoHeight || 560,
        };
        faceapi.matchDimensions(canvas, displaySize);
        renderNoFace();
        startScanning(canvas, displaySize);
    });
}

function showRescanBtn(show) {
    if (!RESCAN_EL) return;
    RESCAN_EL.style.opacity = show ? "1" : "0";
    RESCAN_EL.style.pointerEvents = show ? "auto" : "none";
    RESCAN_EL.style.transform = show
        ? "translateX(-50%) translateY(0)"
        : "translateX(-50%) translateY(10px)";
}

// ══════════════════════════════════════════════════════════════════
//  6. So sánh descriptor với tất cả hướng
// ══════════════════════════════════════════════════════════════════
function findBestMatch(queryDescriptor) {
    let best = null;
    for (const sv of allDescriptors) {
        for (const dir of sv.directions) {
            const dist = euclidean(queryDescriptor, dir.descriptor);
            if (!best || dist < best.distance) {
                best = { sv, huong: dir.huong, distance: dist };
            }
        }
    }
    return best;
}

function euclidean(a, b) {
    let s = 0;
    for (let i = 0; i < a.length; i++) s += (a[i] - b[i]) ** 2;
    return Math.sqrt(s);
}

// ══════════════════════════════════════════════════════════════════
//  7. Phát hiện hướng đầu từ 68 landmarks
// ══════════════════════════════════════════════════════════════════
function detectHeadDirection(landmarks) {
    const pts = landmarks.positions;
    const nose = pts[30];
    const chin = pts[8];
    const leftEye = pts[36];
    const rightEye = pts[45];

    const eyeMidX = (leftEye.x + rightEye.x) / 2;
    const eyeMidY = (leftEye.y + rightEye.y) / 2;
    const faceW = Math.abs(rightEye.x - leftEye.x);
    const eyeToChinD = Math.abs(chin.y - eyeMidY);

    const dx = (nose.x - eyeMidX) / faceW;
    const dy = (nose.y - eyeMidY) / eyeToChinD;

    if (dy < 0.38) return "tren";
    if (dy > 0.68) return "duoi";
    if (dx < -0.18) return "phai"; // mirror
    if (dx > 0.18) return "trai";
    return "chinh_dien";
}

// ══════════════════════════════════════════════════════════════════
//  8. Render 3 trạng thái
// ══════════════════════════════════════════════════════════════════

function renderFound(sv, conf, matchedHuong, currentHuong, elapsedMs) {
    const ngaysinh = sv.ngaysinh
        ? new Date(sv.ngaysinh).toLocaleDateString("vi-VN")
        : "—";
    const hasAvatar = sv.anhdaidien && sv.anhdaidien.trim() !== "";
    const matchLabel = HUONG_LABEL[matchedHuong] ?? matchedHuong;
    const curLabel = HUONG_LABEL[currentHuong] ?? currentHuong;
    const curIcon = HUONG_ICON[currentHuong] ?? "❓";

    const avatarHtml = hasAvatar
        ? `<img src="/storage/${esc(sv.anhdaidien)}" alt="avatar" class="r-avatar"
               onerror="this.outerHTML='<div class=&quot;r-avatar r-avatar-svg&quot;>${svgPerson("#00d4aa")}</div>'">`
        : `<div class="r-avatar r-avatar-svg">${svgPerson("#00d4aa")}</div>`;

    RESULT_EL.className = "result-panel show state-found";
    RESULT_EL.innerHTML = `
        <div class="r-badge-wrap">
            <span class="r-badge badge-found">✓ Đã nhận diện</span>
        </div>
        ${avatarHtml}
        <div class="r-name">${esc(sv.hoten)}</div>
        <div class="r-mssv">${esc(sv.mssv)}</div>
        <div class="r-details">
            <div class="r-row"><span class="r-icon">🏫</span><span>${esc(sv.lop)}</span></div>
            <div class="r-row"><span class="r-icon">🎂</span><span>${ngaysinh}</span></div>
        </div>
        <div class="r-direction-match">
            <div class="r-dir-row">
                <span class="r-dir-label">Góc khớp CSDL</span>
                <span class="r-dir-val matched">${matchLabel}</span>
            </div>
            <div class="r-dir-row">
                <span class="r-dir-label">Hướng khi quét</span>
                <span class="r-dir-val current">${curIcon} ${curLabel}</span>
            </div>
        </div>
        <div class="r-conf-wrap">
            <div class="r-conf-top">
                <span class="r-conf-lbl">Độ chính xác</span>
                <span class="r-conf-pct">${conf}%</span>
            </div>
            <div class="r-conf-track">
                <div class="r-conf-fill" style="width:${conf}%"></div>
            </div>
               <div class="r-time-wrap">
            <div class="r-time-row">
                <span class="r-time-lbl">⏱ Thời gian nhận diện</span>
                <span class="r-time-val">${elapsedMs} ms</span>
            </div>
            
        </div>`;
}

function renderUnknown() {
    RESULT_EL.className = "result-panel show state-unknown";
    RESULT_EL.innerHTML = `
        <div class="r-badge-wrap">
            <span class="r-badge badge-unknown">✕ Không nhận ra</span>
        </div>
        <div class="r-avatar r-avatar-svg">${svgPerson("#ff5e6c")}</div>
        <div class="r-name r-name-unknown">Khuôn mặt lạ</div>
        <div class="r-desc">Khuôn mặt này không có<br>trong cơ sở dữ liệu</div>`;
}

function renderNoFace() {
    RESULT_EL.className = "result-panel show state-noface";
    RESULT_EL.innerHTML = `
        <div class="r-badge-wrap">
            <span class="r-badge badge-noface">— Chờ khuôn mặt</span>
        </div>
        <div class="r-avatar r-avatar-svg">${svgPerson("#44445a")}</div>
        <div class="r-name r-name-noface">Không phát hiện</div>
        <div class="r-desc">Hướng khuôn mặt vào<br>camera để nhận diện</div>`;
}

// ══════════════════════════════════════════════════════════════════
//  9. Direction indicator
// ══════════════════════════════════════════════════════════════════
function showDirection(huong) {
    if (!DIR_EL) return;
    if (!huong) {
        DIR_EL.style.opacity = "0";
        return;
    }
    DIR_EL.style.opacity = "1";
    DIR_EL.querySelector(".dir-icon").textContent = HUONG_ICON[huong] ?? "❓";
    DIR_EL.querySelector(".dir-text").textContent = HUONG_LABEL[huong] ?? huong;
    DIR_EL.dataset.huong = huong;
}

// ══════════════════════════════════════════════════════════════════
//  10. Canvas drawing
// ══════════════════════════════════════════════════════════════════
function drawScanBox(ctx, x, y, w, h, color) {
    const len = 22;
    ctx.strokeStyle = color;
    ctx.lineWidth = 2.5;
    ctx.shadowColor = color;
    ctx.shadowBlur = 12;
    [
        [x, y, 1, 1],
        [x + w, y, -1, 1],
        [x, y + h, 1, -1],
        [x + w, y + h, -1, -1],
    ].forEach(([cx, cy, dx, dy]) => {
        ctx.beginPath();
        ctx.moveTo(cx + dx * len, cy);
        ctx.lineTo(cx, cy);
        ctx.lineTo(cx, cy + dy * len);
        ctx.stroke();
    });
    ctx.shadowBlur = 0;
}

function drawSuccessBox(ctx, x, y, w, h) {
    // Fill mờ
    ctx.fillStyle = "rgba(0,212,170,0.07)";
    ctx.fillRect(x, y, w, h);
    // Viền nét đứt
    ctx.strokeStyle = "#00d4aa";
    ctx.lineWidth = 1.5;
    ctx.shadowColor = "#00d4aa";
    ctx.shadowBlur = 16;
    ctx.setLineDash([8, 5]);
    ctx.strokeRect(x, y, w, h);
    ctx.setLineDash([]);
    ctx.shadowBlur = 0;
    // Góc bo sáng
    drawScanBox(ctx, x, y, w, h, "#00ffcc");
}

// ══════════════════════════════════════════════════════════════════
//  11. Helpers
// ══════════════════════════════════════════════════════════════════
function svgPerson(color = "#44445a") {
    return `<svg viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
        <circle cx="32" cy="22" r="13" fill="${color}" opacity="0.85"/>
        <path d="M6 58c0-14.359 11.641-26 26-26s26 11.641 26 26" fill="${color}" opacity="0.55"/>
    </svg>`;
}

function setStatus(state, msg) {
    if (!STATUS_EL) return;
    const icons = {
        loading: "⏳",
        ready: "✅",
        scanning: "👁",
        found: "🔍",
        unknown: "❓",
        error: "❌",
        warning: "⚠️",
    };
    STATUS_EL.textContent = (icons[state] ?? "") + " " + msg;
    STATUS_EL.dataset.state = state;
}

function esc(s) {
    return String(s ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;");
}

document.addEventListener("DOMContentLoaded", init);
