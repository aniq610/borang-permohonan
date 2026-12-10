<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Bangun Awal Di Hari Cuti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <!-- Kanan atas: 3 button sahaja (Session, Cookies & MySQL) -->
            <div class="d-flex justify-content-end mb-3">
                <div class="btn-group" role="group">
                    <a href="index.php?sumber=session" class="btn <?php echo ($sumber === 'session') ? 'btn-primary' : 'btn-outline-primary'; ?>">Session</a>
                    <a href="index.php?sumber=cookies" class="btn <?php echo ($sumber === 'cookies') ? 'btn-primary' : 'btn-outline-primary'; ?>">Cookies</a>
                    <a href="index.php?sumber=mysql" class="btn <?php echo ($sumber === 'mysql') ? 'btn-primary' : 'btn-outline-primary'; ?>">MySQL</a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <!-- Tajuk borang -->
                    <h3 class="card-title mb-4">Borang Permohonan Bangun Awal Di Hari Cuti</h3>

                    <!-- Butiran permohonan yang perlu diisi -->
                    <form action="proses.php" method="POST" novalidate>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Penuh <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>" id="nama" name="nama" value="<?php echo htmlspecialchars($data['nama'] ?? ''); ?>">
                            <?php if (isset($errors['nama'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['nama']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="no_ic" class="form-label">Nombor Kad Pengenalan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php echo isset($errors['no_ic']) ? 'is-invalid' : ''; ?>" id="no_ic" name="no_ic" value="<?php echo htmlspecialchars($data['no_ic'] ?? ''); ?>">
                            <?php if (isset($errors['no_ic'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['no_ic']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="emel" class="form-label">Alamat E-mel <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php echo isset($errors['emel']) ? 'is-invalid' : ''; ?>" id="emel" name="emel" value="<?php echo htmlspecialchars($data['emel'] ?? ''); ?>">
                            <?php if (isset($errors['emel'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['emel']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="tarikh" class="form-label">Tarikh Cuti <span class="text-danger">*</span></label>
                            <input type="date" class="form-control <?php echo isset($errors['tarikh']) ? 'is-invalid' : ''; ?>" id="tarikh" name="tarikh" value="<?php echo htmlspecialchars($data['tarikh'] ?? ''); ?>">
                            <?php if (isset($errors['tarikh'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['tarikh']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="masa" class="form-label">Masa Sasaran Bangun <span class="text-danger">*</span></label>
                            <input type="time" class="form-control <?php echo isset($errors['masa']) ? 'is-invalid' : ''; ?>" id="masa" name="masa" value="<?php echo htmlspecialchars($data['masa'] ?? ''); ?>">
                            <?php if (isset($errors['masa'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['masa']; ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-4">
                            <label for="sebab" class="form-label">Sebab Bangun Awal <span class="text-danger">*</span></label>
                            <textarea class="form-control <?php echo isset($errors['sebab']) ? 'is-invalid' : ''; ?>" id="sebab" name="sebab" rows="3"><?php echo htmlspecialchars($data['sebab'] ?? ''); ?></textarea>
                            <?php if (isset($errors['sebab'])): ?>
                                <div class="text-danger small mt-1"><?php echo $errors['sebab']; ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Akhir sekali button Submit -->
                        <button type="submit" class="btn btn-primary w-100">Submit</button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>