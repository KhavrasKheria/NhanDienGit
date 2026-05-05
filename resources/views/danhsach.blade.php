<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Sinh Viên</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=JetBrains+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap');

        :root {
            --bg:      #050508;
            --surface: #0d0d14;
            --surface2:#12121c;
            --border:  #18182a;
            --accent:  #00d4aa;
            --purple:  #6c63ff;
            --danger:  #ff5e6c;
            --warn:    #ffb547;
            --text:    #e2e2ef;
            --muted:   #44445a;
            --mono:    'JetBrains Mono', monospace;
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        body::before {
            content:''; position:fixed; inset:0;
            background:
                radial-gradient(ellipse 60% 50% at 10% 20%, rgba(0,212,170,0.04) 0%, transparent 60%),
                radial-gradient(ellipse 50% 60% at 90% 80%, rgba(108,99,255,0.04) 0%, transparent 60%);
            pointer-events:none; z-index:0;
        }

        /* ── Topbar ── */
        .topbar {
            position: sticky; top:0; z-index:50;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 32px; height: 56px;
            background: rgba(5,5,8,0.95); backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }

        .topbar-left { display:flex; align-items:center; gap:16px; }

        .btn-back {
            display: inline-flex; align-items: center; gap:6px;
            padding: 6px 12px; border-radius: 8px;
            background: rgba(255,255,255,.04); border: 1px solid var(--border);
            color: var(--muted); font-family:'Syne',sans-serif; font-weight:700;
            font-size:12px; text-decoration:none; transition:all .2s;
        }
        .btn-back:hover { color:var(--text); border-color:rgba(255,255,255,.15); }

        .page-title {
            font-family:'Syne',sans-serif; font-weight:800; font-size:16px;
        }

        .topbar-right { display:flex; align-items:center; gap:10px; }

        .btn-add {
            display:inline-flex; align-items:center; gap:6px;
            padding:7px 14px; border-radius:8px;
            background:rgba(108,99,255,.1); border:1px solid rgba(108,99,255,.25);
            color:var(--purple); font-family:'Syne',sans-serif; font-weight:700;
            font-size:12px; text-decoration:none; transition:all .2s;
        }
        .btn-add:hover { background:rgba(108,99,255,.2); transform:translateY(-1px); }

        /* ── Page body ── */
        .page-body {
            position: relative; z-index:1;
            max-width: 1100px; margin: 0 auto;
            padding: 32px 24px;
        }

        /* ── Stats row ── */
        .stats-row {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 14px; padding: 18px 20px;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
        }
        .stat-card.s-total::before { background:linear-gradient(90deg,var(--accent),var(--purple)); }
        .stat-card.s-active::before { background:var(--accent); }
        .stat-card.s-locked::before { background:var(--danger); }

        .stat-num {
            font-family:'Syne',sans-serif; font-size:32px; font-weight:800;
            line-height:1;
        }
        .stat-card.s-total  .stat-num { color:var(--text); }
        .stat-card.s-active .stat-num { color:var(--accent); }
        .stat-card.s-locked .stat-num { color:var(--danger); }

        .stat-label { font-size:12px; color:var(--muted); margin-top:6px; letter-spacing:.5px; }

        /* ── Search + filter ── */
        .toolbar {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 20px;
        }

        .search-wrap {
            flex:1; position:relative;
        }
        .search-wrap svg {
            position:absolute; left:12px; top:50%; transform:translateY(-50%);
            opacity:.4;
        }
        .search-input {
            width:100%; padding:10px 14px 10px 38px;
            background:var(--surface); border:1px solid var(--border);
            border-radius:10px; color:var(--text);
            font-family:'DM Sans',sans-serif; font-size:13px;
            outline:none; transition:border-color .2s;
        }
        .search-input::placeholder { color:var(--muted); }
        .search-input:focus { border-color:rgba(108,99,255,.4); }

        .filter-btn {
            padding:10px 16px; border-radius:10px;
            background:var(--surface); border:1px solid var(--border);
            color:var(--muted); font-family:'Syne',sans-serif; font-weight:600;
            font-size:12px; cursor:pointer; transition:all .2s; white-space:nowrap;
        }
        .filter-btn.active { background:rgba(108,99,255,.12); border-color:rgba(108,99,255,.3); color:var(--purple); }
        .filter-btn:hover:not(.active) { border-color:rgba(255,255,255,.15); color:var(--text); }

        /* ── Table ── */
        .table-wrap {
            background:var(--surface); border:1px solid var(--border);
            border-radius:16px; overflow:hidden;
        }

        table { width:100%; border-collapse:collapse; }

        thead tr {
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,.02);
        }

        th {
            padding: 13px 16px; text-align:left;
            font-family:var(--mono); font-size:10px; font-weight:500;
            letter-spacing:1.2px; text-transform:uppercase; color:var(--muted);
        }

        tbody tr {
            border-bottom: 1px solid rgba(24,24,42,.7);
            cursor: pointer;
            transition: background .15s;
        }
        tbody tr:last-child { border-bottom:none; }
        tbody tr:hover { background:rgba(255,255,255,.025); }
        tbody tr.locked-row { opacity:.5; }
        tbody tr.locked-row:hover { background:rgba(255,94,108,.03); }

        td { padding:13px 16px; font-size:13px; vertical-align:middle; }

        /* Avatar cell */
        .td-avatar { width:52px; }
        .av-wrap {
            width:38px; height:38px; border-radius:50%; overflow:hidden;
            border:1.5px solid var(--border); flex-shrink:0;
            display:flex; align-items:center; justify-content:center;
            background:var(--surface2);
        }
        .av-wrap img { width:100%; height:100%; object-fit:cover; }
        .av-wrap svg { width:22px; height:22px; }

        /* Name cell */
        .td-name .name { font-family:'Syne',sans-serif; font-weight:700; font-size:13px; }
        .td-name .mssv { font-family:var(--mono); font-size:10px; color:var(--muted); margin-top:2px; letter-spacing:.5px; }

        /* Status badge */
        .status-badge {
            display:inline-flex; align-items:center; gap:5px;
            padding:3px 10px; border-radius:100px;
            font-family:var(--mono); font-size:10px; font-weight:500;
        }
        .status-badge.active { background:rgba(0,212,170,.1); border:1px solid rgba(0,212,170,.25); color:var(--accent); }
        .status-badge.locked { background:rgba(255,94,108,.1); border:1px solid rgba(255,94,108,.25); color:var(--danger); }
        .status-dot { width:5px; height:5px; border-radius:50%; }
        .status-dot.active { background:var(--accent); }
        .status-dot.locked { background:var(--danger); }

        /* Actions */
        .td-actions { width:110px; text-align:right; }
        .action-wrap { display:flex; gap:6px; justify-content:flex-end; }

        .btn-icon {
            width:32px; height:32px; border-radius:8px;
            display:flex; align-items:center; justify-content:center;
            border:1px solid var(--border); background:transparent;
            cursor:pointer; transition:all .2s; color:var(--muted);
        }
        .btn-icon:hover { color:var(--text); border-color:rgba(255,255,255,.15); }
        .btn-icon.lock-btn:hover   { color:var(--danger); border-color:rgba(255,94,108,.3); background:rgba(255,94,108,.08); }
        .btn-icon.unlock-btn:hover { color:var(--accent); border-color:rgba(0,212,170,.3);  background:rgba(0,212,170,.08); }

        /* Empty state */
        .empty-state {
            text-align:center; padding:60px 20px; color:var(--muted);
        }
        .empty-state svg { margin:0 auto 16px; opacity:.3; }
        .empty-state p { font-size:14px; }

        /* ── Modal (chi tiết) ── */
        .modal-overlay {
            position:fixed; inset:0; z-index:100;
            background:rgba(5,5,8,.85); backdrop-filter:blur(10px);
            display:flex; align-items:center; justify-content:center;
            opacity:0; pointer-events:none; transition:opacity .3s;
        }
        .modal-overlay.open { opacity:1; pointer-events:auto; }

        .modal {
            background:var(--surface); border:1px solid var(--border);
            border-radius:20px; width:100%; max-width:440px; overflow:hidden;
            transform:scale(.94) translateY(10px);
            transition:transform .35s cubic-bezier(.34,1.56,.64,1);
            position:relative;
        }
        .modal-overlay.open .modal { transform:scale(1) translateY(0); }

        .modal-top-bar {
            height:3px;
            background:linear-gradient(90deg, var(--accent), var(--purple));
        }

        .modal-header {
            display:flex; align-items:center; justify-content:space-between;
            padding:20px 24px 16px;
            border-bottom:1px solid var(--border);
        }
        .modal-title { font-family:'Syne',sans-serif; font-weight:800; font-size:16px; }
        .modal-close {
            width:30px; height:30px; border-radius:8px;
            border:1px solid var(--border); background:transparent;
            color:var(--muted); cursor:pointer; display:flex; align-items:center; justify-content:center;
            transition:all .2s; font-size:16px;
        }
        .modal-close:hover { color:var(--text); border-color:rgba(255,255,255,.2); }

        .modal-body { padding:24px; }

        .modal-avatar-row {
            display:flex; align-items:center; gap:18px; margin-bottom:22px;
        }
        .modal-avatar {
            width:72px; height:72px; border-radius:50%; flex-shrink:0;
            border:2px solid var(--accent); box-shadow:0 0 16px rgba(0,212,170,.2);
            object-fit:cover; background:var(--surface2);
            display:flex; align-items:center; justify-content:center; overflow:hidden;
        }
        .modal-avatar svg { width:40px; height:40px; }
        .modal-name-block .m-name { font-family:'Syne',sans-serif; font-weight:800; font-size:18px; }
        .modal-name-block .m-mssv { font-family:var(--mono); font-size:11px; color:var(--accent); margin-top:3px; }

        .modal-info-grid {
            display:grid; grid-template-columns:1fr 1fr; gap:12px;
            margin-bottom:20px;
        }
        .info-box {
            background:var(--surface2); border:1px solid var(--border);
            border-radius:10px; padding:12px 14px;
        }
        .info-box-label { font-size:10px; color:var(--muted); letter-spacing:1px; text-transform:uppercase; margin-bottom:4px; }
        .info-box-value { font-size:13px; font-weight:500; }

        .modal-face-row {
            margin-bottom:20px;
        }
        .modal-face-label { font-size:10px; color:var(--muted); letter-spacing:1px; text-transform:uppercase; margin-bottom:10px; }
        .face-thumbs { display:flex; gap:8px; }
        .face-thumb {
            flex:1; aspect-ratio:1; border-radius:8px; overflow:hidden;
            border:1px solid var(--border); background:var(--surface2);
            display:flex; align-items:center; justify-content:center;
        }
        .face-thumb img { width:100%; height:100%; object-fit:cover; }
        .face-thumb-label {
            font-size:8px; color:var(--muted); text-align:center; margin-top:4px;
            text-transform:uppercase; letter-spacing:.5px;
        }
        .face-thumb-wrap { display:flex; flex-direction:column; flex:1; }

        .modal-footer {
            display:flex; gap:10px;
            padding:0 24px 24px;
        }
        .btn-modal {
            flex:1; padding:11px; border-radius:10px;
            font-family:'Syne',sans-serif; font-weight:700; font-size:13px;
            cursor:pointer; transition:all .2s; border:none;
        }
        .btn-modal.cancel { background:rgba(255,255,255,.05); border:1px solid var(--border); color:var(--muted); }
        .btn-modal.cancel:hover { color:var(--text); }
        .btn-modal.lock-confirm   { background:rgba(255,94,108,.12); border:1px solid rgba(255,94,108,.3); color:var(--danger); }
        .btn-modal.lock-confirm:hover { background:rgba(255,94,108,.22); }
        .btn-modal.unlock-confirm { background:rgba(0,212,170,.1); border:1px solid rgba(0,212,170,.3); color:var(--accent); }
        .btn-modal.unlock-confirm:hover { background:rgba(0,212,170,.18); }

        /* Toast */
        .toast {
            position:fixed; bottom:24px; left:50%; transform:translateX(-50%) translateY(80px);
            background:var(--surface); border:1px solid var(--border); border-radius:12px;
            padding:12px 20px; font-size:13px; font-weight:500;
            display:flex; align-items:center; gap:10px;
            box-shadow:0 8px 30px rgba(0,0,0,.5);
            transition:transform .4s cubic-bezier(.34,1.56,.64,1), opacity .3s;
            z-index:200; opacity:0;
        }
        .toast.show { transform:translateX(-50%) translateY(0); opacity:1; }
        .toast.success { border-color:rgba(0,212,170,.3); color:var(--accent); }
        .toast.error   { border-color:rgba(255,94,108,.3); color:var(--danger); }

        @keyframes fadeUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .table-wrap { animation: fadeUp .4s ease both; }
        .stats-row  { animation: fadeUp .35s ease both; }
    </style>
