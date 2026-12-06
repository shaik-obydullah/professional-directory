<?php
/** @var array<string, mixed>|null $currentUser */
$displayName = trim((string) ($currentUser['first_name'] ?? '') . ' ' . (string) ($currentUser['last_name'] ?? ''));
$avatar = ! empty($currentUser['profile_picture'])
    ? base_url('media_library/user_images/' . $currentUser['profile_picture'])
    : base_url('assets/design/images/db-profile.jpg');
$headerCity   = is_string($city ?? null) ? $city : '';
$headerResume = is_string($resume ?? null) ? $resume : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Proffbd') ?></title>
    <link rel="shortcut icon" href="<?= base_url('assets/design/images/fav.ico') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Poppins%7CQuicksand:500,700" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/design/css/font-awesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/design/css/materialize.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/design/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/design/css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/design/css/responsive.css') ?>">
    <style>
        .flash-wrap { position: relative; z-index: 20; padding-top: 14px; }
        .profile-avatar { width: 100%; max-width: 240px; border-radius: 8px; object-fit: cover; }
        .pro-pic-sm { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; }
        .section-head { margin: 0 0 22px; }
        .section-head h3 { margin: 0 0 6px; font-size: 24px; }
        .section-head p { color: #777; margin: 0; }
        .empty-state { padding: 28px; text-align: center; color: #777; background: #fafafa; border: 1px dashed #ddd; border-radius: 6px; }
        .dashboard-main { min-height: 560px; }
        .table-actions form { display: inline; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; background: #eef3f8; color: #29527a; font-size: 12px; }
        .cv-section { margin-bottom: 22px; }
        .cv-section h4 { border-bottom: 1px solid #ddd; padding-bottom: 6px; }
    </style>
</head>
<body>
<div id="preloader"><div id="status">&nbsp;</div></div>

<header>
    <section id="myID" class="bottomMenu dir-il-top-fix">
        <div class="container top-search-main">
            <div class="row">
                <div class="ts-menu">
                    <div class="ts-menu-1">
                        <a href="<?= site_url('/') ?>"><img src="<?= base_url('assets/design/images/logo.png') ?>" alt="Proffbd"></a>
                    </div>
                    <div class="ts-menu-3">
                        <form class="tourz-search-form tourz-top-search-form" method="get" action="<?= site_url('search') ?>">
                            <div class="input-field">
                                <input type="text" name="city" id="top-select-city" class="autocomplete" value="<?= esc($headerCity) ?>" placeholder="Enter city">
                                <label for="top-select-city">Enter city</label>
                            </div>
                            <div class="input-field">
                                <input type="text" name="resume" id="top-select-search" class="autocomplete" value="<?= esc($headerResume) ?>" placeholder="Job title or category">
                                <label for="top-select-search" class="search-hotel-type">Job title or category</label>
                            </div>
                            <div class="input-field">
                                <input type="submit" value="" class="waves-effect waves-light tourz-top-sear-btn">
                            </div>
                        </form>
                    </div>
                    <div class="ts-menu-4">
                        <div class="v3-top-ri">
                            <ul>
                                <?php if ($currentUser): ?>
                                    <li>
                                        <a href="<?= site_url('dashboard') ?>" class="v3-menu-sign">
                                            <img src="<?= esc($avatar, 'attr') ?>" class="pro-pic-sm" alt="">
                                            <?= esc($displayName !== '' ? $displayName : 'My account') ?>
                                        </a>
                                    </li>
                                    <li><a href="<?= site_url('logout') ?>" class="v3-add-bus"><i class="fa fa-sign-out"></i> Sign out</a></li>
                                <?php else: ?>
                                    <li><a href="<?= site_url('login') ?>" class="v3-menu-sign"><i class="fa fa-sign-in"></i> Sign In</a></li>
                                    <li><a href="<?= site_url('register') ?>" class="v3-add-bus"><i class="fa fa-plus" aria-hidden="true"></i> Add Listing</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="ts-menu-5"><span><i class="fa fa-bars" aria-hidden="true"></i></span></div>
                    <div class="mob-right-nav" data-wow-duration="0.5s">
                        <div class="mob-right-nav-close"><i class="fa fa-times" aria-hidden="true"></i></div>
                        <h5>Proffbd</h5>
                        <ul class="mob-menu-icon">
                            <li><a href="<?= site_url('/') ?>">Home</a></li>
                            <li><a href="<?= site_url('search') ?>">Browse professionals</a></li>
                            <?php if ($currentUser): ?>
                                <li><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                                <li><a href="<?= site_url('logout') ?>">Sign out</a></li>
                            <?php else: ?>
                                <li><a href="<?= site_url('login') ?>">Sign In</a></li>
                                <li><a href="<?= site_url('register') ?>">Register</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</header>

<main>
    <div class="container flash-wrap">
        <?= $this->include('partials/flash') ?>
    </div>
    <?= $this->renderSection('content') ?>
</main>

<?= $this->include('partials/footer') ?>

<script src="<?= base_url('assets/design/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/design/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/design/js/materialize.min.js') ?>"></script>
<script src="<?= base_url('assets/design/js/custom.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
