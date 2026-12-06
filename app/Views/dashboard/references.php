<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>References</h4>
<p>Add people who can vouch for your work.</p>

<?= $this->include('partials/errors') ?>

<?php if ($references !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your references</h2>
            <p>These references appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Name</th><th>Designation</th><th>Organization</th><th>Contact</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($references as $ref): ?>
                    <tr>
                        <td><?= esc($ref['name']) ?></td>
                        <td><?= esc($ref['designation']) ?></td>
                        <td><?= esc($ref['organization']) ?></td>
                        <td>
                            <?php if (! empty($ref['email'])): ?><div><?= esc($ref['email']) ?></div><?php endif; ?>
                            <?php if (! empty($ref['mobile_office'])): ?><div><?= esc($ref['mobile_office']) ?></div><?php endif; ?>
                        </td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/references/delete/' . $ref['pk_reference_id']) ?>" onsubmit="return confirm('Delete this reference?');">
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

<form method="post" action="<?= site_url('dashboard/references') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add reference</h2>
            <p>Add a professional reference.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="name" id="ref_name" value="<?= esc(old('name')) ?>" required>
                <label for="ref_name" class="active">Full name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="relation" id="ref_relation" value="<?= esc(old('relation')) ?>" required>
                <label for="ref_relation" class="active">Relation</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="organization" id="ref_organization" value="<?= esc(old('organization')) ?>" required>
                <label for="ref_organization" class="active">Organization</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="designation" id="ref_designation" value="<?= esc(old('designation')) ?>" required>
                <label for="ref_designation" class="active">Designation</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m3">
                <input type="text" name="mobile_office" id="ref_mobile_office" value="<?= esc(old('mobile_office')) ?>">
                <label for="ref_mobile_office" class="active">Office phone</label>
            </div>
            <div class="input-field col s12 m3">
                <input type="text" name="mobile_home" id="ref_mobile_home" value="<?= esc(old('mobile_home')) ?>">
                <label for="ref_mobile_home" class="active">Home phone</label>
            </div>
            <div class="input-field col s12 m3">
                <input type="email" name="email" id="ref_email" value="<?= esc(old('email')) ?>">
                <label for="ref_email" class="active">Email</label>
            </div>
            <div class="input-field col s12 m3">
                <input type="text" name="address" id="ref_address" value="<?= esc(old('address')) ?>">
                <label for="ref_address" class="active">Address</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save reference" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
