<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Professional summary</h4>
<p>A short paragraph that introduces you to potential clients and employers.</p>

<?= $this->include('partials/errors') ?>

<form method="post" action="<?= site_url('dashboard/summary') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>About you</h2>
            <p>Keep it concise and focused on your strengths.</p>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <textarea name="summary" id="summary" class="materialize-textarea" style="min-height:180px;" required><?= esc(old('summary', $user['summary'] ?? '')) ?></textarea>
                <label for="summary" class="active">Professional summary</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save summary" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
