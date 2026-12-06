<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Certifications</h4>
<p>Add professional certifications and licenses.</p>

<?= $this->include('partials/errors') ?>

<?php if ($certifications !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your certifications</h2>
            <p>These certifications appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Name</th><th>Institute</th><th>Location</th><th>Period</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($certifications as $cert): ?>
                    <tr>
                        <td><?= esc($cert['name']) ?></td>
                        <td><?= esc($cert['institute']) ?></td>
                        <td><?= esc($cert['location']) ?></td>
                        <td><?= esc($cert['period']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/certification/delete/' . $cert['pk_certification_id']) ?>" onsubmit="return confirm('Delete this certification?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="db-list-edit" style="background:none;border:0;cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<form method="post" action="<?= site_url('dashboard/certification') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add certification</h2>
            <p>Add a professional certification or licence.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="name" id="cert_name" value="<?= esc(old('name')) ?>" required>
                <label for="cert_name" class="active">Certification name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="institute" id="cert_institute" value="<?= esc(old('institute')) ?>" required>
                <label for="cert_institute" class="active">Issuing institute</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="location" id="cert_location" value="<?= esc(old('location')) ?>" required>
                <label for="cert_location" class="active">Location</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="period" id="cert_period" value="<?= esc(old('period')) ?>" required>
                <label for="cert_period" class="active">Period (e.g. 2023 - 2024)</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save certification" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
