<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<section class="content-header">
    <div class="container-fluid">
        <h1>Profil Mahasiswa</h1>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Identitas Mahasiswa</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th style="width: 200px;">Nama Lengkap</th>
                        <td><?= esc($nama) ?></td>
                    </tr>
                    <tr>
                        <th>NIM</th>
                        <td><?= esc($nim) ?></td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td><?= esc($kelas) ?></td>
                    </tr>
                    <tr>
                        <th>Program Studi</th>
                        <td><?= esc($prodi) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>