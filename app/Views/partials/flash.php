<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
$info    = session()->getFlashdata('info');
$devPin  = session()->getFlashdata('dev_pin');
$devPass = session()->getFlashdata('dev_password');
?>
<?php if ($success): ?>
    <div class="alert alert-success card-panel green lighten-4 green-text text-darken-3"><?= esc($success) ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-danger card-panel red lighten-4 red-text text-darken-4"><?= esc($error) ?></div>
<?php endif; ?>
<?php if ($info): ?>
    <div class="alert alert-info card-panel blue lighten-4 blue-text text-darken-3"><?= esc($info) ?></div>
<?php endif; ?>
<?php if ($devPin): ?>
    <div class="card-panel amber lighten-4 brown-text">
        <strong>Development mode:</strong> the verification code is <code><?= esc($devPin) ?></code>.
        It was also written to <code>writable/logs/</code>.
    </div>
<?php endif; ?>
<?php if ($devPass): ?>
    <div class="card-panel amber lighten-4 brown-text">
        <strong>Development mode:</strong> the temporary password is <code><?= esc($devPass) ?></code>.
        It was also written to <code>writable/logs/</code>.
    </div>
<?php endif; ?>
