<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>My Dashboard</h4>
<p>Welcome back, <?= esc($user['first_name']) ?>. Keep your profile up to date to stay visible.</p>

<div class="tz-2-main-com">
    <div class="tz-2-main-1">
        <div class="tz-2-main-2">
            <img src="<?= base_url('assets/design/images/icon/d1.png') ?>" alt="">
            <span>Profile views</span>
            <p>Total times your public profile has been viewed.</p>
            <h2><?= (int) ($user['view_counter'] ?? 0) ?></h2>
        </div>
    </div>
    <div class="tz-2-main-1">
        <div class="tz-2-main-2">
            <img src="<?= base_url('assets/design/images/icon/d2.png') ?>" alt="">
            <span>Profile complete</span>
            <p>Keep adding sections to reach 100%.</p>
            <h2><?= (int) ($user['user_progress'] ?? 0) ?>%</h2>
        </div>
    </div>
    <div class="tz-2-main-1">
        <div class="tz-2-main-2">
            <img src="<?= base_url('assets/design/images/icon/d3.png') ?>" alt="">
            <span>Entries added</span>
            <p>Across education, experience, skills and more.</p>
            <h2><?= array_sum($counts) ?></h2>
        </div>
    </div>
</div>

<div class="db-list-com tz-db-table">
    <div class="ds-boar-title">
        <h2>Profile summary</h2>
        <p>A quick overview of the sections on your public profile.</p>
    </div>
    <table class="responsive-table bordered">
        <thead>
            <tr>
                <th>Section</th>
                <th>Entries</th>
                <th>Manage</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $rows = [
                'Education'          => ['education', 'dashboard/education'],
                'Employment history' => ['employment', 'dashboard/employment'],
                'Professional skills' => ['skills', 'dashboard/skills'],
                'Languages'          => ['languages', 'dashboard/languages'],
                'Portfolio'          => ['portfolio', 'dashboard/portfolio'],
                'Certifications'     => ['certifications', 'dashboard/certification'],
                'Honors & awards'    => ['honors', 'dashboard/honors'],
                'Hobbies & interests' => ['hobbies', 'dashboard/hobbies'],
                'References'         => ['references', 'dashboard/references'],
            ];
            ?>
            <?php foreach ($rows as $label => [$key, $link]): ?>
                <tr>
                    <td><?= esc($label) ?></td>
                    <td><span class="db-list-rat"><?= (int) ($counts[$key] ?? 0) ?></span></td>
                    <td><a href="<?= site_url($link) ?>" class="db-list-edit">Manage</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="db-list-com tz-db-table">
    <div class="ds-boar-title">
        <h2>Quick actions</h2>
        <p>Jump straight to the most important profile sections.</p>
    </div>
    <ul class="list-enqu-btn-ul">
        <li><a href="<?= site_url('dashboard/basic-info') ?>" class="waves-effect waves-light btn">Edit basic information</a></li>
        <li><a href="<?= site_url('dashboard/employment') ?>" class="waves-effect waves-light btn">Add employment</a></li>
        <li><a href="<?= site_url('dashboard/cv') ?>" class="waves-effect waves-light btn">Download CV</a></li>
        <li><a href="<?= site_url('profile/' . ($user['username'] ?: $user['pk_user_id'])) ?>" class="waves-effect waves-light btn" target="_blank">View public profile</a></li>
    </ul>
</div>
<?= $this->endSection() ?>
