<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($buku['judul']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/perpustakaan">Perpustakaan</a></li>
                <li class="breadcrumb-item active"><?php echo e($buku['judul']); ?></li>
            </ol>
        </nav>
        
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0"><?php echo e($buku['judul']); ?></h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">ID Buku</th>
                                <td>: <?php echo e($buku['id']); ?></td>
                            </tr>
                            <tr>
                                <th>Judul</th>
                                <td>: <?php echo e($buku['judul']); ?></td>
                            </tr>
                            <tr>
                                <th>Pengarang</th>
                                <td>: <?php echo e($buku['pengarang']); ?></td>
                            </tr>
                            <tr>
                                <th>Penerbit</th>
                                <td>: <?php echo e($buku['penerbit']); ?></td>
                            </tr>
                            <tr>
                                <th>Tahun Terbit</th>
                                <td>: <?php echo e($buku['tahun']); ?></td>
                            </tr>
                            <tr>
                                <th>Harga</th>
                                <td>: Rp <?php echo e(number_format($buku['harga'], 0, ',', '.')); ?></td>
                            </tr>
                            <tr>
                                <th>Stok</th>
                                <td>: 
                                    <?php if($buku['stok'] > 0): ?>
                                        <span class="badge bg-success"><?php echo e($buku['stok']); ?> tersedia</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Habis</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </table>
                        
                        <hr>
                        
                        <h5>Deskripsi:</h5>
                        <p><?php echo e($buku['deskripsi']); ?></p>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h4 class="text-primary">Rp <?php echo e(number_format($buku['harga'], 0, ',', '.')); ?></h4>
                                
                                <?php if($buku['stok'] > 0): ?>
                                    <button class="btn btn-success btn-lg w-100 mt-3">
                                        <i class="bi bi-cart-plus"></i> Pinjam Buku
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-lg w-100 mt-3" disabled>
                                        Stok Habis
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="/perpustakaan" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Buku
            </a>
        </div>
    </div>
</body>
</html><?php /**PATH C:\xampp 8.2\htdocs\perpustakaan\resources\views/perpustakaan/show.blade.php ENDPATH**/ ?>