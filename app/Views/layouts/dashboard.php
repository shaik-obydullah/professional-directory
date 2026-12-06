<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section>
    <div class="tz">
        <?= $this->include('partials/dashboard_sidebar') ?>
        <div class="tz-2">
            <div class="tz-2-com tz-2-main">
                <?= $this->renderSection('dashboard') ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
