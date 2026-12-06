<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Languages</h4>
<p>List the languages you speak and your proficiency.</p>

<?= $this->include('partials/errors') ?>

<?php if ($languages !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your languages</h2>
            <p>These languages appear on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Language</th><th>Reading</th><th>Writing</th><th>Speaking</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($languages as $lang): ?>
                    <tr>
                        <td><?= esc($lang['name']) ?></td>
                        <td><?= esc($lang['reading']) ?></td>
                        <td><?= esc($lang['writhing']) ?></td>
                        <td><?= esc($lang['speaking']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/languages/delete/' . $lang['pk_language_id']) ?>" onsubmit="return confirm('Delete this language?');">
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

<form method="post" action="<?= site_url('dashboard/languages') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add language</h2>
            <p>Choose your proficiency in each area.</p>
        </div>
        <?php $levels = ['High', 'Medium', 'Low']; ?>
        <div class="row">
            <div class="input-field col s12 m3">
                <input type="text" name="name" id="language_name" value="<?= esc(old('name')) ?>" required>
                <label for="language_name" class="active">Language</label>
            </div>
            <div class="input-field col s12 m3">
                <select name="reading" id="reading">
                    <?php foreach ($levels as $level): ?><option value="<?= $level ?>" <?= old('reading') === $level ? 'selected' : '' ?>><?= $level ?></option><?php endforeach; ?>
                </select>
                <label for="reading" class="active">Reading</label>
            </div>
            <div class="input-field col s12 m3">
                <select name="writhing" id="writhing">
                    <?php foreach ($levels as $level): ?><option value="<?= $level ?>" <?= old('writhing') === $level ? 'selected' : '' ?>><?= $level ?></option><?php endforeach; ?>
                </select>
                <label for="writhing" class="active">Writing</label>
            </div>
            <div class="input-field col s12 m3">
                <select name="speaking" id="speaking">
                    <?php foreach ($levels as $level): ?><option value="<?= $level ?>" <?= old('speaking') === $level ? 'selected' : '' ?>><?= $level ?></option><?php endforeach; ?>
                </select>
                <label for="speaking" class="active">Speaking</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save language" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
