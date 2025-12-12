<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="style.css"> 
    
    <title>Daftar Mahasiswa Universitas Gunadarma</title>
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container d-flex justify-content-center align-items-center">
            <a class="navbar-brand" href="index.php">
                <span>SELAMAT DATANG DI </span><span class="fw-bold"> Gunadarma University</span>
            </a>
        </div>
    </nav>

    <div class="container my-5">
        <h2 class="text-center mb-4">Daftar Mahasiswa</h2>

        <?php
        // 1. Inisialisasi Koneksi
        require_once "koneksi.php";

        // 2. Logika Penghapusan Data (Delete)
        if (isset($_GET['id'])) {
            $id = htmlspecialchars($_GET['id']);
            $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                header("Location: index.php");
                exit; 
            } else {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Data Gagal dihapus. Error: ' . $stmt->error . '
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>';
            }
            $stmt->close();
        }
        ?>
        
        <a href="create.php" class="btn btn-primary mb-3" role="button">
            <i class="bi bi-plus-circle"></i> Tambah Data Baru
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%;">id</th>
                        <th>Npm</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Fakultas</th>
                        <th colspan='2' class="text-center" style="width: 15%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM mahasiswa ORDER BY id ASC";
                        $hasil = mysqli_query($conn, $sql);
                        $no = 0;

                    if (mysqli_num_rows($hasil) > 0) {
                        while ($data = mysqli_fetch_array($hasil)) {
                            $no++;
                            ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><?php echo htmlspecialchars($data["Npm"]); ?></td>
                                <td><?php echo htmlspecialchars($data["Nama"]); ?></td>
                                <td><?php echo htmlspecialchars($data["Alamat"]); ?></td>
                                <td><?php echo htmlspecialchars($data["Fakultas"]); ?></td>
                                <td class="text-center">
                                    <a href="update.php?id=<?php echo htmlspecialchars($data['id']); ?>" 
                                       class="btn btn-sm btn-warning">Edit</a>
                                </td>
                                <td class="text-center">
                                    <a href="index.php?id=<?php echo htmlspecialchars($data['id']); ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus data <?php echo htmlspecialchars($data['Nama']); ?>?');">Hapus</a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted">Belum ada data Mahasiswa.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>