<link rel="stylesheet" href="<?= base_url('assets/css/tabel.css') ?>">

<div class="main">

    <div class="content">

        <div class="header-content">

            <button onclick="exportPdf()" class="btn">
                Cetak PDF
            </button>

        </div>

        <div class="filter-box">

            <select id="filterKegiatan">

                <option value="">
                    SEMUA PENGEMBANGAN KOMPETENSI
                </option>

                <?php
                $kegiatan_unik = [];

                foreach ($laporan as $l):

                    if (!in_array($l->nama_kegiatan, $kegiatan_unik)):

                        $kegiatan_unik[] = $l->nama_kegiatan;
                ?>

                        <option value="<?= strtolower($l->nama_kegiatan); ?>">

                            <?= $l->nama_kegiatan; ?>

                        </option>

                <?php
                    endif;

                endforeach;
                ?>

            </select>

            <select id="filterStatus">

                <option value="">
                    SEMUA STATUS
                </option>

                <?php
                $status_unik = [];

                foreach ($laporan as $l):

                    if (!in_array($l->status, $status_unik)):

                        $status_unik[] = $l->status;
                ?>

                        <option value="<?= strtolower($l->status); ?>">

                            <?= $l->status; ?>

                        </option>

                <?php
                    endif;

                endforeach;
                ?>

            </select>

            <select id="filterUnit">

                <option value="">SEMUA UNIT</option>

                <?php
                $unit_unik = [];

                foreach ($laporan as $l):

                    if (!in_array($l->unit, $unit_unik)):

                        $unit_unik[] = $l->unit;
                ?>

                        <option value="<?= strtolower($l->unit); ?>">

                            <?= $l->unit; ?>

                        </option>

                <?php
                    endif;

                endforeach;
                ?>

            </select>

            <input
                type="text"
                id="searchInput"
                placeholder="Cari peserta..."
                class="search">

        </div>

        <table>

            <thead>

                <tr>
                    <th>No</th>
                    <th>Nama Peserta</th>
                    <th>NIP</th>
                    <th>Status Pegawai</th>
                    <th>Unit</th>
                    <th>Pengembangan Kompetensi</th>
                    <th>JP</th>
                    <th>Nilai Akhir</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($laporan as $l): ?>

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

            </tbody>

        </table>

    </div>

</div>

<script>
    function resetNumber() {

        let rows =
            document.querySelectorAll("table tbody tr");

        let no = 1;

        rows.forEach(row => {

            if (row.style.display !== "none") {

                row.children[0].textContent = no++;
            }
        });
    }

    function filterTable() {

        let keyword =
            document.getElementById("searchInput")
            .value
            .toLowerCase();

        let status =
            document.getElementById("filterStatus")
            .value;

        let kegiatan =
            document.getElementById("filterKegiatan")
            .value;

        let unit =
            document.getElementById("filterUnit")
            .value;

        let rows =
            document.querySelectorAll("table tbody tr");

        rows.forEach(row => {

            let text =
                row.textContent.toLowerCase();

            let kegiatanCell =
                row.children[5]
                .textContent
                .toLowerCase();

            let statusCell =
                row.children[3]
                .textContent
                .toLowerCase();

            let unitCell =
                row.children[4]
                .textContent
                .toLowerCase();

            let matchKeyword =
                text.includes(keyword);

            let matchStatus =
                status === "" ||
                statusCell.includes(status);

            let matchKegiatan =
                kegiatan === "" ||
                kegiatanCell.includes(kegiatan);

            let matchUnit =
                unit === "" ||
                unitCell.includes(unit);

            if (
                matchKeyword &&
                matchKegiatan &&
                matchStatus &&
                matchUnit
            ) {

                row.style.display = "";

            } else {

                row.style.display = "none";
            }
        });

        resetNumber();
    }

    document
        .getElementById("searchInput")
        .addEventListener("keyup", filterTable);

    document
        .getElementById("filterStatus")
        .addEventListener("change", filterTable);

    document
        .getElementById("filterKegiatan")
        .addEventListener("change", filterTable);

    document
        .getElementById("filterUnit")
        .addEventListener("change", filterTable);

    function exportPdf() {

        let kegiatan =
            document.getElementById("filterKegiatan").value;

        let status =
            document.getElementById("filterStatus").value;

        let unit =
            document.getElementById("filterUnit").value;

        let keyword =
            document.getElementById("searchInput").value;

        window.location.href =
            "<?= base_url('user/Laporan/export_pdf?') ?>" +
            "kegiatan=" + encodeURIComponent(kegiatan) +
            "&status=" + encodeURIComponent(status) +
            "&unit=" + encodeURIComponent(unit) +
            "&keyword=" + encodeURIComponent(keyword);
    }
</script>