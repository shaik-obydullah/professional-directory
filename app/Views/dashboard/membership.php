<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Memberships</h4>
<p>Add professional bodies and associations you belong to.</p>

<?= $this->include('partials/errors') ?>

<?php if ($memberships !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your memberships</h2>
            <p>These memberships appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Membership</th><th>Institute</th><th>Expiry</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($memberships as $member): ?>
                    <tr>
                        <td><?= esc($member['name']) ?></td>
                        <td><?= esc($member['institute']) ?></td>
                        <td><?= esc($member['expiry_date']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/membership/delete/' . $member['pk_membership_id']) ?>" onsubmit="return confirm('Delete this membership?');">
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

<form method="post" action="<?= site_url('dashboard/membership') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add membership</h2>
            <p>Add a professional membership.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m4">
                <input type="text" name="name" id="membership_name" value="<?= esc(old('name')) ?>" required>
                <label for="membership_name" class="active">Membership</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="text" name="institute" id="membership_institute" value="<?= esc(old('institute')) ?>">
                <label for="membership_institute" class="active">Institute</label>
            </div>
            <div class="input-field col s12 m4">
                <input type="date" name="expiry_date" id="expiry_date" value="<?= esc(old('expiry_date')) ?>">
                <label for="expiry_date" class="active">Expiry date</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save membership" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
