<h3 style="text-align:center">
    LAPORAN PELATIHAN
</h3>

<table border="1" width="100%" cellspacing="0" cellpadding="5">
    <tr>
        <th>No</th>
        <th>Nama Peserta</th>
        <th>NIP</th>
        <th>Status</th>
        <th>Unit</th>
        <th>Kegiatan</th>
        <th>JP</th>
        <th>Nilai</th>
    </tr>

    <?php $no=1; foreach($laporan as $l): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $l->nama_peserta; ?></td>
        <td><?= $l->nip; ?></td>
        <td><?= $l->status; ?></td>
        <td><?= $l->unit; ?></td>
        <td><?= $l->nama_kegiatan; ?></td>
        <td><?= $l->jp; ?></td>
        <td><?= $l->nilai_akhir; ?></td>
    </tr>
    <?php endforeach; ?>
</table>