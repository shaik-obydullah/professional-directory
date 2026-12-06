<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="dir-alp dir-pa-sp-top">
    <div class="container">
        <div class="row">
            <div class="dir-alp-tit">
                <h1>Browse Professionals</h1>
                <p>Find the right expert by city and professional category.</p>
            </div>
            <div class="dir-alp-con">
                <div class="col-md-3 dir-alp-con-left">
                    <div class="dir-alp-con-left-1">
                        <h3>Refine results</h3>
                    </div>
                    <div class="dir-alp-l3 dir-alp-l-com">
                        <div class="dir-alp-con-left-1">
                            <h3>Filter by category</h3>
                        </div>
                        <div class="dir-alp-l-com1 dir-alp-p3">
                            <ul>
                                <?php foreach ($resumes as $category): ?>
                                    <li>
                                        <a href="<?= site_url('search?resume_id=' . $category['pk_resume_id'] . ($city !== '' ? '&city=' . urlencode($city) : '')) ?>"
                                           class="<?= ($resume === $category['name']) ? 'active' : '' ?>">
                                            <i class="fa fa-angle-right" aria-hidden="true"></i> <?= esc($category['name']) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="<?= site_url('search') ?>" class="list-view-more-btn">clear filters</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-9 dir-alp-con-right list-grid-rig-pad">
                    <div class="dir-alp-con-right-1">
                        <form class="tourz-search-form tourz-top-search-form" method="get" action="<?= site_url('search') ?>" style="margin-bottom:24px;">
                            <div class="input-field">
                                <input type="text" name="city" id="filter-city" class="autocomplete" value="<?= esc($city) ?>">
                                <label for="filter-city">City</label>
                            </div>
                            <div class="input-field">
                                <input type="text" name="resume" id="filter-resume" class="autocomplete" value="<?= esc($resume) ?>">
                                <label for="filter-resume" class="search-hotel-type">Job title or category</label>
                            </div>
                            <div class="input-field">
                                <input type="submit" value="search" class="waves-effect waves-light tourz-sear-btn">
                            </div>
                        </form>

                        <div class="row span-none">
                            <?php if ($results === []): ?>
                                <div class="col-md-12">
                                    <div class="empty-state">
                                        <h4>No professionals found</h4>
                                        <p>Try a different city or category.</p>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php foreach ($results as $person): ?>
                                <?= view('partials/profile_card', [
                                    'person'     => $person,
                                    'resumeName' => $person['resume'] ?? 'Professional',
                                ]) ?>
                            <?php endforeach; ?>
                        </div>

                        <div class="text-center" style="margin-top:20px;">
                            <?= $pager->links() ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