</head>
<body>

<!-- Topbar -->
<header class="topbar">
    <div class="topbar-left">
        <a href="{{ route('index') }}" class="btn-back">← Quay lại</a>
        <div class="page-title">Danh sách sinh viên</div>
    </div>
    <div class="topbar-right">
        <a href="{{ route('them') }}" class="btn-add">+ Thêm sinh viên</a>
    </div>
</header>

<div class="page-body">

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card s-total">
            <div class="stat-num">{{ $total }}</div>
            <div class="stat-label">Tổng sinh viên</div>
        </div>
        <div class="stat-card s-active">
            <div class="stat-num">{{ $active }}</div>
            <div class="stat-label">Đang hoạt động</div>
        </div>
        <div class="stat-card s-locked">
            <div class="stat-num">{{ $locked }}</div>
            <div class="stat-label">Đã khóa nhận diện</div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="toolbar">
        <div class="search-wrap">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="search-input" class="search-input" placeholder="Tìm theo tên, MSSV, lớp...">
        </div>
        <button class="filter-btn active" data-filter="all"   onclick="setFilter('all',this)">Tất cả</button>
        <button class="filter-btn"        data-filter="active" onclick="setFilter('active',this)">Hoạt động</button>
        <button class="filter-btn"        data-filter="locked" onclick="setFilter('locked',this)">Đã khóa</button>
    </div>

    <!-- Table -->
    <div class="table-wrap">
        <table id="sv-table">
            <thead>
                <tr>
                    <th class="td-avatar"></th>
                    <th>Sinh viên</th>
                    <th>Lớp</th>
                    <th>Ngày sinh</th>
                    <th>Trạng thái</th>
                    <th class="td-actions"></th>
                </tr>
            </thead>
            <tbody id="sv-tbody">
                @forelse($sinhViens as $sv)
                <tr class="{{ $sv->is_locked ? 'locked-row' : '' }}"
                    data-mssv="{{ $sv->mssv }}"
                    data-locked="{{ $sv->is_locked ? '1' : '0' }}"
                    data-search="{{ strtolower($sv->mssv . ' ' . $sv->hoten . ' ' . $sv->lop) }}"
                    onclick="openDetail('{{ $sv->mssv }}')">

                    <td class="td-avatar">
                        <div class="av-wrap">
                            @if($sv->khuonMat && $sv->khuonMat->anhdaidien)
                                <img src="{{ asset('storage/' . $sv->khuonMat->anhdaidien) }}"
                                     alt="{{ $sv->hoten }}"
                                     onerror="this.parentElement.innerHTML=svgPersonSmall()">
                            @else
                                <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="32" cy="22" r="13" fill="#44445a" opacity=".8"/>
                                    <path d="M6 58c0-14.359 11.641-26 26-26s26 11.641 26 26" fill="#44445a" opacity=".5"/>
                                </svg>
                            @endif
                        </div>
                    </td>

                    <td class="td-name">
                        <div class="name">{{ $sv->hoten }}</div>
                        <div class="mssv">{{ $sv->mssv }}</div>
                    </td>

                    <td>{{ $sv->lop }}</td>

                    <td style="font-family:var(--mono);font-size:11px;color:var(--muted);">
                        {{ \Carbon\Carbon::parse($sv->ngaysinh)->format('d/m/Y') }}
                    </td>

                    <td>
                        @if($sv->is_locked)
                            <span class="status-badge locked">
                                <span class="status-dot locked"></span>Đã khóa
                            </span>
                        @else
                            <span class="status-badge active">
                                <span class="status-dot active"></span>Hoạt động
                            </span>
                        @endif
                    </td>

                    <td class="td-actions" onclick="event.stopPropagation()">
                        <div class="action-wrap">
                            <!-- Nút xem chi tiết -->
                            <button class="btn-icon" title="Chi tiết" onclick="openDetail('{{ $sv->mssv }}')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="3"/><path d="M2 12s4-8 10-8 10 8 10 8-4 8-10 8-10-8-10-8z"/>
                                </svg>
                            </button>
                            <!-- Nút khóa / mở khóa -->
                            @if($sv->is_locked)
                                <button class="btn-icon unlock-btn" title="Mở khóa nhận diện"
                                        onclick="confirmToggle('{{ $sv->mssv }}','{{ addslashes($sv->hoten) }}',false)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>
                                    </svg>
                                </button>
                            @else
                                <button class="btn-icon lock-btn" title="Khóa nhận diện"
                                        onclick="confirmToggle('{{ $sv->mssv }}','{{ addslashes($sv->hoten) }}',true)">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6">
                    <div class="empty-state">
                        <svg width="48" height="48" viewBox="0 0 64 64" fill="none">
                            <circle cx="32" cy="22" r="13" fill="#44445a" opacity=".5"/>
                            <path d="M6 58c0-14.359 11.641-26 26-26s26 11.641 26 26" fill="#44445a" opacity=".3"/>
                        </svg>
                        <p>Chưa có sinh viên nào trong hệ thống.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- ── Modal chi tiết ── -->
