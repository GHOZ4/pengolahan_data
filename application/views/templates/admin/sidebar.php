<div class="sidebar">
    <?php $uri = $this->uri->segment(2); ?>
    <div class="sidebar-brand">
        <img src="<?= base_url('assets/img/image.png') ?>" alt="Pusbangkom Logo">
        <div class="sidebar-brand-text">
            <span>Pusbangkom</span>
            <small>Admin Panel</small>
        </div>
    </div>
    <ul>
        <li class="<?= ($uri == 'dashboard') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/dashboard') ?>"><span class="sidebar-icon icon-home"></span>Home</a>
        </li>

        <li class="<?= ($uri == 'peserta') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/peserta') ?>"><span class="sidebar-icon icon-users"></span>Peserta</a>
        </li>

        <li class="<?= ($uri == 'penyelenggara') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/penyelenggara') ?>"><span class="sidebar-icon icon-building"></span>Penyelenggara</a>
        </li>

        <li class="<?= ($uri == 'agenda') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/agenda') ?>"><span class="sidebar-icon icon-calendar"></span>Agenda</a>
        </li>

        <li class="<?= ($uri == 'laporan') ? 'active' : '' ?>">
            <a href="<?= base_url('admin/laporan') ?>"><span class="sidebar-icon icon-file"></span>Laporan</a>
        </li>
    </ul>
</div>