<?php
$errors = session()->getFlashdata('errors') ?: [];

if (isset($validation) && is_object($validation)) {
    $errors = array_merge($errors, $validation->getErrors());
}

if ($errors === []) {
    return;
}
?>
<div class="card-panel red lighten-4 red-text text-darken-4">
    <ul class="browser-default" style="margin:0;padding-left:18px;">
        <?php foreach ($errors as $field => $message): ?>
            <li><?= esc(is_array($message) ? implode(' ', $message) : $message) ?></li>
        <?php endforeach; ?>
    </ul>
</div>