<div class="modal-overlay" id="modal-overlay" onclick="closeModal(event)">
    <div class="modal" id="modal-box">
        <div class="modal-top-bar"></div>
        <div class="modal-header">
            <div class="modal-title" id="modal-title">Chi tiết sinh viên</div>
            <button class="modal-close" onclick="closeModalDirect()">✕</button>
        </div>
        <div class="modal-body" id="modal-body">
            <!-- filled by JS -->
        </div>
        <div class="modal-footer" id="modal-footer">
            <!-- filled by JS -->
        </div>
    </div>
</div>

<!-- ── Modal xác nhận khóa/mở khóa ── -->
<div class="modal-overlay" id="confirm-overlay" onclick="closeConfirm(event)">
    <div class="modal" id="confirm-box" style="max-width:380px;">
        <div class="modal-top-bar" id="confirm-bar"></div>
        <div class="modal-header">
            <div class="modal-title" id="confirm-title"></div>
            <button class="modal-close" onclick="closeConfirmDirect()">✕</button>
        </div>
        <div class="modal-body">
            <p id="confirm-desc" style="font-size:13px; color:var(--muted); line-height:1.6;"></p>
        </div>
        <div class="modal-footer">
            <button class="btn-modal cancel" onclick="closeConfirmDirect()">Hủy</button>
            <button class="btn-modal" id="confirm-ok-btn" onclick="doToggle()"></button>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
