<?php
/**
 * Standalone CV markup rendered by TCPDF. Keep styles inline and simple.
 *
 * @var array<string, mixed> $resume
 */
$name = trim(($resume['first_name'] ?? '') . ' ' . ($resume['last_name'] ?? ''));
$contact = array_filter([
    $resume['present_city'] ?? '',
    $resume['mobile'] ?? '',
    $resume['email'] ?? '',
]);
?>
<style>
    h1 { font-size: 20px; margin: 0 0 4px; color: #1f3b57; }
    h2 { font-size: 13px; margin: 18px 0 6px; text-transform: uppercase; letter-spacing: 1px; color: #1f3b57; border-bottom: 1px solid #c9d3dd; padding-bottom: 3px; }
    h3 { font-size: 11px; margin: 0; color: #23323f; }
    p, li { font-size: 10px; line-height: 1.45; color: #333; margin: 2px 0; }
    .muted { color: #666; font-size: 9px; }
    .role { margin-bottom: 10px; }
    ul { padding-left: 16px; margin: 4px 0; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; font-size: 10px; padding: 2px 4px 2px 0; }
</style>

<h1><?= esc($name ?: 'Curriculum Vitae') ?></h1>
<p class="muted"><?= esc($resume['resume_title'] ?? '') ?><?= ! empty($resume['name']) ? ' · ' . esc($resume['name']) : '' ?></p>
<?php if ($contact !== []): ?>
    <p class="muted"><?= esc(implode('  |  ', $contact)) ?></p>
<?php endif; ?>

<?php if (! empty($resume['summary'])): ?>
    <h2>Professional summary</h2>
    <p><?= nl2br(esc($resume['summary'])) ?></p>
<?php endif; ?>

<?php if (! empty($resume['experiences'])): ?>
    <h2>Experience</h2>
    <?php foreach ($resume['experiences'] as $job): ?>
        <div class="role">
            <h3><?= esc($job['designation']) ?> — <?= esc($job['company_name']) ?></h3>
            <p class="muted">
                <?= esc(date('M Y', strtotime($job['start_date']))) ?> —
                <?= $job['end_date'] ? esc(date('M Y', strtotime($job['end_date']))) : 'Present' ?>
                <?php if (! empty($job['total_experience'])): ?> (<?= esc($job['total_experience']) ?>)<?php endif; ?>
            </p>
            <?php if (! empty($job['responsibilities'])): ?>
                <p><?= nl2br(esc($job['responsibilities'])) ?></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (! empty($resume['educations'])): ?>
    <h2>Education</h2>
    <?php foreach ($resume['educations'] as $edu): ?>
        <div class="role">
            <h3><?= esc($edu['certification_name']) ?><?= $edu['major'] ? ' — ' . esc($edu['major']) : '' ?></h3>
            <p><?= esc($edu['institute_name']) ?> · <?= esc($edu['year']) ?><?= $edu['duration'] ? ' · ' . esc($edu['duration']) : '' ?></p>
            <?php if (! empty($edu['result'])): ?><p class="muted"><?= esc($edu['result']) ?></p><?php endif; ?>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php if (! empty($resume['certifications'])): ?>
    <h2>Certifications</h2>
    <ul>
        <?php foreach ($resume['certifications'] as $cert): ?>
            <li><?= esc($cert['name']) ?> — <?= esc($cert['institute']) ?>, <?= esc($cert['period']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (! empty($resume['skills'])): ?>
    <h2>Skills</h2>
    <p><?= esc(implode(', ', array_map(static fn ($s) => $s['name'] . ($s['description'] ? ' (' . $s['description'] . ')' : ''), $resume['skills']))) ?></p>
<?php endif; ?>

<?php if (! empty($resume['languages'])): ?>
    <h2>Languages</h2>
    <ul>
        <?php foreach ($resume['languages'] as $lang): ?>
            <li><?= esc($lang['name']) ?> — Reading: <?= esc($lang['reading']) ?>, Writing: <?= esc($lang['writhing']) ?>, Speaking: <?= esc($lang['speaking']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (! empty($resume['portfolios'])): ?>
    <h2>Portfolio</h2>
    <ul>
        <?php foreach ($resume['portfolios'] as $item): ?>
            <li><strong><?= esc($item['name']) ?></strong><?= $item['link'] ? ' — ' . esc($item['link']) : '' ?><?= $item['description'] ? ': ' . esc($item['description']) : '' ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (! empty($resume['memberships'])): ?>
    <h2>Memberships</h2>
    <ul>
        <?php foreach ($resume['memberships'] as $member): ?>
            <li><?= esc($member['name']) ?> — <?= esc($member['institute']) ?> (<?= esc($member['expiry_date']) ?>)</li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (! empty($resume['honors'])): ?>
    <h2>Honors &amp; awards</h2>
    <ul>
        <?php foreach ($resume['honors'] as $honor): ?>
            <li><?= esc($honor['name']) ?> — <?= esc($honor['date']) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<?php if (! empty($resume['hobbies'])): ?>
    <h2>Hobbies &amp; interests</h2>
    <p><?= esc(implode(', ', array_map(static fn ($h) => $h['name'], $resume['hobbies']))) ?></p>
<?php endif; ?>

<?php if (! empty($resume['references'])): ?>
    <h2>References</h2>
    <ul>
        <?php foreach ($resume['references'] as $ref): ?>
            <li><?= esc($ref['name']) ?>, <?= esc($ref['designation']) ?>, <?= esc($ref['organization']) ?><?= $ref['email'] ? ' — ' . esc($ref['email']) : '' ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
