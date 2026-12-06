<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Account settings</h4>
<p>Update the username used in your public profile URL.</p>

<?= $this->include('partials/errors') ?>

<div class="db-list-com tz-db-table">
    <div class="ds-boar-title">
        <h2>Login &amp; account</h2>
        <p>Your email address cannot be changed here.</p>
    </div>
    <form method="post" action="<?= site_url('dashboard/account') ?>" class="col s12">
        <?= csrf_field() ?>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="username" id="username" value="<?= esc(old('username', $user['username'] ?? '')) ?>">
                <label for="username" class="active">Username</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" id="account-email" value="<?= esc($user['email']) ?>" disabled>
                <label for="account-email" class="active">Email address</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save changes" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </form>
</div>

<div class="db-list-com tz-db-table">
    <div class="ds-boar-title">
        <h2>Password</h2>
        <p>Change your password using a temporary password request.</p>
    </div>
    <a href="<?= site_url('forgot-password') ?>" class="waves-effect waves-light btn">Request password reset</a>
</div>
<?= $this->endSection() ?>
