<?= $this->extend('layouts/dashboard') ?>

<?php
$avatar = ! empty($user['profile_picture'])
    ? base_url('media_library/user_images/' . $user['profile_picture'])
    : base_url('assets/design/images/db-profile.jpg');
$careerLevels = [
    'Student', 'Entry Level', 'Experienced (Non-Manager)',
    'Manager (Manager/Supervisor of Staff)',
    'Executive (SVP, VP, Department Head etc)',
    'Senior Executive (President, CFO etc)',
];
$educationLevels = ['Under SSC', 'SSC', 'HSC', 'Diploma', 'Bachelor/Honors', 'Masters', 'PHD'];
?>

<?= $this->section('dashboard') ?>
<h4>Basic information</h4>
<p>This information appears at the top of your public profile.</p>

<?= $this->include('partials/errors') ?>

<form method="post" action="<?= site_url('dashboard/basic-info') ?>" enctype="multipart/form-data" class="col s12">
    <?= csrf_field() ?>
    <input type="hidden" name="previous_profile_picture" value="<?= esc($user['profile_picture'] ?? '', 'attr') ?>">

    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Profile photo</h2>
            <p>Upload a square photo, up to 1 MB.</p>
        </div>
        <div class="row">
            <div class="col s12 m3">
                <img src="<?= esc($avatar, 'attr') ?>" alt="Profile photo" class="profile-avatar" style="max-width:140px;">
            </div>
            <div class="col s12 m9">
                <div class="input-field">
                    <input type="file" name="profile_picture" id="profile_picture" accept="image/*">
                    <label for="profile_picture" class="active">Choose a new photo</label>
                </div>
            </div>
        </div>
    </div>

    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Personal details</h2>
            <p>Tell us a little about yourself.</p>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="resume_title" id="resume_title" value="<?= esc(old('resume_title', $user['resume_title'] ?? '')) ?>" required>
                <label for="resume_title" class="active">Professional title</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="father_name" id="father_name" value="<?= esc(old('father_name', $user['father_name'] ?? '')) ?>">
                <label for="father_name" class="active">Father's name</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="mother_name" id="mother_name" value="<?= esc(old('mother_name', $user['mother_name'] ?? '')) ?>" required>
                <label for="mother_name" class="active">Mother's name</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="date" name="date" id="date" value="<?= esc(old('date', $user['date_of_birth'] ?? '')) ?>" required>
                <label for="date" class="active">Date of birth</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="religion" id="religion" value="<?= esc(old('religion', $user['religion'] ?? '')) ?>">
                <label for="religion" class="active">Religion</label>
            </div>
            <div class="input-field col s12 m6">
                <select name="marital_status" id="marital_status" required>
                    <option value="" disabled <?= old('marital_status', $user['marital_status'] ?? '') ? '' : 'selected' ?>>Select one</option>
                    <?php foreach (['Single', 'Married', 'Unmarried'] as $status): ?>
                        <option value="<?= $status ?>" <?= old('marital_status', $user['marital_status'] ?? '') === $status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="marital_status" class="active">Marital status</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <input type="text" name="nationality" id="nationality" value="<?= esc(old('nationality', $user['nationality'] ?? '')) ?>" required>
                <label for="nationality" class="active">Nationality</label>
            </div>
            <div class="input-field col s12 m6">
                <input type="text" name="present_city" id="present_city" value="<?= esc(old('present_city', $user['present_city'] ?? '')) ?>" required>
                <label for="present_city" class="active">Present city</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="text" name="permanent_address" id="permanent_address" value="<?= esc(old('permanent_address', $user['permanent_address'] ?? '')) ?>" required>
                <label for="permanent_address" class="active">Permanent address</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12 m6">
                <select name="current_career_level" id="current_career_level" required>
                    <option value="" disabled <?= old('current_career_level', $user['current_career_level'] ?? '') ? '' : 'selected' ?>>Select one</option>
                    <?php foreach ($careerLevels as $level): ?>
                        <option value="<?= esc($level, 'attr') ?>" <?= old('current_career_level', $user['current_career_level'] ?? '') === $level ? 'selected' : '' ?>><?= esc($level) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="current_career_level" class="active">Current career level</label>
            </div>
            <div class="input-field col s12 m6">
                <select name="education_level" id="education_level" required>
                    <option value="" disabled <?= old('education_level', $user['education_level'] ?? '') ? '' : 'selected' ?>>Select one</option>
                    <?php foreach ($educationLevels as $level): ?>
                        <option value="<?= esc($level, 'attr') ?>" <?= old('education_level', $user['education_level'] ?? '') === $level ? 'selected' : '' ?>><?= esc($level) ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="education_level" class="active">Education level</label>
            </div>
        </div>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save basic information" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
