<?php
require_once "koneksi.php";

// Fungsi sanitasi
function input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $npm = input($_POST["npm"]);
    $nama = input($_POST["nama"]);
    $alamat = input($_POST["alamat"]);
    $fakultas = input($_POST["fakultas"]);

    // Pakai $conn, bukan $kon
    $stmt = $conn->prepare("INSERT INTO mahasiswa (npm, nama, alamat, fakultas) VALUES (?, ?, ?, ?)");


    // Jumlah parameter ada 4 → "ssss"
    $stmt->bind_param("ssss", $npm, $nama, $alamat, $fakultas);

    if ($stmt->execute()) {
        header("Location:index.php?status=insert_sukses");
        exit;
    } else {
        $pesan_error = "Gagal menyimpan data: " . $stmt->error;
    }
    $stmt->close();
}

// biar ga undefined
$pesan_error = $pesan_error ?? '';
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <title>Daftar Mahasiswa Universitas Gunadarma</title>
</head>
<body class="bg-create"> 
    <div class="container py-5">
        
        <div class="mx-auto p-4" style="max-width: 650px;">
            <h2 class="text-primary border-bottom pb-2 mb-4 text-center">
                <i class="bi bi-person-plus"></i> Form Input Mahasiswa Baru
            </h2>
            
            <?php 
            // Menampilkan pesan error jika ada
            if (!empty($pesan_error)) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Gagal!</strong> ' . $pesan_error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                
                <div class="mb-3">
                    <label for="npm" class="form-label fw-bold">NPM:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" id="npm" name="npm" class="form-control" placeholder="Masukkan Npm" required />
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="" class="form-label fw-bold">Nama:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan Nama" required/>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="jurusan" class="form-label fw-bold">Alamat:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-journal-text"></i></span>
                        <input type="text" id="alamat" name="alamat" class="form-control" placeholder="Masukkan Alamat" required/>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="fakultas" class="form-label fw-bold">Fakultas:</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-journal-text"></i></span>
                        <input type="text" id="fakultas" name="fakultas" class="form-control" placeholder="Masukkan Nama Fakultas" required/>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3">
                    <a href="index.php" class="btn btn-secondary me-md-2" type="button">
                        <i class="bi bi-arrow-left-circle"></i> Kembali
                    </a>
                    <button type="submit" name="submit" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Submit Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>