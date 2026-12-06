<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tz-register">
    <div class="log-in-pop">
        <div class="log-in-pop-left">
            <h1>Choose a <span>new password</span></h1>
            <p>Enter the temporary password from your email, then choose a new password.</p>
            <h4>Need a temporary password?</h4>
            <ul>
                <li><a href="<?= site_url('forgot-password') ?>"><i class="fa fa-key"></i> Request a reset</a></li>
                <li><a href="<?= site_url('login') ?>"><i class="fa fa-sign-in"></i> Back to sign in</a></li>
            </ul>
        </div>
        <div class="log-in-pop-right">
            <h4>Change password</h4>
            <p>For your security, choose a password you have not used before.</p>
            <?= $this->include('partials/errors') ?>
            <form method="post" action="<?= site_url('change-password') ?>">
                <?= csrf_field() ?>
                <div>
                    <div class="input-field s12">
                        <input type="text" name="temp_password" id="temp_password" class="validate" value="<?= old('temp_password') ?>" required>
                        <label for="temp_password">Temporary password</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="password" name="password" id="new_password" class="validate" required>
                        <label for="new_password">New password</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="password" name="confirm_password" id="confirm_password" class="validate" required>
                        <label for="confirm_password">Confirm new password</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s4">
                        <input type="submit" value="Change password" class="waves-effect waves-light log-in-btn">
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
