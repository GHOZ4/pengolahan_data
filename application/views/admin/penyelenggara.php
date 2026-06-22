<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">
    <div class="content">

        <div class="header-content">
            <button class="btn" onclick="openTambah()">
                + Tambah Penyelenggara
            </button>
        </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Penyelenggara</th>
                            <th>Username</th>
                            <th>Jumlah Kegiatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($penyelenggara)) : ?>
                            <?php $no = 1; ?>

                            <?php foreach ($penyelenggara as $p): ?>

                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td><?= $p->penyelenggara; ?></td>

                                    <td><?= $p->username; ?></td>

                                    <td><?= $p->jumlah_kegiatan; ?></td>

                                    <td style="white-space:nowrap;" class="aksi">

                                        <!-- LIHAT PESERTA -->
                                        <button
                                            class="btn-detail"
                                            title="Lihat Peserta"
                                            onclick="window.location.href='<?= base_url('admin/Penyelenggara/lihat_peserta?id_user=' . $p->id_user); ?>'">

                                            <i class="fa fa-eye"></i>
                                        </button>

                                        <!-- EDIT -->
                                        <button
                                            class="edit"
                                            title="Edit"
                                            onclick='openEdit(<?= json_encode($p) ?>)'>

                                            <i class="fa fa-pen"></i>
                                        </button>

                                        <!-- HAPUS -->
                                        <button
                                            class="hapus"
                                            title="Hapus"
                                            onclick="hapus('<?= $p->id_user ?>')">

                                            <i class="fa fa-trash"></i>
                                        </button>

                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="5">
                                    Data tidak tersedia
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

    </div>
</div>

<!-- MODAL -->
<div id="modalPenyelenggara" class="modal">

    <div class="modal-content">

        <span class="close" onclick="closeModal()">
            &times;
        </span>

        <h3 id="modalTitle"></h3>

        <form id="formPenyelenggara" method="post">

            <input type="hidden" name="id_user" id="id_user">

            <input
                type="text"
                name="penyelenggara"
                id="penyelenggara"
                placeholder="Nama Penyelenggara"
                required>

            <input
                type="text"
                name="username"
                id="username"
                placeholder="Username"
                required>

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Password">

            <button type="submit" class="btn" id="btnSubmit">
                Simpan
            </button>

        </form>

    </div>
</div>

<script>
    const modal = document.getElementById('modalPenyelenggara');

    const form = document.getElementById('formPenyelenggara');

    const modalTitle = document.getElementById('modalTitle');

    const btnSubmit = document.getElementById('btnSubmit');

    const idField = document.getElementById('id_user');

    const penyelenggaraField =
        document.getElementById('penyelenggara');

    const usernameField =
        document.getElementById('username');

    const passwordField =
        document.getElementById('password');

    // TAMBAH
    function openTambah() {

        form.reset();

        modalTitle.innerText =
            'Tambah Penyelenggara';

        btnSubmit.innerText =
            'Simpan';

        form.action =
            "<?= base_url('admin/Penyelenggara/tambah') ?>";

        modal.style.display = 'flex';
    }

    // EDIT
    function openEdit(data) {

        form.reset();

        modalTitle.innerText =
            'Edit Penyelenggara';

        btnSubmit.innerText =
            'Update';

        form.action =
            "<?= base_url('admin/Penyelenggara/update') ?>";

        idField.value =
            data.id_user;

        penyelenggaraField.value =
            data.penyelenggara;

        usernameField.value =
            data.username;

        modal.style.display = 'flex';
    }

    // CLOSE
    function closeModal() {
        modal.style.display = 'none';
    }

    // KLIK LUAR MODAL
    window.onclick = function(e) {

        if (e.target == modal) {
            closeModal();
        }
    }

    // HAPUS
    function hapus(id) {

        if (confirm('Yakin hapus penyelenggara ini?')) {

            window.location.href =
                "<?= base_url('admin/Penyelenggara/delete/') ?>" + id;
        }
    }
</script>