<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Hobbies &amp; interests</h4>
<p>Share what you enjoy outside of work.</p>

<?= $this->include('partials/errors') ?>

<?php if ($hobbies !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your hobbies</h2>
            <p>These interests appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Hobby</th><th>Description</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($hobbies as $hobby): ?>
                    <tr>
                        <td><?= esc($hobby['name']) ?></td>
                        <td><?= esc($hobby['description']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/hobbies/delete/' . $hobby['pk_interest_id']) ?>" onsubmit="return confirm('Delete this hobby?');">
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

<form method="post" action="<?= site_url('dashboard/hobbies') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add hobby</h2>
            <p>Add a hobby or interest.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="name" id="hobby_name" value="<?= esc(old('name')) ?>" required>
                <label for="hobby_name" class="active">Hobby</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="description" id="hobby_description" value="<?= esc(old('description')) ?>">
                <label for="hobby_description" class="active">Description</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save hobby" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
