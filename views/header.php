<?php
// If $base_url isn't set by the page, default it here
$base_url = $base_url ?? '/PHPAssignment/SportsPro2';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SportsPro Technical Support</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-secondary">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-black bg-warning fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= $base_url ?>/index.php">
            SportsPro Technical Support
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base_url ?>/index.php">Home</a>
                    <a class="nav-link" href="<?= $base_url ?>/login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">

