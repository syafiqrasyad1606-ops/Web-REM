<?php
session_start();

// Proteksi: kalau belum login, redirect ke halaman utama
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

require 'koneksi.php';

// Ambil semua user dari database
$result = mysqli_query($conn, "SELECT id, nama, email, created_at FROM users ORDER BY created_at DESC");
$users  = mysqli_fetch_all($result, MYSQLI_ASSOC);
$total  = count($users);

// Handle hapus user (opsional)
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    // Jangan hapus diri sendiri
    if ($del_id !== (int)$_SESSION['user_id']) {
        mysqli_query($conn, "DELETE FROM users WHERE id = $del_id");
        header('Location: admin.php?msg=deleted');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN PANEL TEAM REM</title>
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&family=Orbitron:wght@700;900&family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --red: #b74b4b;
            --bg: #050505;
            --bg2: #0d0d0d;
            --bg3: #111;
            --text: #e8e8e8;
            --muted: #666;
            --mono: 'Share Tech Mono', monospace;
            --display: 'Orbitron', sans-serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-size: 62.5%; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Rajdhani', sans-serif;
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(183,75,75,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(183,75,75,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none; z-index: 0;
        }

        /* HEADER */
        .admin-header {
            position: sticky; top: 0;
            background: rgba(5,5,5,0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(183,75,75,0.2);
            padding: 1.6rem 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 100;
        }
        .admin-logo {
            font-family: var(--display);
            font-size: 1.8rem;
            color: var(--red);
            letter-spacing: 0.3rem;
            text-decoration: none;
        }
        .admin-logo span { color: var(--text); font-size: 1.2rem; }
        .header-right { display: flex; align-items: center; gap: 1.5rem; }
        .logged-as {
            font-family: var(--mono);
            font-size: 1.1rem;
            color: var(--muted);
        }
        .logged-as span { color: var(--red); }
        .btn-back, .btn-logout {
            font-family: var(--mono);
            font-size: 1.1rem;
            padding: 0.8rem 1.6rem;
            text-decoration: none;
            border-radius: 2px;
            transition: 0.3s;
            letter-spacing: 0.1rem;
        }
        .btn-back {
            color: var(--text);
            border: 1px solid rgba(183,75,75,0.3);
            background: transparent;
        }
        .btn-back:hover { border-color: var(--red); color: var(--red); }
        .btn-logout {
            color: white;
            background: var(--red);
            border: 1px solid var(--red);
        }
        .btn-logout:hover { background: #d45a5a; }

        /* MAIN */
        .admin-main {
            position: relative; z-index: 1;
            padding: 4rem 4%;
        }

        /* PAGE TITLE */
        .page-header { margin-bottom: 3rem; }
        .page-label {
            font-family: var(--mono);
            font-size: 1.1rem;
            color: var(--red);
            letter-spacing: 0.3rem;
            margin-bottom: 0.8rem;
        }
        .page-title {
            font-family: var(--display);
            font-size: 3.5rem;
            font-weight: 900;
        }
        .page-title span { color: var(--red); }

        /* STATS ROW */
        .stats-row {
            display: flex;
            gap: 2rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }
        .stat-card {
            background: var(--bg3);
            border: 1px solid rgba(183,75,75,0.2);
            padding: 2rem 2.5rem;
            flex: 1;
            min-width: 160px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 3px; height: 100%;
            background: var(--red);
        }
        .stat-num {
            font-family: var(--display);
            font-size: 4rem;
            font-weight: 900;
            color: var(--red);
            line-height: 1;
        }
        .stat-label {
            font-family: var(--mono);
            font-size: 1rem;
            color: var(--muted);
            margin-top: 6px;
            letter-spacing: 0.1rem;
        }

        /* NOTIFICATION */
        .notif {
            font-family: var(--mono);
            font-size: 1.2rem;
            padding: 1.2rem 2rem;
            margin-bottom: 2rem;
            border-radius: 2px;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .notif-success { background: rgba(40,200,64,0.1); border: 1px solid rgba(40,200,64,0.3); color: #28c840; }
        .notif-error   { background: rgba(183,75,75,0.1); border: 1px solid rgba(183,75,75,0.3); color: var(--red); }

        /* SEARCH BAR */
        .search-wrap {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            align-items: center;
        }
        .search-input {
            flex: 1;
            background: var(--bg3);
            border: 1px solid rgba(183,75,75,0.2);
            color: var(--text);
            font-family: var(--mono);
            font-size: 1.3rem;
            padding: 1rem 1.5rem;
            outline: none;
            max-width: 400px;
            transition: border-color 0.3s;
        }
        .search-input:focus { border-color: var(--red); }
        .search-label {
            font-family: var(--mono);
            font-size: 1.1rem;
            color: var(--muted);
        }

        /* TABLE */
        .table-wrap {
            background: var(--bg2);
            border: 1px solid rgba(183,75,75,0.15);
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background: var(--bg3);
            border-bottom: 1px solid rgba(183,75,75,0.3);
        }
        thead th {
            font-family: var(--mono);
            font-size: 1rem;
            color: var(--red);
            letter-spacing: 0.15rem;
            padding: 1.5rem 2rem;
            text-align: left;
            white-space: nowrap;
        }
        tbody tr {
            border-bottom: 1px solid rgba(255,255,255,0.04);
            transition: background 0.2s;
        }
        tbody tr:hover { background: rgba(183,75,75,0.05); }
        tbody tr:last-child { border-bottom: none; }
        tbody td {
            font-family: var(--mono);
            font-size: 1.2rem;
            padding: 1.5rem 2rem;
            color: var(--text);
            vertical-align: middle;
        }
        .td-id { color: var(--muted); font-size: 1rem; }
        .td-nama { font-weight: 600; font-family: 'Rajdhani', sans-serif; font-size: 1.4rem; }
        .td-email { color: #aaa; }
        .td-date { color: var(--muted); font-size: 1rem; }

        /* BADGE */
        .badge {
            display: inline-block;
            font-family: var(--mono);
            font-size: 0.9rem;
            padding: 3px 10px;
            border-radius: 2px;
            letter-spacing: 0.1rem;
        }
        .badge-you {
            background: rgba(183,75,75,0.2);
            border: 1px solid rgba(183,75,75,0.4);
            color: var(--red);
        }
        .badge-user {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: var(--muted);
        }

        /* DELETE BTN */
        .btn-delete {
            font-family: var(--mono);
            font-size: 1rem;
            color: #ff5f57;
            background: rgba(255,95,87,0.1);
            border: 1px solid rgba(255,95,87,0.3);
            padding: 5px 12px;
            cursor: pointer;
            text-decoration: none;
            transition: 0.3s;
            border-radius: 2px;
        }
        .btn-delete:hover { background: rgba(255,95,87,0.2); }
        .btn-delete-disabled {
            font-family: var(--mono);
            font-size: 1rem;
            color: var(--muted);
            background: transparent;
            border: 1px solid rgba(255,255,255,0.05);
            padding: 5px 12px;
            border-radius: 2px;
            cursor: not-allowed;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            font-family: var(--mono);
            color: var(--muted);
            font-size: 1.3rem;
        }
        .empty-state i { font-size: 4rem; color: rgba(183,75,75,0.3); margin-bottom: 1.5rem; display: block; }

        /* FOOTER */
        .admin-footer {
            text-align: center;
            padding: 2rem;
            font-family: var(--mono);
            font-size: 1rem;
            color: var(--muted);
            border-top: 1px solid rgba(183,75,75,0.1);
            margin-top: 4rem;
            position: relative; z-index: 1;
        }
        .admin-footer span { color: var(--red); }

        @media (max-width: 768px) {
            .admin-header { flex-wrap: wrap; gap: 1rem; }
            .page-title { font-size: 2.5rem; }
            .stats-row { gap: 1rem; }
            tbody td, thead th { padding: 1.2rem 1.2rem; }
            .logged-as { display: none; }
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="admin-header">
    <a href="index.php" class="admin-logo">TEAM <span> ADMIN PANEL</span></a>
    <div class="header-right">
        <span class="logged-as">Login sebagai: <span><?= htmlspecialchars($_SESSION['user_email']) ?></span></span>
        <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        <a href="logout.php" class="btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</header>

<!-- MAIN -->
<main class="admin-main">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-label"> ADMIN  DATABASE</div>
        <h1 class="page-title">DAFTAR <span>USER</span></h1>
    </div>

    <!-- NOTIFIKASI -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'deleted'): ?>
            <div class="notif notif-success"><i class="fa-solid fa-circle-check"></i> User berhasil dihapus.</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-num"><?= $total ?></div>
            <div class="stat-label"> TOTAL USER</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= htmlspecialchars($_SESSION['user_nama']) ?></div>
            <div class="stat-label"> LOGGED IN AS</div>
        </div>
        <div class="stat-card">
            <div class="stat-num"><?= date('d/m/Y') ?></div>
            <div class="stat-label"> TANGGAL HARI INI</div>
        </div>
    </div>

    <!-- SEARCH -->
    <div class="search-wrap">
        <span class="search-label"> CARI:</span>
        <input type="text" class="search-input" id="searchInput" placeholder="Ketik nama atau email..." onkeyup="filterTable()">
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <?php if ($total > 0): ?>
        <table id="userTable">
            <thead>
                <tr>
                    <th> ID</th>
                    <th> NAMA</th>
                    <th> EMAIL</th>
                    <th> TERDAFTAR</th>
                    <th> STATUS</th>
                    <th> AKSI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td class="td-id">#<?= $user['id'] ?></td>
                    <td class="td-nama"><?= htmlspecialchars($user['nama']) ?></td>
                    <td class="td-email"><?= htmlspecialchars($user['email']) ?></td>
                    <td class="td-date"><?= date('d M Y, H:i', strtotime($user['created_at'])) ?></td>
                    <td>
                        <?php if ($user['id'] == $_SESSION['user_id']): ?>
                            <span class="badge badge-you">YOU</span>
                        <?php else: ?>
                            <span class="badge badge-user">USER</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($user['id'] != $_SESSION['user_id']): ?>
                            <a href="admin.php?delete=<?= $user['id'] ?>"
                               class="btn-delete"
                               onclick="return confirm('Hapus user <?= htmlspecialchars($user['nama']) ?>?')">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </a>
                        <?php else: ?>
                            <span class="btn-delete-disabled"><i class="fa-solid fa-lock"></i> Akun Kamu</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <i class="fa-solid fa-users-slash"></i>
            Belum ada user yang terdaftar.
        </div>
        <?php endif; ?>
    </div>

</main>

<footer class="admin-footer">
    <p>ADMIN PANEL <span>TEAM REM</span>Universitas Bina Sarana Informatika</p>
</footer>

<script>
// Filter/search tabel
function filterTable() {
    const keyword = document.getElementById('searchInput').value.toLowerCase();
    const rows    = document.querySelectorAll('#userTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(keyword) ? '' : 'none';
    });
}
</script>
</body>
</html>
