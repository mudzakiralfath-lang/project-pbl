<?php
// views/dashboard.php
require_once __DIR__ . '/../koneksi.php';

if (!isLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

$current_user = getCurrentUser($conn);
$avatar_dir = __DIR__ . '/../uploads/avatars/';
$user_id = $current_user['id'];
$nama_user = $current_user['full_name'] ?: $current_user['username'];

// Statistik untuk user
$cek_column = $conn->query("SHOW COLUMNS FROM borang LIKE 'created_by'");
$column_exists = ($cek_column && $cek_column->num_rows > 0);

if ($column_exists) {
    $total_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE created_by = $user_id")->fetch_assoc()['total'] ?? 0;
    $selesai_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE created_by = $user_id AND status = 'selesai'")->fetch_assoc()['total'] ?? 0;
    $proses_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE created_by = $user_id AND status = 'proses'")->fetch_assoc()['total'] ?? 0;
    $belum_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE created_by = $user_id AND status = 'belum'")->fetch_assoc()['total'] ?? 0;
} else {
    $total_user = $conn->query("SELECT COUNT(*) as total FROM borang")->fetch_assoc()['total'] ?? 0;
    $selesai_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'selesai'")->fetch_assoc()['total'] ?? 0;
    $proses_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'proses'")->fetch_assoc()['total'] ?? 0;
    $belum_user = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'belum'")->fetch_assoc()['total'] ?? 0;
}

$progress_user_percent = $total_user > 0 ? round(($selesai_user / $total_user) * 100) : 0;

// Statistik keseluruhan
$total_all = $conn->query("SELECT COUNT(*) as total FROM borang")->fetch_assoc()['total'] ?? 0;
$selesai_all = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'selesai'")->fetch_assoc()['total'] ?? 0;
$proses_all = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'proses'")->fetch_assoc()['total'] ?? 0;
$belum_all = $conn->query("SELECT COUNT(*) as total FROM borang WHERE status = 'belum'")->fetch_assoc()['total'] ?? 0;
$progress_all_percent = $total_all > 0 ? round(($selesai_all / $total_all) * 100) : 0;

$total_folders = $conn->query("SELECT COUNT(*) as total FROM folders")->fetch_assoc()['total'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Utama - E-Akreditasi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* CSS sama seperti sebelumnya, tidak diubah */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0f4f8 0%, #e8edf5 100%); min-height: 100vh; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #0f2b3d 0%, #0a1a28 100%);
            color: #e8edf2;
            padding: 28px 20px;
            flex-shrink: 0;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .logo { display: flex; align-items: center; gap: 12px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .logo-icon { width: 42px; height: 42px; background: linear-gradient(135deg, #3b82f6, #6366f1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .logo h2 { font-size: 1.3rem; font-weight: 600; background: linear-gradient(135deg, #fff, #a5c9ff); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .sidebar-profile { margin-bottom: 24px; padding: 16px; background: rgba(255,255,255,0.1); border-radius: 16px; }
        .sidebar-profile-avatar { width: 48px; height: 48px; background: linear-gradient(135deg, #3b82f6, #6366f1); border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .sidebar-profile-name { font-weight: 700; color: white; font-size: 0.9rem; }
        .sidebar-profile-email { font-size: 0.7rem; color: rgba(255,255,255,0.7); }
        .menu { display: flex; flex-direction: column; gap: 8px; }
        .menu a { display: flex; align-items: center; gap: 14px; padding: 12px 16px; border-radius: 12px; text-decoration: none; color: #cbd5e6; font-weight: 500; transition: all 0.3s; }
        .menu a:hover { background: rgba(59, 130, 246, 0.2); color: white; transform: translateX(5px); }
        .menu a.active { background: linear-gradient(95deg, #2563eb, #1e40af); color: white; }
        .menu a i { width: 22px; }
        .main { flex: 1; padding: 28px 32px; overflow-x: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; flex-wrap: wrap; gap: 16px; }
        .header h1 { font-size: 2rem; font-weight: 700; color: #0f2b3d; }
        .header h1 span { background: linear-gradient(135deg, #2563eb, #6366f1); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .profile-dropdown { position: relative; display: inline-block; }
        .avatar { width: 46px; height: 46px; background: linear-gradient(135deg, #3b82f6, #6366f1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; cursor: pointer; transition: all 0.3s; border: 2px solid white; overflow: hidden; }
        .avatar:hover { transform: scale(1.08); }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .dropdown-menu { position: absolute; top: 60px; right: 0; background: white; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); width: 260px; opacity: 0; visibility: hidden; transform: translateY(-15px); transition: all 0.3s; z-index: 1000; }
        .profile-dropdown.active .dropdown-menu { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-header { padding: 20px; border-bottom: 1px solid #eef2f8; display: flex; align-items: center; gap: 14px; }
        .dropdown-avatar { width: 52px; height: 52px; background: linear-gradient(135deg, #3b82f6, #6366f1); border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .dropdown-info h4 { font-size: 0.95rem; font-weight: 700; color: #0f2b3d; }
        .dropdown-info p { font-size: 0.75rem; color: #64748b; }
        .dropdown-menu a { display: flex; align-items: center; gap: 12px; padding: 12px 20px; text-decoration: none; color: #334155; transition: all 0.2s; }
        .dropdown-menu a:hover { background: #f1f5f9; padding-left: 24px; }
        .dropdown-divider { height: 1px; background: #eef2f8; margin: 8px 0; }
        .dropdown-menu .logout { color: #ef4444; }
        .welcome-card { background: linear-gradient(135deg, #2563eb, #1e40af); border-radius: 28px; padding: 32px; color: white; margin-bottom: 32px; position: relative; overflow: hidden; box-shadow: 0 15px 35px rgba(37,99,235,0.2); }
        .welcome-card::before { content: ''; position: absolute; top: -50%; right: -20%; width: 300px; height: 300px; background: rgba(255,255,255,0.1); border-radius: 50%; }
        .welcome-card h2 { font-size: 1.8rem; margin-bottom: 8px; font-weight: 700; }
        .welcome-card p { opacity: 0.9; font-size: 1rem; }
        .progress-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; margin-bottom: 32px; }
        .progress-card { background: white; border-radius: 28px; padding: 24px; box-shadow: 0 8px 20px rgba(0,0,0,0.05); transition: transform 0.3s, box-shadow 0.3s; border: 1px solid rgba(0,0,0,0.05); }
        .progress-card:hover { transform: translateY(-5px); box-shadow: 0 20px 35px rgba(0,0,0,0.1); }
        .progress-card h3 { font-size: 1.2rem; font-weight: 600; margin-bottom: 20px; color: #1e293b; display: flex; align-items: center; gap: 10px; }
        .progress-card h3 i { color: #3b82f6; font-size: 1.3rem; }
        .progress-bar-container { background: #e2e8f0; border-radius: 100px; height: 14px; overflow: hidden; margin: 20px 0; }
        .progress-bar-fill { background: linear-gradient(95deg, #3b82f6, #6366f1); width: 0%; height: 100%; border-radius: 100px; transition: width 1.2s cubic-bezier(0.22, 0.97, 0.36, 1); }
        .progress-stats { display: flex; justify-content: space-between; margin-top: 12px; font-size: 0.85rem; color: #475569; font-weight: 500; }
        .stat-badge { background: #f1f5f9; padding: 4px 12px; border-radius: 40px; font-size: 0.75rem; }
        .percentage { font-size: 2.5rem; font-weight: 800; text-align: center; margin: 15px 0; background: linear-gradient(135deg, #2563eb, #6366f1); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .stats-mini { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 32px; }
        .stat-mini-card { background: white; border-radius: 20px; padding: 20px; display: flex; justify-content: space-between; align-items: center; transition: all 0.3s; border: 1px solid #eef2f8; }
        .stat-mini-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }
        .stat-mini-info h4 { font-size: 0.7rem; font-weight: 600; text-transform: uppercase; color: #64748b; margin-bottom: 6px; }
        .stat-mini-info h3 { font-size: 1.8rem; font-weight: 800; color: #0f2b3d; }
        .stat-mini-icon { width: 48px; height: 48px; background: #eef3ff; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; color: #2563eb; }
        .chart-container { background: white; border-radius: 28px; padding: 24px; margin-bottom: 32px; border: 1px solid #eef2f8; }
        .chart-container h3 { margin-bottom: 20px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        canvas { max-height: 300px; width: 100%; }
        .btn { padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; margin: 0 8px 0 0; background: #2563eb; color: white; transition: all 0.3s; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(37,99,235,0.3); }
        @media (max-width: 768px) {
            .layout { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; }
            .main { padding: 20px; }
            .progress-grid { grid-template-columns: 1fr; }
            .stats-mini { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="layout">
    <div class="sidebar">
        <div class="logo"><div class="logo-icon"><i class="fas fa-chart-line"></i></div><h2>Akreditasia</h2></div>
        <div class="sidebar-profile">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div class="sidebar-profile-avatar">
                    <?php if ($current_user && $current_user['avatar'] && file_exists($avatar_dir . $current_user['avatar'])): ?>
                        <img src="../uploads/avatars/<?= $current_user['avatar'] ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                        <i class="fas fa-user" style="color:white;font-size:1.2rem;"></i>
                    <?php endif; ?>
                </div>
                <div><div class="sidebar-profile-name">Halo, <?= htmlspecialchars($nama_user) ?></div><div class="sidebar-profile-email"><?= htmlspecialchars($current_user['email']) ?></div></div>
            </div>
        </div>
        <div class="menu">
            <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <a href="personal_dashboard.php"><i class="fas fa-user-chart"></i> Personal</a>
            <a href="dokumen.php"><i class="fas fa-folder-open"></i> Dokumen</a>
        </div>
    </div>
    <div class="main">
        <div class="header">
            <h1>Dashboard <span>Progres Akreditasi</span></h1>
            <div class="profile-dropdown" id="profileDropdown">
                <div class="avatar" onclick="toggleDropdown()">
                    <?php if ($current_user && $current_user['avatar'] && file_exists($avatar_dir . $current_user['avatar'])): ?>
                        <img src="../uploads/avatars/<?= $current_user['avatar'] ?>" alt="Avatar">
                    <?php else: ?>
                        <?= strtoupper(substr($nama_user, 0, 2)) ?>
                    <?php endif; ?>
                </div>
                <div class="dropdown-menu">
                    <div class="dropdown-header">
                        <div class="dropdown-avatar">
                            <?php if ($current_user && $current_user['avatar'] && file_exists($avatar_dir . $current_user['avatar'])): ?>
                                <img src="../uploads/avatars/<?= $current_user['avatar'] ?>" alt="Avatar">
                            <?php else: ?>
                                <?= strtoupper(substr($nama_user, 0, 2)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="dropdown-info"><h4><?= htmlspecialchars($nama_user) ?></h4><p><?= htmlspecialchars($current_user['email']) ?></p></div>
                    </div>
                    <a href="profile.php"><i class="fas fa-user-circle"></i> Profil Saya</a>
                    <a href="profile.php?tab=password"><i class="fas fa-key"></i> Ubah Password</a>
                    <div class="dropdown-divider"></div>
                    <a href="../logout.php" class="logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
        <div class="welcome-card">
            <h2>Selamat datang, <?= htmlspecialchars($nama_user) ?>! 👋</h2>
            <p>Pantau progres akreditasi program studi secara real-time. Terus tingkatkan kelengkapan dokumen.</p>
        </div>
        <div class="progress-grid">
            <div class="progress-card">
                <h3><i class="fas fa-user-check"></i> Progress Personal Anda</h3>
                <div class="percentage"><?= $progress_user_percent ?>%</div>
                <div class="progress-bar-container"><div class="progress-bar-fill" style="width: <?= $progress_user_percent ?>%;"></div></div>
                <div class="progress-stats">
                    <span><i class="fas fa-check-circle" style="color:#10b981;"></i> Selesai: <?= $selesai_user ?></span>
                    <span><i class="fas fa-spinner" style="color:#f59e0b;"></i> Proses: <?= $proses_user ?></span>
                    <span><i class="fas fa-clock" style="color:#ef4444;"></i> Belum: <?= $belum_user ?></span>
                </div>
                <div class="progress-stats"><span class="stat-badge">Total: <?= $total_user ?></span></div>
            </div>
            <div class="progress-card">
                <h3><i class="fas fa-chart-line"></i> Progress Keseluruhan</h3>
                <div class="percentage"><?= $progress_all_percent ?>%</div>
                <div class="progress-bar-container"><div class="progress-bar-fill" style="width: <?= $progress_all_percent ?>%;"></div></div>
                <div class="progress-stats">
                    <span><i class="fas fa-check-circle" style="color:#10b981;"></i> Selesai: <?= $selesai_all ?></span>
                    <span><i class="fas fa-spinner" style="color:#f59e0b;"></i> Proses: <?= $proses_all ?></span>
                    <span><i class="fas fa-clock" style="color:#ef4444;"></i> Belum: <?= $belum_all ?></span>
                </div>
                <div class="progress-stats"><span class="stat-badge">Total: <?= $total_all ?></span></div>
            </div>
        </div>
        <div class="stats-mini">
            <div class="stat-mini-card"><div class="stat-mini-info"><h4>Target Capaian</h4><h3><?= $progress_all_percent ?>%</h3></div><div class="stat-mini-icon"><i class="fas fa-bullseye"></i></div></div>
            <div class="stat-mini-card"><div class="stat-mini-info"><h4>Dokumen Selesai</h4><h3><?= $selesai_all ?></h3></div><div class="stat-mini-icon"><i class="fas fa-check-double"></i></div></div>
            <div class="stat-mini-card"><div class="stat-mini-info"><h4>Perlu Tindakan</h4><h3><?= $belum_all + $proses_all ?></h3></div><div class="stat-mini-icon"><i class="fas fa-tasks"></i></div></div>
        </div>
        <div class="chart-container">
            <h3><i class="fas fa-chart-pie"></i> Distribusi Status Dokumen</h3>
            <canvas id="statusChart" style="max-width: 400px; max-height: 300px; margin: 0 auto; display: block;"></canvas>
        </div>
        <div style="margin-top: 16px; text-align: center;">
            <a href="dokumen.php" class="btn"><i class="fas fa-upload"></i> Upload Dokumen</a>
            <a href="personal_dashboard.php" class="btn" style="background:#f1f5f9; color:#1e293b;"><i class="fas fa-chart-line"></i> Detail Personal</a>
        </div>
    </div>
</div>
<script>
    function toggleDropdown() { document.getElementById('profileDropdown').classList.toggle('active'); }
    window.onclick = function(event) {
        const dropdown = document.getElementById('profileDropdown');
        const avatar = document.querySelector('.avatar');
        if (dropdown && !dropdown.contains(event.target) && event.target !== avatar) dropdown.classList.remove('active');
    }
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('statusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: { labels: ['Selesai', 'Proses', 'Belum'], datasets: [{ data: [<?= $selesai_all ?>, <?= $proses_all ?>, <?= $belum_all ?>], backgroundColor: ['#10b981', '#f59e0b', '#ef4444'], borderWidth: 0, hoverOffset: 8 }] },
            options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { position: 'bottom', labels: { font: { size: 12, family: 'Inter' }, usePointStyle: true } }, tooltip: { callbacks: { label: (context) => `${context.label}: ${context.raw} dokumen (${Math.round(context.raw / <?= $total_all ?> * 100)}%)` } } }, cutout: '65%' }
        });
    });
</script>
</body>
</html>