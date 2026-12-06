<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tz-register">
    <div class="log-in-pop">
        <div class="log-in-pop-left">
            <h1>Almost <span>there</span></h1>
            <p>We emailed you a 6-digit verification code. Enter it to activate your account.</p>
            <h4>Didn't receive it?</h4>
            <ul>
                <li><a href="#!"><i class="fa fa-refresh"></i> Check your spam folder</a></li>
                <li><a href="<?= site_url('register') ?>"><i class="fa fa-user-plus"></i> Register again</a></li>
            </ul>
        </div>
        <div class="log-in-pop-right">
            <h4>Verify your email</h4>
            <p>Enter the verification code we sent to your inbox.</p>
            <?= $this->include('partials/errors') ?>
            <form method="post" action="<?= site_url('verify') ?>">
                <?= csrf_field() ?>
                <div>
                    <div class="input-field s12">
                        <input type="email" name="value" id="verify-email" class="validate" value="<?= old('value', $email) ?>" required>
                        <label for="verify-email">Email address</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="text" name="pin" id="verify-pin" class="validate" value="<?= old('pin') ?>" maxlength="6" inputmode="numeric" required>
                        <label for="verify-pin">6-digit code</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s4">
                        <input type="submit" value="Verify" class="waves-effect waves-light log-in-btn">
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <a href="<?= site_url('login') ?>">Back to sign in</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
