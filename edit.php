<?php
require_once 'config/database.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php?error=" . urlencode("ID kategori tidak valid"));
    exit();
}

$id_kategori = (int) $_GET['id'];
$errors = [];

$stmt = $conn->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
$stmt->bind_param("i", $id_kategori);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    $stmt->close();
    closeConnection();
    header("Location: index.php?error=" . urlencode("Data kategori tidak ditemukan"));
    exit();
}

$data = $result->fetch_assoc();
$stmt->close();

$kode_kategori = $data['kode_kategori'];
$nama_kategori = $data['nama_kategori'];
$deskripsi = $data['deskripsi'];
$status = $data['status'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_kategori = sanitize($_POST['kode_kategori'] ?? '');
    $nama_kategori = sanitize($_POST['nama_kategori'] ?? '');
    $deskripsi = sanitize($_POST['deskripsi'] ?? '');
    $status = sanitize($_POST['status'] ?? '');

    if (empty($kode_kategori)) {
        $errors[] = "Kode kategori wajib diisi";
    } elseif (strlen($kode_kategori) < 3) {
        $errors[] = "Kode kategori minimal 3 karakter";
    }

    if (empty($nama_kategori)) {
        $errors[] = "Nama kategori wajib diisi";
    } elseif (strlen($nama_kategori) < 3) {
        $errors[] = "Nama kategori minimal 3 karakter";
    }

    if (strlen($deskripsi) > 255) {
        $errors[] = "Deskripsi maksimal 255 karakter";
    }

    if ($status != 'Aktif' && $status != 'Nonaktif') {
        $errors[] = "Status tidak valid";
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("SELECT id_kategori FROM kategori WHERE kode_kategori = ? AND id_kategori != ?");
        $stmt->bind_param("si", $kode_kategori, $id_kategori);
        $stmt->execute();
        $cek = $stmt->get_result();

        if ($cek->num_rows > 0) {
            $errors[] = "Kode kategori sudah digunakan oleh data lain";
        }

        $stmt->close();
    }

    if (count($errors) == 0) {
        $stmt = $conn->prepare("UPDATE kategori SET kode_kategori = ?, nama_kategori = ?, deskripsi = ?, status = ? WHERE id_kategori = ?");
        $stmt->bind_param("ssssi", $kode_kategori, $nama_kategori, $deskripsi, $status, $id_kategori);

        if ($stmt->execute()) {
            $stmt->close();
            closeConnection();
            header("Location: index.php?success=" . urlencode("Data kategori berhasil diupdate"));
            exit();
        } else {
            $errors[] = "Data gagal diupdate";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h2>Edit Kategori Buku</h2>

    <?php if (count($errors) > 0): ?>
        <div class="alert alert-danger">
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header bg-warning">
            Form Edit Kategori
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Kode Kategori</label>
                    <input type="text" name="kode_kategori" class="form-control"
                           value="<?php echo htmlspecialchars($kode_kategori); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control"
                           value="<?php echo htmlspecialchars($nama_kategori); ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?php echo htmlspecialchars($deskripsi); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Aktif" <?php echo ($status == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Nonaktif" <?php echo ($status == 'Nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</div>
</body>
</html>

<?php
closeConnection();
?>