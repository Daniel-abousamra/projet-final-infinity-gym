<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - Infinity Gym</title>
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
</head>
<body>
<header class="header">
    <div class="container nav">
        <a class="logo" href="<?= url('home') ?>">Infinity<span>Gym</span></a>
        <nav>
            <a<?= navActive('home') ?> href="<?= url('home') ?>">Home</a>
            <a<?= navActive('about') ?> href="<?= url('about') ?>">About</a>
            <a<?= navActive('classes') ?> href="<?= url('classes') ?>">Classes</a>
            <a<?= navActive('coaches') ?> href="<?= url('coaches') ?>">Coaches</a>
            <a<?= navActive('pricing') ?> href="<?= url('pricing') ?>">Pricing</a>
            <a<?= navActive('contact') ?> href="<?= url('contact') ?>">Contact</a>
            <?php if (isLoggedIn()): ?>
                <a<?= navActive('dashboard') ?> href="<?= url('dashboard') ?>">Dashboard</a>
                <a class="btn small" href="<?= url('logout') ?>">Logout</a>
            <?php else: ?>
                <a<?= navActive('login') ?> href="<?= url('login') ?>">Login</a>
                <a class="btn small<?= currentPage() === 'register' ? ' active-join' : '' ?>" href="<?= url('register') ?>">Join Now</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
