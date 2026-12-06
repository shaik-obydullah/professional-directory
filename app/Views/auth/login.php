<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tz-register">
    <div class="log-in-pop">
        <div class="log-in-pop-left">
            <h1>Hello... <span>Welcome back</span></h1>
            <p>Sign in to manage your professional profile, update your CV and stay visible in the directory.</p>
            <h4>New to Proffbd?</h4>
            <ul>
                <li><a href="<?= site_url('register') ?>"><i class="fa fa-user-plus"></i> Create an account</a></li>
                <li><a href="<?= site_url('forgot-password') ?>"><i class="fa fa-key"></i> Forgot password</a></li>
            </ul>
        </div>
        <div class="log-in-pop-right">
            <h4>Sign In</h4>
            <p>Enter your email, username or mobile number to continue.</p>
            <?= $this->include('partials/errors') ?>
            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div>
                    <div class="input-field s12">
                        <input type="text" name="value" id="login-value" class="validate" value="<?= old('value') ?>" required>
                        <label for="login-value">Email, username or mobile</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="password" name="password" id="login-password" class="validate" required>
                        <label for="login-password">Password</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s4">
                        <input type="submit" value="Sign In" class="waves-effect waves-light log-in-btn">
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <a href="<?= site_url('forgot-password') ?>">Forgot password</a> |
                        <a href="<?= site_url('register') ?>">Create a new account</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
