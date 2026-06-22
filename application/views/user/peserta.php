<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">
    <div class="content">

        <div class="header-content">
            <button class="btn" onclick="exportExcel()">
                Export Excel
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
                <option value="pns">PNS</option>
                <option value="pppk">PPPK</option>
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
                    <th>Aksi</th>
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
                            <td><?= $p->status_pegawai; ?></td>
                            <td style="white-space:nowrap;">
                                <button class="btn-detail"
                                    title="Detail"
                                    onclick='showDetail(
                                        <?= json_encode($p->nip) ?>,
                                        <?= json_encode($p->nama_peserta) ?>,
                                        <?= json_encode($p->jabatan) ?>,
                                        <?= json_encode($p->eselon1) ?>,
                                        <?= json_encode($p->eselon2) ?>,
                                        <?= json_encode($p->unit) ?>,
                                        <?= json_encode($p->email) ?>,
                                        <?= json_encode($p->telepon) ?>,
                                        <?= json_encode($p->status_pegawai) ?>,
                                        <?= json_encode($p->pelatihan) ?>
                                    )'>
                                    <i class="fa fa-eye"></i>
                                </button>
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

        <div id="modalDetail" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>

                <h3>Detail Peserta</h3>

                <p><b>NIP</b> <span id="d_nip"></span></p>
                <p><b>Nama</b> <span id="d_nama"></span></p>
                <p><b>Jabatan</b> <span id="d_jabatan"></span></p>
                <p><b>Eselon 1</b> <span id="d_eselon1"></span></p>
                <p><b>Eselon 2</b> <span id="d_eselon2"></span></p>
                <p><b>Unit</b> <span id="d_unit"></span></p>
                <p><b>Email</b> <span id="d_email"></span></p>
                <p><b>Telepon</b> <span id="d_telepon"></span></p>
                <p><b>Status</b> <span id="d_status"></span></p>

                <br>

                <h4>Pelatihan yang Diikuti</h4>

                <div id="list_pelatihan">
                    <p>Tidak ada pelatihan</p>
                </div>
            </div>
        </div>
    </div>

</div>


<script>
    function showDetail(nip, nama, jabatan, es1, es2, unit, email, telp, status, pelatihan) {

        document.getElementById("d_nip").innerText = nip;
        document.getElementById("d_nama").innerText = nama;
        document.getElementById("d_jabatan").innerText = jabatan;
        document.getElementById("d_eselon1").innerText = es1;
        document.getElementById("d_eselon2").innerText = es2;
        document.getElementById("d_unit").innerText = unit;
        document.getElementById("d_email").innerText = email;
        document.getElementById("d_telepon").innerText = telp;
        document.getElementById("d_status").innerText = status;

        let container = document.getElementById("list_pelatihan");
        container.innerHTML = "";

        if (pelatihan.length > 0) {
            pelatihan.forEach(p => {
                container.innerHTML += `
                <p>${p.nama_kegiatan}</p>
            `;
            });
        } else {
            container.innerHTML = "<p>Tidak ada pelatihan</p>";
        }

        document.getElementById("modalDetail").style.display = "flex";
    }

    function closeModal() {
        document.getElementById("modalDetail").style.display = "none";
    }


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

    document.getElementById("searchInput").addEventListener("keyup", filterTable);
    document.getElementById("filterUnit").addEventListener("change", filterTable);
    document.getElementById("filterJabatan").addEventListener("change", filterTable);
    document.getElementById("filterEselon1").addEventListener("change", filterTable);
    document.getElementById("filterEselon2").addEventListener("change", filterTable);
    document.getElementById("filterStatus").addEventListener("change", filterTable);

    function exportExcel() {

        let unit = document.getElementById("filterUnit").value;
        let jabatan = document.getElementById("filterJabatan").value;
        let eselon1 = document.getElementById("filterEselon1").value;
        let eselon2 = document.getElementById("filterEselon2").value;
        let status = document.getElementById("filterStatus").value;
        let keyword = document.getElementById("searchInput").value;

        window.location.href =
            "<?= base_url('user/Peserta/export_excel?') ?>" +
            "unit=" + encodeURIComponent(unit) +
            "&jabatan=" + encodeURIComponent(jabatan) +
            "&eselon1=" + encodeURIComponent(eselon1) +
            "&eselon2=" + encodeURIComponent(eselon2) +
            "&status=" + encodeURIComponent(status) +
            "&keyword=" + encodeURIComponent(keyword);
    }
</script>