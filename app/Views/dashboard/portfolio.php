<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('dashboard') ?>
<h4>Portfolio</h4>
<p>Showcase projects and work samples that represent your best work.</p>

<?= $this->include('partials/errors') ?>

<?php if ($portfolios !== []): ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Your portfolio</h2>
            <p>These items are visible on your public profile.</p>
        </div>
        <table class="responsive-table bordered">
            <thead>
                <tr><th>Name</th><th>Link</th><th>Description</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($portfolios as $item): ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td>
                            <?php if (! empty($item['link'])): ?>
                                <a href="<?= esc($item['link'], 'attr') ?>" target="_blank" rel="noopener"><?= esc($item['link']) ?></a>
                            <?php else: ?>—<?php endif; ?>
                        </td>
                        <td><?= esc($item['description']) ?></td>
                        <td>
                            <form method="post" action="<?= site_url('dashboard/portfolio/delete/' . $item['pk_portfolio_id']) ?>" onsubmit="return confirm('Delete this portfolio item?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="db-list-edit" style="background:none;border:0;cursor:pointer;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<form method="post" action="<?= site_url('dashboard/portfolio') ?>" class="col s12">
    <?= csrf_field() ?>
    <div class="db-list-com tz-db-table">
        <div class="ds-boar-title">
            <h2>Add portfolio items</h2>
            <p>You can add up to three entries at a time.</p>
        </div>
        <?php for ($i = 1; $i <= 3; $i++): ?>
            <div class="row">
                <div class="input-field col s12 m4">
                    <input type="text" name="name_<?= $i ?>" id="name_<?= $i ?>" value="<?= esc(old('name_' . $i)) ?>">
                    <label for="name_<?= $i ?>" class="active">Project name</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="url" name="link_<?= $i ?>" id="link_<?= $i ?>" value="<?= esc(old('link_' . $i)) ?>">
                    <label for="link_<?= $i ?>" class="active">Project link</label>
                </div>
                <div class="input-field col s12 m4">
                    <input type="text" name="description_<?= $i ?>" id="description_<?= $i ?>" value="<?= esc(old('description_' . $i)) ?>">
                    <label for="description_<?= $i ?>" class="active">Short description</label>
                </div>
            </div>
        <?php endfor; ?>
        <div class="row">
            <div class="input-field col s12">
                <input type="submit" value="Save portfolio" class="waves-effect waves-light btn-large">
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
