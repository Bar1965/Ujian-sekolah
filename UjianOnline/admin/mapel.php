<link rel="stylesheet" href="mapel.css">
<table class="table">
  <thead>
    <tr>
      <th><i class="fas fa-hashtag"></i> No</th>
      <th><i class="fas fa-book-open"></i> Nama Mapel</th>
      <th><i class="fas fa-chalkboard-teacher"></i> Nama Guru</th>
      <th><i class="fas fa-cogs"></i> Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    include '../db.php';
    $no = 1;
    $query = mysqli_query($conn, "SELECT mapel.*, user.nama AS nama_guru FROM mapel 
                                   JOIN user ON mapel.id_guru = user.id 
                                   WHERE user.level='guru'");
    while ($data = mysqli_fetch_assoc($query)) {
    ?>
    <tr>
      <td><?= $no++; ?></td>
      <td><i class="fas fa-book"></i> <?= $data['nama_mapel']; ?></td>
      <td><i class="fas fa-user-tie"></i> <?= $data['nama_guru']; ?></td>
      <td>
        <a href="edit-mapel.php?id=<?= $data['id_mapel']; ?>" class="tombol-edit"><i class="fas fa-edit"></i></a>
        <a href="hapus-mapel.php?id=<?= $data['id_mapel']; ?>" onclick="return confirm('Yakin?')" class="tombol-hapus"><i class="fas fa-trash-alt"></i></a>
      </td>
    </tr>
    <?php } ?>
  </tbody>
</table>
