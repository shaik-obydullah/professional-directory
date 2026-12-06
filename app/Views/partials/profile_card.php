<?php
$img = ! empty($person['profile_picture'])
    ? base_url('media_library/user_images/' . $person['profile_picture'])
    : base_url('assets/design/images/db-profile.jpg');
$name = trim(($person['first_name'] ?? '') . ' ' . ($person['last_name'] ?? ''));
$url  = site_url('profile/' . ($person['username'] ?: $person['pk_user_id']));
?>
<div class="col-md-4">
    <a href="<?= esc($url, 'attr') ?>">
        <div class="list-mig-like-com com-mar-bot-30">
            <div class="list-mig-lc-img">
                <img src="<?= esc($img, 'attr') ?>" alt="<?= esc($name, 'attr') ?>" style="height:210px;object-fit:cover;">
                <span class="home-list-pop-rat list-mi-pr"><?= esc($resumeName ?? 'Professional') ?></span>
            </div>
            <div class="list-mig-lc-con">
                <div class="list-rat-ch list-room-rati">
                    <span><?= esc($person['present_city'] ?: 'Location not set') ?></span>
                    <i class="fa fa-star" aria-hidden="true"></i>
                    <i class="fa fa-star" aria-hidden="true"></i>
                    <i class="fa fa-star" aria-hidden="true"></i>
                    <i class="fa fa-star" aria-hidden="true"></i>
                    <i class="fa fa-star-o" aria-hidden="true"></i>
                </div>
                <h5><?= esc($name) ?></h5>
                <h6><?= esc($person['resume_title'] ?: ($person['current_career_level'] ?? 'Professional')) ?></h6>
                <p>
                    <?php if (! empty($person['view_counter'])): ?>
                        <i class="fa fa-eye" aria-hidden="true"></i> <?= (int) $person['view_counter'] ?> views
                    <?php else: ?>
                        View profile
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </a>
</div>
