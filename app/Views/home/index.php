<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section id="background" class="dir1-home-head">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-6 col-xs-12">
                <div class="dir-ho-tl">
                    <ul>
                        <li><a href="<?= site_url('/') ?>"><img src="<?= base_url('assets/design/images/logo.png') ?>" alt="Proffbd"></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6 col-sm-6">
                <div class="dir-ho-tr">
                    <ul>
                        <?php if ($currentUser): ?>
                            <li><a href="<?= site_url('dashboard') ?>">My Dashboard</a></li>
                            <li><a href="<?= site_url('logout') ?>">Sign Out</a></li>
                        <?php else: ?>
                            <li><a href="<?= site_url('register') ?>">Register</a></li>
                            <li><a href="<?= site_url('login') ?>">Sign In</a></li>
                        <?php endif; ?>
                        <li><a href="<?= site_url('search') ?>"><i class="fa fa-search" aria-hidden="true"></i> Browse Professionals</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="container dir-ho-t-sp">
        <div class="row">
            <div class="dir-hr1">
                <div class="dir-ho-t-tit">
                    <h1>Connect with the right Professionals</h1>
                    <p>Browse verified profiles, compare experience and get in touch<br> with the right expert for your needs.</p>
                </div>
                <form class="tourz-search-form" method="get" action="<?= site_url('search') ?>">
                    <div class="input-field">
                        <input type="text" name="city" id="select-city" class="autocomplete" value="<?= esc($city ?? '') ?>">
                        <label for="select-city">Enter city</label>
                    </div>
                    <div class="input-field">
                        <input type="text" name="resume" id="select-search" class="autocomplete" value="<?= esc($resume ?? '') ?>">
                        <label for="select-search" class="search-hotel-type">Search professionals by title or category</label>
                    </div>
                    <div class="input-field">
                        <input type="submit" value="search" class="waves-effect waves-light tourz-sear-btn">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!--BROWSE CATEGORIES-->
<section class="com-padd">
    <div class="container">
        <div class="row">
            <div class="com-title">
                <h2>Browse by <span>Category</span></h2>
                <p>Find professionals across the industries that matter to you.</p>
            </div>
            <div class="dir-hli-ul">
                <ul>
                    <?php foreach (array_slice($resumes, 0, 8) as $i => $resume): ?>
                        <?php $count = $countsByResume[$resume['pk_resume_id']] ?? 0; ?>
                        <?php $bg = ['services/2.jpg', 'services/6.jpg', 'services/8.jpg', 'services/9.jpg', 'services/12.jpg', 'services/16.jpg', 'services/s4.jpg', 'services/s6.jpg'][$i % 8]; ?>
                        <li class="col-md-3 col-sm-6">
                            <a href="<?= site_url('search?resume_id=' . $resume['pk_resume_id']) ?>">
                                <div class="dir-hli-5">
                                    <div class="dir-hli-1">
                                        <div class="dir-hli-3"><img src="<?= base_url('assets/design/images/hci1.png') ?>" alt=""></div>
                                        <div class="dir-hli-4"></div>
                                        <img src="<?= base_url('assets/design/images/' . $bg) ?>" alt="">
                                    </div>
                                    <div class="dir-hli-2">
                                        <h4><?= esc($resume['name']) ?> <span class="dir-ho-cat"><?= (int) $count ?> profiles</span></h4>
                                    </div>
                                </div>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<!--LATEST PROFILES-->
<section class="com-padd com-padd-redu-top">
    <div class="container">
        <div class="row">
            <div class="com-title">
                <h2>Latest <span>Professionals</span></h2>
                <p>Explore some of the newest members of the directory.</p>
            </div>
            <div class="row span-none">
                <?php foreach ($latest as $person): ?>
                    <?= view('partials/profile_card', [
                        'person'     => $person,
                        'resumeName' => $person['resume'] ?? 'Professional',
                    ]) ?>
                <?php endforeach; ?>
            </div>
            <div class="text-center" style="margin-top:10px;">
                <a href="<?= site_url('search') ?>" class="waves-effect waves-light btn-large">Browse all professionals</a>
            </div>
        </div>
    </div>
</section>

<!--CREATE FREE ACCOUNT-->
<section class="com-padd sec-bg-white">
    <div class="container">
        <div class="row">
            <div class="com-title">
                <h2>Create a free <span>Account</span></h2>
                <p>Build your professional profile and get discovered by clients and employers.</p>
            </div>
            <div class="col-md-6">
                <div class="hom-cre-acc-left">
                    <h3>A few reasons you&rsquo;ll love the <span>Directory</span></h3>
                    <p>Grow your visibility and let the right people find you.</p>
                    <ul>
                        <li>
                            <img src="<?= base_url('assets/design/images/icon/7.png') ?>" alt="">
                            <div>
                                <h5>Stand out online</h5>
                                <p>Publish a complete, searchable profile with your experience, skills and portfolio.</p>
                            </div>
                        </li>
                        <li>
                            <img src="<?= base_url('assets/design/images/icon/5.png') ?>" alt="">
                            <div>
                                <h5>Reach the right audience</h5>
                                <p>Get discovered by clients and employers searching for your exact expertise.</p>
                            </div>
                        </li>
                        <li>
                            <img src="<?= base_url('assets/design/images/icon/6.png') ?>" alt="">
                            <div>
                                <h5>Share a downloadable CV</h5>
                                <p>Keep a polished PDF CV ready to send with a single click.</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="hom-cre-acc-left hom-cre-acc-right">
                    <form method="get" action="<?= site_url('register') ?>">
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="acc-name" type="text" name="name" class="validate">
                                <label for="acc-name">Name</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="acc-mail" type="email" name="email" class="validate">
                                <label for="acc-mail">Email</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <input id="acc-pass" type="password" class="validate">
                                <label for="acc-pass">Password</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col s12 hom-cr-acc-check">
                                <input type="checkbox" id="test5" checked>
                                <label for="test5">By signing up, you agree to the Terms and Conditions and Privacy Policy.</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="input-field col s12">
                                <button type="submit" class="waves-effect waves-light btn-large full-btn">Create account</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
