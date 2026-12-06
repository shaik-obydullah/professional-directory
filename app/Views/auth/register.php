<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="tz-register">
    <div class="log-in-pop">
        <div class="log-in-pop-left">
            <h1>Hello... <span>Join Proffbd</span></h1>
            <p>Create your account in less than a minute and start building a profile that gets you discovered.</p>
            <h4>Why create a profile?</h4>
            <ul>
                <li><a href="#!"><i class="fa fa-search"></i> Be found by clients</a></li>
                <li><a href="#!"><i class="fa fa-file-pdf-o"></i> Download a ready CV</a></li>
                <li><a href="#!"><i class="fa fa-line-chart"></i> Track your visibility</a></li>
            </ul>
        </div>
        <div class="log-in-pop-right">
            <h4>Create an Account</h4>
            <p>Fill in your details to register. We will email you a verification code.</p>
            <?= $this->include('partials/errors') ?>
            <form method="post" action="<?= site_url('register') ?>" id="register-form">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="input-field col s6">
                        <input type="text" name="first_name" id="first_name" class="validate" value="<?= old('first_name') ?>" required>
                        <label for="first_name">First name</label>
                    </div>
                    <div class="input-field col s6">
                        <input type="text" name="last_name" id="last_name" class="validate" value="<?= old('last_name') ?>" required>
                        <label for="last_name">Last name</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="email" name="email" id="email" class="validate" value="<?= old('email') ?>" required>
                        <label for="email">Email address</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <input type="text" name="mobile" id="mobile" class="validate" value="<?= old('mobile') ?>">
                        <label for="mobile">Mobile (optional)</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <select name="resume_id" id="resume_id" required>
                            <option value="" disabled <?= old('resume_id') ? '' : 'selected' ?>>Choose a category</option>
                            <?php foreach ($resumes as $resume): ?>
                                <option value="<?= (int) $resume['pk_resume_id'] ?>" <?= old('resume_id') == $resume['pk_resume_id'] ? 'selected' : '' ?>><?= esc($resume['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="resume_id">Professional category</label>
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <select name="sex" id="sex" required>
                            <option value="" disabled <?= old('sex') ? '' : 'selected' ?>>Select gender</option>
                            <?php foreach (['Male', 'Female', 'Other'] as $sex): ?>
                                <option value="<?= $sex ?>" <?= old('sex') === $sex ? 'selected' : '' ?>><?= $sex ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="sex">Gender</label>
                    </div>
                </div>
                <div class="row">
                    <div class="input-field col s6">
                        <input type="password" name="password" id="password" class="validate" required>
                        <label for="password">Password</label>
                    </div>
                    <div class="input-field col s6">
                        <input type="password" name="confirm_password" id="confirm_password" class="validate" required>
                        <label for="confirm_password">Confirm password</label>
                    </div>
                </div>
                <?php if (! empty($siteKey)): ?>
                    <div class="g-recaptcha" data-sitekey="<?= esc($siteKey, 'attr') ?>"></div>
                <?php endif; ?>
                <div style="margin-top:16px;">
                    <div class="input-field s4">
                        <input type="submit" value="Register" class="waves-effect waves-light log-in-btn">
                    </div>
                </div>
                <div>
                    <div class="input-field s12">
                        <a href="<?= site_url('login') ?>">Already a member? Sign in</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (! empty($siteKey)): ?>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
<?= $this->endSection() ?>
