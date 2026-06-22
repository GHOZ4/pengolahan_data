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
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>JP</th>
                    <th>Kuartal</th>
                    <th>Klaster</th>
                    <th>Penyelenggara</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($agenda as $a): ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $a->jenis_pembelajaran ?></td>
                        <td><?= $a->metode_pelaksanaan ?></td>
                        <td><?= $a->nama_kegiatan ?></td>
                        <td><?= date('d F Y', strtotime($a->tanggal_mulai)); ?></td>
                        <td><?= date('d F Y', strtotime($a->tanggal_selesai)); ?></td>
                        <td><?= $a->jp ?></td>
                        <td><?= $a->kuartal ?></td>
                        <td><?= $a->klaster ?></td>
                        <td><?= $a->nama_penyelenggara ?></td>

                        <td style="white-space:nowrap;" class="aksi">

                            <button
                                class="tambahpeserta"
                                onclick="window.location.href='<?= base_url('admin/Agenda/pilih_peserta/' . $a->id_pembelajaran) ?>'">

                                <i class="fa fa-plus"></i>
                            </button>

                            <button
                                class="edit"
                                onclick='openModal(<?= json_encode($a) ?>)'>

                                <i class="fa fa-pen"></i>
                            </button>

                            <button
                                class="hapus"
                                onclick="hapus('<?= $a->id_pembelajaran ?>')">

                                <i class="fa fa-trash"></i>
                            </button>

                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<!-- MODAL -->
<div id="modalAgenda" class="modal">

    <div class="modal-content">

        <span class="close" onclick="closeModal()">
            &times;
        </span>

        <h3 id="modalTitle"></h3>

        <form id="formAgenda" method="post">

            <input type="hidden" name="id" id="id">

            <select name="jenis" id="jenis" required>

                <option value="">Pilih Jenis</option>

                <?php foreach ($jenis as $j): ?>
                    <option value="<?= $j->id_jenis_pembelajaran ?>">
                        <?= $j->jenis_pembelajaran ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <select name="metode" id="metode" required>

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
                id="nama"
                placeholder="Nama Kegiatan"
                required>

            <input
                type="date"
                name="tgl_mulai"
                id="tgl_mulai"
                required>

            <input
                type="date"
                name="tgl_selesai"
                id="tgl_selesai"
                required>

            <input
                type="number"
                name="jp"
                id="jp"
                placeholder="Jumlah JP">

            <select name="kuartal" id="kuartal" required>

                <option value="">Pilih Kuartal</option>

                <option value="Q1">Q1</option>
                <option value="Q2">Q2</option>
                <option value="Q3">Q3</option>
                <option value="Q4">Q4</option>

            </select>

            <input
                type="text"
                name="klaster"
                id="klaster"
                placeholder="Klaster">

            <select
                name="penyelenggara"
                id="penyelenggara"
                required>

                <option value="">Pilih Penyelenggara</option>

                <?php foreach ($penyelenggara as $p): ?>

                    <option value="<?= $p->id_user ?>">
                        <?= $p->penyelenggara ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn" id="btnSubmit">
                Simpan
            </button>

        </form>

    </div>
</div>

<script>
    const modal = document.getElementById('modalAgenda');
    const form = document.getElementById('formAgenda');

    const modalTitle = document.getElementById('modalTitle');
    const btnSubmit = document.getElementById('btnSubmit');

    const idField = document.getElementById('id');
    const jenisField = document.getElementById('jenis');
    const metodeField = document.getElementById('metode');
    const namaField = document.getElementById('nama');
    const mulaiField = document.getElementById('tgl_mulai');
    const selesaiField = document.getElementById('tgl_selesai');
    const jpField = document.getElementById('jp');
    const kuartalField = document.getElementById('kuartal');
    const klasterField = document.getElementById('klaster');
    const penyelenggaraField = document.getElementById('penyelenggara');

    function openModal(data = null) {
        form.reset();

        idField.value = '';

        // EDIT
        if (data) {
            modalTitle.innerText = 'Edit Agenda';
            btnSubmit.innerText = 'Update';

            form.action =
                "<?= base_url('admin/Agenda/update') ?>";

            idField.value = data.id_pembelajaran;

            jenisField.value =
                data.id_jenis_pembelajaran;

            metodeField.value =
                data.id_metode_pelaksanaan;

            namaField.value =
                data.nama_kegiatan;

            mulaiField.value =
                data.tanggal_mulai.substring(0, 10);

            selesaiField.value =
                data.tanggal_selesai.substring(0, 10);

            jpField.value = data.jp;

            kuartalField.value =
                data.kuartal;

            klasterField.value =
                data.klaster;

            penyelenggaraField.value =
                String(data.penyelenggara);
        }

        // TAMBAH
        else {
            modalTitle.innerText = 'Tambah Agenda';
            btnSubmit.innerText = 'Simpan';

            form.action =
                "<?= base_url('admin/Agenda/tambah') ?>";
        }

        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    window.onclick = function(e) {
        if (e.target == modal) {
            closeModal();
        }
    }

    function hapus(id) {
        if (confirm('Yakin hapus agenda ini?')) {
            window.location.href =
                "<?= base_url('admin/Agenda/delete/') ?>" + id;
        }
    }
</script>