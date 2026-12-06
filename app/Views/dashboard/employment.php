<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Employment history</h4>
<p>List your work experience, most recent first.</p>

<?= $this->include('partials/errors') ?>

<?php if ($employments !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your experience</h2>
            <p>These roles appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Company</th><th>Designation</th><th>Period</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($employments as $job): ?>
                    <tr>
                        <td><?= esc($job['company_name']) ?></td>
                        <td><?= esc($job['designation']) ?></td>
                        <td>
                            <?= esc(date('M Y', strtotime($job['start_date']))) ?> —
                            <?= $job['end_date'] ? esc(date('M Y', strtotime($job['end_date']))) : 'Present' ?>
                        </td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/employment/delete/' . $job['pk_employment_id']) ?>" onsubmit="return confirm('Delete this employment entry?');">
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

<form method="post" action="<?= site_url('dashboard/employment') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add employment</h2>
            <p>Add a role you have held.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="company_name" id="company_name" value="<?= esc(old('company_name')) ?>" required>
                <label for="company_name" class="active">Company name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="designation" id="designation" value="<?= esc(old('designation')) ?>" required>
                <label for="designation" class="active">Designation</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="date" name="date" id="start_date" value="<?= esc(old('date')) ?>" required>
                <label for="start_date" class="active">Start date</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="date" name="date2" id="end_date" value="<?= esc(old('date2')) ?>">
                <label for="end_date" class="active">End date</label>
            </div>
        </div>
        <div class="row">
            <div class="col s12">
                <p>
                    <input type="checkbox" name="continuing" id="continuing" value="1" <?= old('continuing') ? 'checked' : '' ?>>
                    <label for="continuing">I currently work here</label>
                </p>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <textarea name="responsibilities" id="responsibilities" class="materialize-textarea"><?= esc(old('responsibilities')) ?></textarea>
                <label for="responsibilities" class="active">Responsibilities</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save employment" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
