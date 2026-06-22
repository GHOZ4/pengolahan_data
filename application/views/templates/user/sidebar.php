<!-- Sidebar -->
<div class="sidebar">
    <?php $uri = $this->uri->segment(2); ?>
    <div class="sidebar-brand">
        <img src="<?= base_url('assets/img/image.png') ?>" alt="Pusbangkom Logo">
        <div class="sidebar-brand-text">
            <span>Pusbangkom</span>
            <small>User Panel</small>
        </div>
    </div>
    <ul>
        <li class="<?= ($uri == 'dashboard') ? 'active' : '' ?>">
            <a href="<?= base_url('user/dashboard') ?>"><span class="sidebar-icon icon-home"></span>Home</a>
        </li>

        <li class="<?= ($uri == 'peserta') ? 'active' : '' ?>">
            <a href="<?= base_url('user/peserta') ?>"><span class="sidebar-icon icon-users"></span>Peserta</a>
        </li>

        <li class="<?= ($uri == 'agenda') ? 'active' : '' ?>">
            <a href="<?= base_url('user/agenda') ?>"><span class="sidebar-icon icon-calendar"></span>Agenda</a>
        </li>

        <li class="<?= ($uri == 'laporan') ? 'active' : '' ?>">
            <a href="<?= base_url('user/laporan') ?>"><span class="sidebar-icon icon-file"></span>Laporan</a>
        </li>
    </ul>
</div>