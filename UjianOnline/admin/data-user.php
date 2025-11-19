<?php
    include '../db.php';

    if(!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
        header("Location: ../login.php");
        exit;
    }

    // Filter pencarian
    $where = [];
    if (!empty($_GET['nama'])) {
        $nama = mysqli_real_escape_string($conn, $_GET['nama']);
        $where[] = "nama LIKE '%$nama%'";
    }
    if (!empty($_GET['level'])) {
        $level = mysqli_real_escape_string($conn, $_GET['level']);
        $where[] = "level = '$level'";
    }
    if (!empty($_GET['tingkatan'])) {
        $tingkatan = mysqli_real_escape_string($conn, $_GET['tingkatan']);
        $where[] = "tingkatan = '$tingkatan'";
    }

    $sql = "SELECT * FROM user";
    if (count($where) > 0) {
        $sql .= " WHERE " . implode(" AND ", $where);
    }
    $sql .= " ORDER BY level ASC, nama ASC";

    $users = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data User</title>
    <link rel="stylesheet" href="data.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-users"></i> Data User</h2>

        <!-- Form Pencarian -->
        <form method="GET" action="beranda.php" class="filter-form">
            <input type="hidden" name="page" value="data-user">
            
            <input type="text" name="nama" placeholder="Cari nama..." value="<?= $_GET['nama'] ?? '' ?>">
            
            <select name="level">
                <option value="">-- Semua Level --</option>
                <option value="admin" <?= (($_GET['level'] ?? '') == 'admin') ? 'selected' : '' ?>>Admin</option>
                <option value="guru" <?= (($_GET['level'] ?? '') == 'guru') ? 'selected' : '' ?>>Guru</option>
                <option value="siswa" <?= (($_GET['level'] ?? '') == 'siswa') ? 'selected' : '' ?>>Siswa</option>
            </select>
            
            <select name="tingkatan">
                <option value="">-- Semua Tingkatan --</option>
                <option value="X" <?= (($_GET['tingkatan'] ?? '') == 'X') ? 'selected' : '' ?>>X</option>
                <option value="XI" <?= (($_GET['tingkatan'] ?? '') == 'XI') ? 'selected' : '' ?>>XI</option>
                <option value="XII" <?= (($_GET['tingkatan'] ?? '') == 'XII') ? 'selected' : '' ?>>XII</option>
            </select>
            
            <button type="submit"><i class="fas fa-search"></i> Cari</button>
        </form>

        <table>
          <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Tingkatan</th>
                <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
                while ($row = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= ucfirst($row['level']) ?></td>
                    <td><?= $row['tingkatan'] ?? '-' ?></td>
                    <td>
                        <a href="edit-user.php?id=<?= $row['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i></a>
                        <a href="hapus-user.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Yakin Hapus User Ini?')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
        </table>
    </div>
</body>
</html>
