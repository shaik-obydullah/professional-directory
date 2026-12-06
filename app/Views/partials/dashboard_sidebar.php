<?php
/** @var array<string, mixed>|null $user */
/** @var array<string, int>|null $counts */
$user     = $user ?? ($currentUser ?? []);
$counts   = $counts ?? [];
$progress = (int) ($user['user_progress'] ?? 0);
$avatar   = ! empty($user['profile_picture'])
    ? base_url('media_library/user_images/' . $user['profile_picture'])
    : base_url('assets/design/images/db-profile.jpg');
$current = uri_string();
$menu = [
    ['dashboard', 'My Dashboard', 'dbl1.png'],
    ['dashboard/account', 'Account Settings', 'dbl210.png'],
    ['dashboard/basic-info', 'Basic Information', 'dbl6.png'],
    ['dashboard/summary', 'Professional Summary', 'dbl2.png'],
    ['dashboard/portfolio', 'Portfolio', 'dbl3.png'],
    ['dashboard/education', 'Education', 'dbl13.png'],
    ['dashboard/employment', 'Employment History', 'dbl14.png'],
    ['dashboard/certification', 'Certifications', 'dbl11.png'],
    ['dashboard/skills', 'Professional Skills', 'dbl9.png'],
    ['dashboard/languages', 'Languages', 'dbl12.png'],
    ['dashboard/membership', 'Memberships', 'dbl7.png'],
    ['dashboard/honors', 'Honors &amp; Awards', 'dbl6.png'],
    ['dashboard/hobbies', 'Hobbies &amp; Interests', 'dbl13.png'],
    ['dashboard/references', 'References', 'dbl14.png'],
    ['dashboard/cv', 'Download CV', 'db21.png'],
];
?>
<div class="tz-l">
    <div class="tz-l-1">
        <ul>
            <li><img src="<?= esc($avatar, 'attr') ?>" alt="<?= esc($user['first_name'] ?? 'Profile', 'attr') ?>"></li>
            <li><span><?= $progress ?>%</span> profile complete</li>
            <li><span><?= array_sum($counts) ?></span> entries added</li>
        </ul>
    </div>
    <div class="tz-l-2">
        <ul>
            <?php foreach ($menu as [$path, $label, $icon]): ?>
                <?php $active = ($current === $path || str_starts_with($current, $path . '/')); ?>
                <li>
                    <a href="<?= site_url($path) ?>" class="<?= $active ? 'tz-lma' : '' ?>">
                        <img src="<?= base_url('assets/design/images/icon/' . $icon) ?>" alt="">
                        <?= $label ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li>
                <a href="<?= site_url('logout') ?>"><img src="<?= base_url('assets/design/images/icon/dbl12.png') ?>" alt=""> Log Out</a>
            </li>
        </ul>
    </div>
</div>
