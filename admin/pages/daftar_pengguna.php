<?php
$pengguna = $db->sql("
    SELECT 
        users.id_user,
        users.nama,
        users.email,
        users.role,
        COUNT(produk.id_produk) AS total_produk
    FROM users
    LEFT JOIN produk ON users.id_user = produk.id_users
    GROUP BY users.id_user, users.nama, users.email, users.role
    ORDER BY users.id_user DESC
");
?>

<!-- Header Halaman -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Daftar Pengguna</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">Dashboard</li>
                    <li class="breadcrumb-item active">Pengguna</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Konten -->
<div class="app-content">
    <div class="container-fluid">
        <div class="card mb-4">
            <!-- Header Card -->
            <div class="card-header">
                <div class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <h3 class="card-title">Data Pengguna ReWear</h3>
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap justify-content-md-end gap-2">
                            <div class="input-group input-group-sm w-auto">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="search" id="user-search" class="form-control" placeholder="Cari pengguna...">
                            </div>
                            <select id="user-role-filter" class="form-select form-select-sm w-auto">
                                <option value="all">Semua Role</option>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Pengguna -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle m-0">
                        <thead>
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama Pengguna</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Jumlah Produk</th>
                            </tr>
                        </thead>
                        <tbody id="user-table">
                            <?php if (!empty($pengguna)): ?>
                                <?php $no = 1; ?>
                                <?php foreach ($pengguna as $p): ?>
                                    <tr>
                                        <td class="ps-3"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary-subtle rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                                    <i class="bi bi-person text-primary"></i>
                                                </div>
                                                <span class="fw-medium"><?= htmlspecialchars($p['nama']) ?></span>
                                            </div>
                                        </td>
                                        <td><?= htmlspecialchars($p['email']) ?></td>
                                        <td>
                                            <?php if ($p['role'] == 'admin'): ?>
                                                <span class="badge text-bg-danger">Admin</span>
                                            <?php else: ?>
                                                <span class="badge text-bg-primary">User</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge text-bg-secondary"><?= $p['total_produk'] ?> Produk</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4">Belum ada pengguna terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Footer Card -->
            <div class="card-footer">
                <small class="text-body-secondary">Total pengguna: <?= count($pengguna) ?></small>
            </div>
        </div>
    </div>
</div>

<!-- Pencarian dan Filter -->
<script>
    const searchInput = document.getElementById('user-search');
    const roleFilter = document.getElementById('user-role-filter');
    const userRows = document.querySelectorAll('#user-table tr');

    function filterUsers() {
        const keyword = searchInput.value.toLowerCase();
        const role = roleFilter.value.toLowerCase();

        userRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const badge = row.querySelector('td:nth-child(4) .badge');
            const userRole = badge ? badge.textContent.trim().toLowerCase() : '';
            const matchSearch = text.includes(keyword);
            const matchRole = role === 'all' || userRole === role;

            row.style.display = matchSearch && matchRole ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', filterUsers);
    roleFilter.addEventListener('change', filterUsers);
</script>