// ── Data từ blade (JSON) ──────────────────────────────────────────
const SV_DATA = @json($sinhViens->keyBy('mssv'));

// ── Biến trạng thái ───────────────────────────────────────────────
let pendingMssv   = null;
let pendingLock   = false;   // true = đang khóa, false = đang mở khóa
let currentFilter = 'all';

// ── Search & Filter ───────────────────────────────────────────────
document.getElementById('search-input').addEventListener('input', function() {
    filterTable(this.value.toLowerCase());
});

function filterTable(q) {
    document.querySelectorAll('#sv-tbody tr[data-mssv]').forEach(row => {
        const search = row.dataset.search;
        const locked = row.dataset.locked === '1';
        const matchQ = !q || search.includes(q);
        const matchF = currentFilter === 'all'
            || (currentFilter === 'locked' && locked)
            || (currentFilter === 'active' && !locked);
        row.style.display = (matchQ && matchF) ? '' : 'none';
    });
}

function setFilter(f, btn) {
    currentFilter = f;
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    filterTable(document.getElementById('search-input').value.toLowerCase());
}

// ── Modal chi tiết ────────────────────────────────────────────────
function openDetail(mssv) {
    const sv    = SV_DATA[mssv];
    if (!sv) return;

    const km    = sv.khuon_mat;
    const locked = sv.is_locked;

    const ngaysinh = sv.ngaysinh
        ? new Date(sv.ngaysinh).toLocaleDateString('vi-VN')
        : '—';

    // Avatar
    const avatarHtml = (km && km.anhdaidien)
        ? `<img src="/storage/${escHtml(km.anhdaidien)}" alt="avatar"
               onerror="this.outerHTML='${svgPersonModal()}'">` 
        : svgPersonModal();

    // Ảnh 5 hướng
    const directions = km?.huong_khuon_mats ?? [];
    const dirLabels  = { chinh_dien:'Chính diện', trai:'Trái', phai:'Phải', tren:'Trên', duoi:'Dưới' };
    const thumbsHtml = directions.length
        ? directions.slice(0,5).map(d => `
            <div class="face-thumb-wrap">
                <div class="face-thumb">
                    <img src="/storage/${escHtml(d.url_anh)}" alt="${dirLabels[d.huong]||d.huong}"
                         onerror="this.style.display='none'">
                </div>
                <div class="face-thumb-label">${dirLabels[d.huong]||d.huong}</div>
            </div>`).join('')
        : '<p style="font-size:12px;color:var(--muted);">Chưa có ảnh khuôn mặt</p>';

    document.getElementById('modal-title').textContent = 'Chi tiết sinh viên';
    document.getElementById('modal-body').innerHTML = `
        <div class="modal-avatar-row">
            <div class="modal-avatar">${avatarHtml}</div>
            <div class="modal-name-block">
                <div class="m-name">${escHtml(sv.hoten)}</div>
                <div class="m-mssv">${escHtml(sv.mssv)}</div>
                <div style="margin-top:8px;">${locked
                    ? '<span class="status-badge locked"><span class="status-dot locked"></span>Đã khóa</span>'
                    : '<span class="status-badge active"><span class="status-dot active"></span>Hoạt động</span>'
                }</div>
            </div>
        </div>
        <div class="modal-info-grid">
            <div class="info-box">
                <div class="info-box-label">Lớp</div>
                <div class="info-box-value">${escHtml(sv.lop)}</div>
            </div>
            <div class="info-box">
                <div class="info-box-label">Ngày sinh</div>
                <div class="info-box-value">${ngaysinh}</div>
            </div>
        </div>
        <div class="modal-face-row">
            <div class="modal-face-label">Ảnh khuôn mặt đã đăng ký</div>
            <div class="face-thumbs">${thumbsHtml}</div>
        </div>`;

    document.getElementById('modal-footer').innerHTML = `
        <button class="btn-modal cancel" onclick="closeModalDirect()">Đóng</button>
        ${locked
            ? `<button class="btn-modal unlock-confirm" onclick="closeModalDirect();confirmToggle('${mssv}','${escHtml(sv.hoten)}',false)">🔓 Mở khóa nhận diện</button>`
            : `<button class="btn-modal lock-confirm"   onclick="closeModalDirect();confirmToggle('${mssv}','${escHtml(sv.hoten)}',true)">🔒 Khóa nhận diện</button>`
        }`;

    document.getElementById('modal-overlay').classList.add('open');
}

