<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">
    <div class="content">

        <div class="header-content">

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
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Status</th>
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
                            <td><?= $p->email; ?></td>
                            <td><?= $p->telepon; ?></td>
                            <td><?= $p->status; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="15">Data peserta tidak tersedia</td>
                    </tr>
                <?php endif; ?>

            </tbody>
        </table>
       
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
            let statusCell = row.children[9].textContent.toLowerCase();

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