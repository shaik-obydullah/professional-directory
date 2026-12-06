<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tz-register">
    <div class="log-in-pop">
        <div class="log-in-pop-left">
            <h1>Forgot <span>password?</span></h1>
            <p>No problem. Enter your account email and we will send you a temporary password.</p>
            <h4>Remembered it?</h4>
            <ul>
                <li><a href="<?= site_url('login') ?>"><i class="fa fa-sign-in"></i> Back to sign in</a></li>
                <li><a href="<?= site_url('register') ?>"><i class="fa fa-user-plus"></i> Create an account</a></li>
            </ul>
        </div>
        <div class="log-in-pop-right">
            <h4>Reset password</h4>
            <p>We will email a temporary password that you can change after signing in.</p>
            <?= $this->include('partials/errors') ?>
            <form method="post" action="<?= site_url('forgot-password') ?>">
                <?= csrf_field() ?>
                <div>
                    <div class="input-field s12">
                        <input type="email" name="value" id="forgot-email" class="validate" value="<?= old('value') ?>" required>
                        <label for="forgot-email">Email address</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s4">
                        <input type="submit" value="Send reset" class="waves-effect waves-light log-in-btn">
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <a href="<?= site_url('change-password') ?>">I have a temporary password</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