function closeModal(e) { if(e.target === document.getElementById('modal-overlay')) closeModalDirect(); }
function closeModalDirect() { document.getElementById('modal-overlay').classList.remove('open'); }

// ── Modal xác nhận khóa/mở khóa ──────────────────────────────────
function confirmToggle(mssv, hoten, doLock) {
    pendingMssv = mssv;
    pendingLock = doLock;

    const bar = document.getElementById('confirm-bar');
    bar.style.background = doLock
        ? 'linear-gradient(90deg,var(--danger),#ff9966)'
        : 'linear-gradient(90deg,var(--accent),var(--purple))';

    document.getElementById('confirm-title').textContent = doLock ? '🔒 Khóa nhận diện' : '🔓 Mở khóa nhận diện';
    document.getElementById('confirm-desc').innerHTML    = doLock
        ? `Sinh viên <strong>${escHtml(hoten)}</strong> sẽ bị loại khỏi vùng nhận diện. Dữ liệu vẫn được lưu và có thể mở lại sau.`
        : `Sinh viên <strong>${escHtml(hoten)}</strong> sẽ được đưa trở lại vùng nhận diện.`;

    const okBtn = document.getElementById('confirm-ok-btn');
    okBtn.textContent = doLock ? 'Xác nhận khóa' : 'Xác nhận mở khóa';
    okBtn.className   = 'btn-modal ' + (doLock ? 'lock-confirm' : 'unlock-confirm');

    document.getElementById('confirm-overlay').classList.add('open');
}

