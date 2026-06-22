<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">
    <div class="content">

        <form method="post" action="<?= base_url('admin/Agenda/update_peserta'); ?>">

            <input type="hidden"
                name="id_pembelajaran"
                value="<?= $id_pembelajaran; ?>">

            <div class="header-content">
                <button type="submit" class="btn">
                    Simpan Peserta
                </button>
            </div>

            <div class="filter-box">

                <select id="filterUnit">
                    <option value="">SEMUA UNIT</option>
                    <?php foreach ($unit as $u): ?>
                        <option value="<?= strtolower($u->unit); ?>">
                            <?= $u->unit; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="filterJabatan">
                    <option value="">SEMUA JABATAN</option>
                    <?php foreach ($jabatan as $j): ?>
                        <option value="<?= strtolower($j->jabatan); ?>">
                            <?= $j->jabatan; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="filterEselon1">
                    <option value="">SEMUA ESELON 1</option>
                    <?php foreach ($eselon1 as $e1): ?>
                        <option value="<?= strtolower($e1->eselon1); ?>">
                            <?= $e1->eselon1; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="filterEselon2">
                    <option value="">SEMUA ESELON 2</option>
                    <?php foreach ($eselon2 as $e2): ?>
                        <option value="<?= strtolower($e2->eselon2); ?>">
                            <?= $e2->eselon2; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select id="filterStatus">
                    <option value="">SEMUA STATUS</option>
                    <?php foreach ($status as $s): ?>
                        <option value="<?= strtolower($s->status); ?>">
                            <?= $s->status; ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="text" id="searchInput" placeholder="Cari peserta..." class="search">

            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>Eselon 1</th>
                        <th>Eselon 2</th>
                        <th>Unit</th>
                        <th>Pelatihan Diikuti</th>
                        <th>Status</th>
                        <th>Pilih</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (!empty($peserta)) : ?>
                        <?php $no = 1;
                        foreach ($peserta as $p): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $p->nip; ?></td>
                                <td><?= $p->nama_peserta; ?></td>
                                <td><?= $p->jabatan; ?></td>
                                <td><?= $p->eselon1; ?></td>
                                <td><?= $p->eselon2; ?></td>
                                <td><?= $p->unit; ?></td>
                                <td class="pelatihan-list">

                                    <?php if (!empty($p->pelatihan)) : ?>

                                        <ul>

                                            <?php foreach ($p->pelatihan as $pl): ?>

                                                <li><?= $pl; ?></li>

                                            <?php endforeach; ?>

                                        </ul>

                                    <?php else : ?>

                                        -

                                    <?php endif; ?>

                                </td>
                                <td><?= $p->status; ?></td>
                                <td>
                                    <input type="checkbox"
                                        name="peserta[]"
                                        value="<?= $p->nip; ?>"
                                        <?= ($p->ikut == 1) ? 'checked' : ''; ?>>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="15">Data peserta tidak tersedia</td>
                        </tr>
                    <?php endif; ?>

                </tbody>
            </table>
        </form>
    </div>
</div>

<script>
    function resetNumber() {
        let rows = document.querySelectorAll("table tbody tr");
        let no = 1;

        rows.forEach(row => {
            if (row.style.display !== "none") {
                row.children[0].textContent = no++;
            }
        });
    }

    function filterTable() {
        let keyword = document.getElementById("searchInput").value.toLowerCase();
        let unit = document.getElementById("filterUnit").value;
        let jabatan = document.getElementById("filterJabatan").value;
        let eselon1 = document.getElementById("filterEselon1").value;
        let eselon2 = document.getElementById("filterEselon2").value;
        let status = document.getElementById("filterStatus").value;

        let rows = document.querySelectorAll("table tbody tr");

        rows.forEach(row => {
            let text = row.textContent.toLowerCase();

            // 🔥 sesuai urutan kolom kamu
            let jabatanCell = row.children[3].textContent.toLowerCase();
            let eselon1Cell = row.children[4].textContent.toLowerCase();
            let eselon2Cell = row.children[5].textContent.toLowerCase();
            let unitCell = row.children[6].textContent.toLowerCase();
            let statusCell = row.children[7].textContent.toLowerCase();

            let matchKeyword = text.includes(keyword);
            let matchUnit = unit === "" || unitCell.includes(unit);
            let matchJabatan = jabatan === "" || jabatanCell.includes(jabatan);
            let matchEselon1 = eselon1 === "" || eselon1Cell.includes(eselon1);
            let matchEselon2 = eselon2 === "" || eselon2Cell.includes(eselon2);
            let matchStatus = status === "" || statusCell.includes(status);

            if (matchKeyword && matchUnit && matchJabatan && matchEselon1 && matchEselon2 && matchStatus) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });

        resetNumber();
    }

    // 🔥 event semua filter
    document.getElementById("searchInput").addEventListener("keyup", filterTable);
    document.getElementById("filterUnit").addEventListener("change", filterTable);
    document.getElementById("filterJabatan").addEventListener("change", filterTable);
    document.getElementById("filterEselon1").addEventListener("change", filterTable);
    document.getElementById("filterEselon2").addEventListener("change", filterTable);
    document.getElementById("filterStatus").addEventListener("change", filterTable);
</script>