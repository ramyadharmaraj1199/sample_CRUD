<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Sample App</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <a class="navbar-brand" href="<?= site_url('dashboard') ?>">Sample App</a>
  <div class="collapse navbar-collapse">
    <ul class="navbar-nav ml-auto">
      <?php if($this->session->userdata('logged_in')): ?>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('dashboard') ?>">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/logout') ?>">Logout</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/signin') ?>">Sign In</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= site_url('auth/signup') ?>">Sign Up</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
<div class="container mt-4">
<?php if($this->session->flashdata('success')): ?>
  <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>
<?php if($this->session->flashdata('error')): ?>
  <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>