function closeConfirm(e) { if(e.target === document.getElementById('confirm-overlay')) closeConfirmDirect(); }
function closeConfirmDirect() { document.getElementById('confirm-overlay').classList.remove('open'); }

async function doToggle() {
    closeConfirmDirect();
    if (!pendingMssv) return;

    try {
        const res  = await fetch(`/sinhvien/${encodeURIComponent(pendingMssv)}/toggle-lock`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept':       'application/json',
            },
            body: JSON.stringify({ lock: pendingLock }),
        });

        const data = await res.json();

        if (res.ok && data.success) {
            // Cập nhật UI không reload
            const row = document.querySelector(`tr[data-mssv="${pendingMssv}"]`);
            if (row) {
                row.dataset.locked = pendingLock ? '1' : '0';
                row.classList.toggle('locked-row', pendingLock);

                // Cập nhật badge
                const badge = row.querySelector('.status-badge');
                if (badge) {
                    badge.className = 'status-badge ' + (pendingLock ? 'locked' : 'active');
                    badge.innerHTML = `<span class="status-dot ${pendingLock ? 'locked' : 'active'}"></span>${pendingLock ? 'Đã khóa' : 'Hoạt động'}`;
                }

                // Cập nhật nút
                const actionWrap = row.querySelector('.action-wrap');
                if (actionWrap) {
                    const lockBtn = actionWrap.querySelector('.lock-btn, .unlock-btn');
                    if (lockBtn) {
                        lockBtn.className = 'btn-icon ' + (pendingLock ? 'unlock-btn' : 'lock-btn');
                        lockBtn.title     = pendingLock ? 'Mở khóa nhận diện' : 'Khóa nhận diện';
                        const mssv = pendingMssv;
                        const name = SV_DATA[mssv]?.hoten ?? '';
                        const lk   = pendingLock;
                        lockBtn.onclick   = () => confirmToggle(mssv, name, !lk);
                        lockBtn.innerHTML = pendingLock
                            ? `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>`
                            : `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`;
                    }
                }

                // Cập nhật SV_DATA local
                if (SV_DATA[pendingMssv]) SV_DATA[pendingMssv].is_locked = pendingLock;
            }

            // Cập nhật stats
            updateStats();

            showToast(pendingLock ? '🔒 Đã khóa nhận diện' : '🔓 Đã mở khóa nhận diện', 'success');
        } else {
            showToast(data.message || 'Có lỗi xảy ra', 'error');
        }
    } catch {
        showToast('Không thể kết nối máy chủ', 'error');
    }

    pendingMssv = null;
}

function updateStats() {
    const rows   = document.querySelectorAll('#sv-tbody tr[data-mssv]');
    let total    = rows.length;
    let locked   = 0;
    rows.forEach(r => { if(r.dataset.locked === '1') locked++; });
    // Nếu muốn update stats mà không reload page:
    // document.querySelector('.s-total .stat-num').textContent  = total;
    // document.querySelector('.s-active .stat-num').textContent = total - locked;
    // document.querySelector('.s-locked .stat-num').textContent = locked;
}

// ── Toast ─────────────────────────────────────────────────────────
function showToast(msg, type='success') {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.className   = `toast ${type} show`;
    setTimeout(() => { t.classList.remove('show'); }, 3000);
}

// ── Helpers ───────────────────────────────────────────────────────
function svgPersonModal() {
    return `<svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="32" cy="22" r="13" fill="#44445a" opacity=".8"/>
        <path d="M6 58c0-14.359 11.641-26 26-26s26 11.641 26 26" fill="#44445a" opacity=".5"/>
    </svg>`;
}

function escHtml(s) {
    return String(s ?? '')
        .replace(/&/g,'&amp;').replace(/</g,'&lt;')
        .replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>
</body>
</html>