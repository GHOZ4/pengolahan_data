<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="<?= base_url('assets/css/templates/header.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/templates/sidebar.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<div class="topbar">
    <div class="topbar-left">
        <h2><?= $title ?></h2>
    </div>

    <div class="topbar-right">
        <span class="topbar-icon"><i class="fa-solid fa-user"></i></span>
        <span class="user">
            <?= $this->session->userdata('username'); ?>
        </span>

        <a href="<?= base_url('auth/logout') ?>" class="btn-logout">
            Logout
        </a>
    </div>
</div>

<div class="container">