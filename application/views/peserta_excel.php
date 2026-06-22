<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Pendidikan</th>
            <th>Jabatan</th>
            <th>eselon 1</th>
            <th>eselon 2</th>
            <th>eselon 3</th>
            <th>Instansi</th>
            <th>Telepon</th>
            <th>Email</th>
            <th>Pelatihan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no=1; foreach($peserta as $p): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $p->nama; ?></td>
            <td><?= $p->nip; ?></td>
            <td><?= $p->pendidikan; ?></td>
            <td><?= $p->jabatan; ?></td>
            <td><?= $p->eselon1 ?></td>
            <td><?= $p->eselon2 ?></td>
            <td><?= $p->eselon3 ?></td>
            <td><?= $p->instansi; ?></td>
            <td><?= $p->telepon; ?></td>
            <td><?= $p->email; ?></td>
            <td><?= $p->pelatihan; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>