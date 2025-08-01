<?= $this->extend('superadmin/layout/template') ?>

<?= $this->section('content') ?>

        <div class="container-fluid px-4">
            <h1 class="mt-4">Edit Pengajuan</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="<?= base_url('superadmin/home') ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('superadmin/pengajuan') ?>">Master Data Pengajuan</a></li>
                <li class="breadcrumb-item active">Edit Pengajuan</li>
            </ol>

            <!-- Menampilkan pesan sukses atau error -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('superadmin/pengajuan/update/' . $pengajuan['id']) ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="jenis_name">Jenis Pengajuan</label>
                    <select name="jenis_name" class="form-control" required>
                        <option value="Permohonan" <?= old('jenis_name', $pengajuan['jenis_name']) == 'Permohonan' ? 'selected' : ''; ?>>Permohonan</option>
                        <option value="Gangguan" <?= old('jenis_name', $pengajuan['jenis_name']) == 'Gangguan' ? 'selected' : ''; ?>>Gangguan</option>
                    </select>
                    <?php if (isset($validation) && $validation->hasError('jenis_name')): ?>
                        <div class="text-danger"><?= $validation->getError('jenis_name') ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-group mb-3">
                    <label for="judul">Judul Pengajuan</label>
                    <input type="text" name="judul" class="form-control" value=" <?= old('judul', $pengajuan['judul']) ?> " required>
                    <?php if (isset($validation) && $validation->hasError('judul')): ?>
                        <div class="text-danger"><?= $validation->getError('judul') ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-success">Edit</button>
            </form>
        </div>
 
<br><br>

<?= $this->endSection() ?>
