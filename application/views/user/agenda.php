<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">
<div class="main">

    <div class="content">

        <div class="header-content">
            <button class="btn" onclick="openModal()">
                + Tambah Agenda
            </button>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Jenis Pembelajaran</th>
                    <th>Metode Pelaksanaan</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Jp</th>
                    <th>Kuartal</th>
                    <th>Klaster</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($agenda as $a): ?>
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
                        <td style="white-space:nowrap;">

                            <button
                                class="btn-detail"
                                title="Detail"
                                onclick='showDetail(
                                    <?= json_encode($a->jenis_pembelajaran) ?>,
                                    <?= json_encode($a->metode_pelaksanaan) ?>,
                                    <?= json_encode($a->nama_kegiatan) ?>,
                                    <?= json_encode($a->tanggal_mulai) ?>,
                                    <?= json_encode($a->tanggal_selesai) ?>,
                                    <?= json_encode($a->jp) ?>,
                                    <?= json_encode($a->kuartal) ?>,
                                    <?= json_encode($a->klaster) ?>
                                )'>

                                <i class="fa fa-eye"></i>
                            </button>

                            <button
                                class="btn-peserta"
                                title="Lihat Peserta"
                                onclick="window.location.href='<?= base_url('user/agenda/lihat_peserta/' . $a->id_pembelajaran); ?>'">

                                <i class="fa fa-users"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>


    </div>

</div>

<div id="modalAgenda" class="modal">

    <div class="modal-content">

        <span class="close" onclick="closeTambah()">&times;</span>

        <h3>Tambah Agenda</h3>

        <form action="<?= base_url('user/Agenda/tambah') ?>" method="post">

            <select name="jenis" required>
                <option value="">Pilih Jenis</option>

                <?php foreach ($jenis as $j): ?>
                    <option value="<?= $j->id_jenis_pembelajaran ?>">
                        <?= $j->jenis_pembelajaran ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="metode" required>
                <option value="">Pilih Metode</option>

                <?php foreach ($metode as $m): ?>
                    <option value="<?= $m->id_metode_pelaksanaan ?>">
                        <?= $m->metode_pelaksanaan ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input
                type="text"
                name="nama"
                placeholder="Nama Kegiatan"
                required>

            <input
                type="date"
                name="tgl_mulai"
                required>

            <input
                type="date"
                name="tgl_selesai"
                required>

            <input
                type="number"
                name="jp"
                placeholder="Jumlah JP">

            <select name="kuartal" required>
                <option value="">Pilih Kuartal</option>
                <option value="Q1">Q1</option>
                <option value="Q2">Q2</option>
                <option value="Q3">Q3</option>
                <option value="Q4">Q4</option>
            </select>

            <input
                type="text"
                name="klaster"
                placeholder="Klaster">

            <button type="submit" class="btn">
                Simpan
            </button>

        </form>

    </div>

</div>

<div id="modalDetail" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">&times;</span>

        <h3>Detail Agenda</h3>

        <p><b>Jenis Pembelajaran :</b> <span id="d_jenis"></span></p>
        <p><b>Metode :</b> <span id="d_metode"></span></p>
        <p><b>Nama Kegiatan :</b> <span id="d_nama"></span></p>
        <p><b>Tanggal Mulai :</b> <span id="d_mulai"></span></p>
        <p><b>Tanggal Selesai :</b> <span id="d_selesai"></span></p>
        <p><b>JP :</b> <span id="d_jp"></span></p>
        <p><b>Kuartal :</b> <span id="d_kuartal"></span></p>
        <p><b>Klaster :</b> <span id="d_klaster"></span></p>

    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modalAgenda').style.display = 'flex';
    }

    function closeTambah() {
        document.getElementById('modalAgenda').style.display = 'none';
    }

    window.onclick = function(e) {

        let modal = document.getElementById('modalAgenda');

        if (e.target == modal) {
            closeTambah();
        }
    }

    function showDetail(
        jenis,
        metode,
        nama,
        mulai,
        selesai,
        jp,
        kuartal,
        klaster
    ) {

        document.getElementById("d_jenis").innerText = jenis;
        document.getElementById("d_metode").innerText = metode;
        document.getElementById("d_nama").innerText = nama;
        document.getElementById("d_mulai").innerText = mulai;
        document.getElementById("d_selesai").innerText = selesai;
        document.getElementById("d_jp").innerText = jp;
        document.getElementById("d_kuartal").innerText = kuartal;
        document.getElementById("d_klaster").innerText = klaster;

        document.getElementById("modalDetail").style.display = "flex";
    }

    function closeModal() {
        document.getElementById("modalDetail").style.display = "none";
    }
</script>