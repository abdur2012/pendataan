<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
}
include "koneksi.php";
// get admin count for navbar badge
$admin_count = 0;
$res_admin_count = mysqli_query($koneksi, "SELECT COUNT(*) AS cnt FROM admin");
if ($res_admin_count) {
    $r = mysqli_fetch_assoc($res_admin_count);
    $admin_count = isset($r['cnt']) ? (int)$r['cnt'] : 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap Data Petugas</title>
    <style>
        /* Basic reset */
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f4f6f8; color: #222; }

        /* Navbar (hijau stabilo + putih) */
        .navbar { display: flex; align-items: center; justify-content: space-between; padding: 14px 20px; background: #39FF14; color: #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .navbar .brand { display:flex; align-items:center; gap:12px; }
        .brand .logo { width:36px; height:36px; border-radius:6px; background: rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center; font-weight:700; color:#004d00; }
        .navbar h1 { font-size:18px; margin:0; color:#004d00; }
        .nav-actions { display:flex; gap:10px; align-items:center; }
        .btn { display:inline-block; padding:8px 12px; border-radius:6px; text-decoration:none; font-weight:600; border:0; cursor:pointer; }
        .btn-primary { background:#004d00; color:#fff; }
        .btn-white { background:#fff; color:#004d00; border:1px solid rgba(0,0,0,0.06); }
        .user-label { color:#004d00; font-weight:600; margin-right:6px; }

        /* Page container */
        .container { max-width:1100px; margin:28px auto; padding:18px; background:#fff; border-radius:10px; box-shadow:0 6px 20px rgba(15,15,15,0.04); }
        h2 { margin-top:0; }

    /* Controls */
    .controls { display:flex; gap:12px; align-items:center; margin-bottom:12px; flex-wrap:wrap; }
    .search { display:flex; gap:8px; align-items:center; flex:1; max-width:720px; }
    .search input { flex:1; padding:10px 12px; border-radius:8px; border:1px solid #e0e6eb; }
    .btn-cari { background:#006633; color:#fff; border-radius:8px; padding:9px 14px; border:0; cursor:pointer; font-weight:700; }
    .btn-reset { background:#fff; color:#006633; border-radius:8px; padding:8px 12px; border:1px solid #cfead9; cursor:pointer; font-weight:700; }

    /* Table */
    .table-card { border-radius:10px; overflow:hidden; box-shadow:0 6px 20px rgba(15,15,15,0.04); border:1px solid rgba(0,0,0,0.04); }
    .table-wrap { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; min-width:900px; }
    th, td { padding:12px 14px; text-align:left; border-bottom:1px solid #eef2f6; }
    th { background:#28a745; color:#fff; font-weight:700; position:sticky; top:0; }
        tr:nth-child(even) td { background:#fbfcfd; }
        tr:hover td { background:linear-gradient(90deg,#fffde7,#f7fff0); }

        /* Small screens */
        @media (max-width:640px) {
            .navbar h1 { font-size:16px; }
            .brand .logo { width:32px; height:32px; }
            th, td { padding:10px; }
            .controls { flex-direction:column; align-items:stretch; }
        }

        /* subtle link styles */
        a.action-link { color:#006633; text-decoration:none; font-weight:600; }
        a.action-link.delete { color:#c0392b; }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <div class="logo">RP</div>
            <div>
                <h1>Rekap Data Petugas</h1>
                <div style="font-size:12px;color:#004d00;opacity:0.9;">Sistem Pendataan Petugas</div>
            </div>
        </div>

        <div class="nav-actions">
            <div style="display:flex;align-items:center;gap:8px;padding-right:6px;">
                <span class="user-label">Halo,</span>
                <span style="font-weight:700;color:#004d00"><?php echo htmlspecialchars(
                    isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest'
                ); ?></span>
            </div>
            <a class="btn btn-white" href="admin_list.php">Admin (<?php echo $admin_count; ?>)</a>
            <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;flex-wrap:wrap;">
            <h2 style="margin:0;">Daftar Petugas</h2>
            <div style="font-size:13px;color:#6b7280;">Kelola data petugas rekrut CPMI dengan cepat.</div>
        </div>

        <div class="controls">
            <div class="search">
                <input id="searchInput" type="search" placeholder="Cari: PT, PPPMI, PRCPMI, Jabatan, Nomor Surat...">
                <button id="btnCari" class="btn-cari">Cari</button>
                <button id="btnReset" class="btn-reset" type="button">Reset</button>
            </div>

            <div style="margin-left:auto;display:flex;align-items:center;gap:12px;">
                <div style="font-size:13px;color:#6b7280;">Jumlah data: <span id="totalCount">0</span></div>
                <a href="tambah_petugas.php" class="btn btn-primary">+ Tambah Data</a>
            </div>
        </div>

        <div class="table-card">
            <div class="table-wrap">
                <table id="petugasTable" aria-describedby="Daftar petugas">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>PT</th>
                        <th>PPPMI</th>
                        <th>PRCPMI</th>
                        <th>Jabatan</th>
                        <th>Nomor Surat Tugas</th>
                        <th>Nomor Surat Kuasa</th>
                        <th>Tanggal Surat</th>
                        <th>Pemberi Tugas / Kuasa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                $query = mysqli_query($koneksi, "SELECT * FROM petugas");
                while ($row = mysqli_fetch_assoc($query)) {
                    // escape output for safety
                    $id = htmlspecialchars($row['id']);
                    $pt = htmlspecialchars($row['pt']);
                    $pppmi = htmlspecialchars($row['pppmi']);
                    $prcpmi = htmlspecialchars($row['prcpmi']);
                    $jabatan = htmlspecialchars($row['jabatan']);
                    $nomor_surat_tugas = htmlspecialchars($row['nomor_surat_tugas']);
                    $nomor_surat_kuasa = htmlspecialchars($row['nomor_surat_kuasa']);
                    $tanggal_surat = htmlspecialchars($row['tanggal_surat']);
                    $pemberi = htmlspecialchars($row['pemberi_tugas_kuasa']);

                    echo "<tr>
                        <td>{$no}</td>
                        <td>{$pt}</td>
                        <td>{$pppmi}</td>
                        <td>{$prcpmi}</td>
                        <td>{$jabatan}</td>
                        <td>{$nomor_surat_tugas}</td>
                        <td>{$nomor_surat_kuasa}</td>
                        <td>{$tanggal_surat}</td>
                        <td>{$pemberi}</td>
                        <td>
                            <a class='action-link' href='edit_petugas.php?id={$id}'>Edit</a> |
                            <a class='action-link delete' href='hapus_petugas.php?id={$id}' onclick=\"return confirm('Yakin ingin menghapus?')\">Hapus</a>
                        </td>
                    </tr>";
                    $no++;
                }
                ?>
                </tbody>
            </table>
            </div>
            <div id="pagination" style="padding:10px 14px;display:flex;align-items:center;justify-content:space-between;background:#fff;">
                <div id="pageInfo" style="color:#6b7280;font-size:13px;"></div>
                <div id="pageControls"></div>
            </div>
        </div>
        </div>
    </main>

    <script>
        // Client-side search + pagination
        const pageSize = 8; // rows per page
        let currentPage = 1;

        function getAllRows() {
            return Array.from(document.querySelectorAll('#petugasTable tbody tr'));
        }

        function applyFilter() {
            const q = document.getElementById('searchInput').value.toLowerCase().trim();
            const rows = getAllRows();
            const filtered = rows.filter(r => r.textContent.toLowerCase().indexOf(q) > -1);
            return filtered;
        }

        function renderPage(page) {
            const filtered = applyFilter();
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));
            if (page < 1) page = 1;
            if (page > totalPages) page = totalPages;
            currentPage = page;

            // hide all rows
                getAllRows().forEach(r => { r.style.display = 'none'; r.classList.remove('show'); r.classList.add('fade-row'); });

            // show only rows for current page
            const start = (page - 1) * pageSize;
            const end = start + pageSize;
            filtered.slice(start, end).forEach((r, idx) => {
                r.style.display = 'table-row';
                // staggered animation for nicer effect
                setTimeout(() => r.classList.add('show'), 30 * (idx+1));
            });

            // update counters and pagination
            document.getElementById('totalCount').textContent = total;
            document.getElementById('pageInfo').textContent = `Menampilkan ${Math.min(total, start+1)} - ${Math.min(total, end)} dari ${total} hasil`;
            renderPageControls(totalPages);
        }

        function renderPageControls(totalPages) {
            const pc = document.getElementById('pageControls');
            pc.innerHTML = '';
            if (totalPages <= 1) return;

            const prev = document.createElement('button');
            prev.textContent = 'Prev'; prev.className = 'btn-reset';
            prev.onclick = () => renderPage(currentPage - 1);
            pc.appendChild(prev);

            // simple numeric buttons up to 5 pages
            const start = Math.max(1, currentPage - 2);
            const end = Math.min(totalPages, start + 4);
            for (let p = start; p <= end; p++) {
                const b = document.createElement('button');
                b.textContent = p;
                b.className = p === currentPage ? 'btn-cari' : 'btn-reset';
                b.style.margin = '0 4px';
                b.onclick = (e) => { renderPage(p); };
                pc.appendChild(b);
            }

            const next = document.createElement('button');
            next.textContent = 'Next'; next.className = 'btn-reset';
            next.onclick = () => renderPage(currentPage + 1);
            pc.appendChild(next);
        }

        // wire buttons
        document.getElementById('btnCari').addEventListener('click', function(e){ e.preventDefault(); renderPage(1); });
        document.getElementById('btnReset').addEventListener('click', function(e){ document.getElementById('searchInput').value=''; renderPage(1); });

        // initial render after DOM ready
        window.addEventListener('load', function(){ renderPage(1); });
    </script>
    <script src="assets/app.js"></script>
</body>
</html>