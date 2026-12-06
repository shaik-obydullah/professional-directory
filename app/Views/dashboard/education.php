<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Education</h4>
<p>Add your academic qualifications, most recent first.</p>

<?= $this->include('partials/errors') ?>

<?php if ($educations !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your education</h2>
            <p>These qualifications appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Qualification</th><th>Institute</th><th>Year</th><th>Result</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($educations as $edu): ?>
                    <tr>
                        <td><?= esc($edu['certification_name']) ?><?= $edu['major'] ? ' — ' . esc($edu['major']) : '' ?></td>
                        <td><?= esc($edu['institute_name']) ?></td>
                        <td><?= esc($edu['year']) ?></td>
                        <td><?= esc($edu['result']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/education/delete/' . $edu['pk_education_id']) ?>" onsubmit="return confirm('Delete this education entry?');">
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

<form method="post" action="<?= site_url('dashboard/education') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add education</h2>
            <p>Add a degree, diploma or certificate.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="certification_name" id="certification_name" value="<?= esc(old('certification_name')) ?>" required>
                <label for="certification_name" class="active">Qualification</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="institute_name" id="institute_name" value="<?= esc(old('institute_name')) ?>" required>
                <label for="institute_name" class="active">Institute</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m4">
                <input type="text" name="major" id="major" value="<?= esc(old('major')) ?>">
                <label for="major" class="active">Major / subject</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="text" name="duration" id="duration" value="<?= esc(old('duration')) ?>">
                <label for="duration" class="active">Duration (e.g. 4 Years)</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="text" name="year" id="year" value="<?= esc(old('year')) ?>" required>
                <label for="year" class="active">Passing year</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m4">
                <input type="text" name="result" id="result" value="<?= esc(old('result')) ?>" required>
                <label for="result" class="active">Result</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="text" name="grade_point" id="grade_point" value="<?= esc(old('grade_point')) ?>">
                <label for="grade_point" class="active">Grade point</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="text" name="out_of" id="out_of" value="<?= esc(old('out_of')) ?>">
                <label for="out_of" class="active">Out of</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="text" name="achievement_name" id="achievement_name" value="<?= esc(old('achievement_name')) ?>">
                <label for="achievement_name" class="active">Achievement (optional)</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save education" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
