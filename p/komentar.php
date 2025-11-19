<?php
// Pastikan koneksi.php sudah di-include di index.php sebelum file ini dipanggil

// 1. Logika SIMPAN (Tambahkan Komentar)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_komentar'])) {
    $nama = $conn->real_escape_string($_POST['nama']);
    $komentar = $conn->real_escape_string($_POST['komentar']);

    if (!empty($nama) && !empty($komentar)) {
        $insert_komentar_sql = "INSERT INTO komentar (nama, isi_komentar) VALUES ('$nama', '$komentar')";
        if ($conn->query($insert_komentar_sql) === TRUE) {
            // Berhasil disimpan
            header('Location: index.php#komentar-section'); // Redirect agar tidak submit ulang
            exit;
        } else {
            echo "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
        }
    } else {
         echo "<div class='alert alert-warning'>Nama dan Komentar harus diisi!</div>";
    }
}

// 2. Logika HAPUS
if (isset($_GET['hapus_id'])) {
    $id_hapus = (int)$_GET['hapus_id'];
    $delete_sql = "DELETE FROM komentar WHERE id = $id_hapus";
    if ($conn->query($delete_sql) === TRUE) {
        header('Location: index.php#komentar-section');
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal menghapus: " . $conn->error . "</div>";
    }
}

// 3. Logika EDIT (Tampilan Form Edit)
// Ini adalah implementasi dasar. Idealnya, edit memerlukan sistem otentikasi.
$edit_data = null;
if (isset($_GET['edit_id'])) {
    $id_edit = (int)$_GET['edit_id'];
    $edit_sql = "SELECT * FROM komentar WHERE id = $id_edit";
    $edit_result = $conn->query($edit_sql);
    if ($edit_result->num_rows > 0) {
        $edit_data = $edit_result->fetch_assoc();
    }
}
// Logika Update Edit akan menggunakan POST request ke file ini juga.
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_komentar'])) {
    $id_update = (int)$_POST['id_update'];
    $nama_update = $conn->real_escape_string($_POST['nama_update']);
    $komentar_update = $conn->real_escape_string($_POST['komentar_update']);

    $update_sql = "UPDATE komentar SET nama='$nama_update', isi_komentar='$komentar_update' WHERE id=$id_update";
    if ($conn->query($update_sql) === TRUE) {
        header('Location: index.php#komentar-section');
        exit;
    } else {
        echo "<div class='alert alert-danger'>Gagal mengupdate: " . $conn->error . "</div>";
    }
}
?>

<div class="card p-4 mb-5">
    <h4 class="mb-3"><?php echo ($edit_data ? 'Edit' : 'Tambah'); ?> Komentar</h4>
    <form method="POST" action="index.php">
        <input type="hidden" name="id_update" value="<?php echo $edit_data['id'] ?? ''; ?>">
        
        <div class="mb-3">
            <label for="nama" class="form-label">Nama:</label>
            <input type="text" class="form-control" id="nama" name="<?php echo ($edit_data ? 'nama_update' : 'nama'); ?>" 
                   value="<?php echo $edit_data['nama'] ?? ''; ?>" required>
        </div>
        
        <div class="mb-3">
            <label for="komentar" class="form-label">Komentar:</label>
            <textarea class="form-control" id="komentar" name="<?php echo ($edit_data ? 'komentar_update' : 'komentar'); ?>" rows="3" required><?php echo $edit_data['isi_komentar'] ?? ''; ?></textarea>
        </div>
        
        <button type="submit" name="<?php echo ($edit_data ? 'update_komentar' : 'submit_komentar'); ?>" 
                class="btn btn-<?php echo ($edit_data ? 'warning' : 'primary'); ?>">
            <?php echo ($edit_data ? 'Simpan Perubahan' : 'Kirim Komentar'); ?>
        </button>
        <?php if ($edit_data): ?>
            <a href="index.php#komentar-section" class="btn btn-secondary">Batal Edit</a>
        <?php endif; ?>
    </form>
</div>

<h3 class="mb-3">Daftar Komentar</h3>
<?php
$select_komentar_sql = "SELECT * FROM komentar ORDER BY tanggal_buat DESC";
$komentar_result = $conn->query($select_komentar_sql);

if ($komentar_result->num_rows > 0) {
    while($row = $komentar_result->fetch_assoc()) {
?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($row['nama']); ?> <small class="text-muted float-end"><?php echo $row['tanggal_buat']; ?></small></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($row['isi_komentar'])); ?></p>
                <a href="index.php?edit_id=<?php echo $row['id']; ?>#komentar-section" class="btn btn-sm btn-warning">Edit</a>
                <a href="index.php?hapus_id=<?php echo $row['id']; ?>#komentar-section" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus komentar ini?');">Hapus</a>
            </div>
        </div>
<?php
    }
} else {
    echo "<p class='text-muted'>Belum ada komentar.</p>";
}
?>
<script>
    // Tidak perlu kode lagi, karena sudah ada onclick="return confirm(...)" di tombol Hapus
</script>