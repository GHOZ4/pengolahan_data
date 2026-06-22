<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">

    <div class="content">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Pembelajaran</th>
                    <th>Metode</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>JP</th>
                    <th>Kuartal</th>
                    <th>Klaster</th>
                    <th>Peneylenggara</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach ($laporan as $a): ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $a->jenis_pembelajaran; ?></td>

                        <td><?= $a->metode_pelaksanaan; ?></td>

                        <td><?= $a->nama_kegiatan; ?></td>

                        <td><?= date('d F Y', strtotime($a->tanggal_mulai)); ?></td>
                        <td><?= date('d F Y', strtotime($a->tanggal_selesai)); ?></td>

                        <td><?= $a->jp; ?></td>

                        <td><?= $a->kuartal; ?></td>

                        <td><?= $a->klaster; ?></td>
                        
                        <td><?= $a->nama_penyelenggara ?></td>

                        <td>

                            <button
                                class="btn-detail"
                                title="Detail Laporan"
                                onclick="window.location.href='<?= base_url('admin/laporan/lihat_laporan/' . $a->id_pembelajaran); ?>'">

                                <i class="fa fa-eye"></i>

                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>
        </table>

    </div>

</div>