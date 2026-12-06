<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Professional skills</h4>
<p>Highlight the skills that make you effective in your field.</p>

<?= $this->include('partials/errors') ?>

<?php if ($skills !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your skills</h2>
            <p>These skills appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Skill</th><th>Description</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($skills as $skill): ?>
                    <tr>
                        <td><?= esc($skill['name']) ?></td>
                        <td><?= esc($skill['description']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/skills/delete/' . $skill['pk_skill_id']) ?>" onsubmit="return confirm('Delete this skill?');">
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

<form method="post" action="<?= site_url('dashboard/skills') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add skill</h2>
            <p>Add a professional skill with a short description.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="name" id="skill_name" value="<?= esc(old('name')) ?>" required>
                <label for="skill_name" class="active">Skill name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="description" id="skill_description" value="<?= esc(old('description')) ?>">
                <label for="skill_description" class="active">Description (e.g. Advanced)</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save skill" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
