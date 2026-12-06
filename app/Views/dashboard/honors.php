<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Honors &amp; awards</h4>
<p>Add awards and recognitions you have received.</p>

<?= $this->include('partials/errors') ?>

<?php if ($honors !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your awards</h2>
            <p>These awards appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Award</th><th>Date</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($honors as $honor): ?>
                    <tr>
                        <td><?= esc($honor['name']) ?></td>
                        <td><?= esc($honor['date']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/honors/delete/' . $honor['pk_award_id']) ?>" onsubmit="return confirm('Delete this award?');">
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

<form method="post" action="<?= site_url('dashboard/honors') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add award</h2>
            <p>Add an honor or award.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="name" id="honor_name" value="<?= esc(old('name')) ?>" required>
                <label for="honor_name" class="active">Award name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="date" name="date" id="honor_date" value="<?= esc(old('date')) ?>">
                <label for="honor_date" class="active">Date</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save award" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
