<?= $this->extend('layouts/main') ?>

<?php
$name   = trim(($profile['first_name'] ?? '') . ' ' . ($profile['last_name'] ?? ''));
$avatar = ! empty($profile['profile_picture'])
    ? base_url('media_library/user_images/' . $profile['profile_picture'])
    : base_url('assets/design/images/db-profile.jpg');
$employment = $sections['employments'];
$educations = $sections['educations'];
?>

<?= $this->section('content') ?>
<section>
    <div class="v3-list-ql">
        <div class="container">
            <div class="row">
                <div class="v3-list-ql-inn">
                    <ul>
                        <li class="active"><a href="#ld-abour"><i class="fa fa-briefcase"></i> Experience</a></li>
                        <li><a href="#ld-ser"><i class="fa fa-graduation-cap"></i> Education</a></li>
                        <li><a href="#ld-gal"><i class="fa fa-certificate"></i> Certification</a></li>
                        <li><a href="#ld-roo"><i class="fa fa-hashtag"></i> Skills</a></li>
                        <li><a href="#ld-vie"><i class="fa fa-pagelines"></i> Portfolio</a></li>
                        <li><a href="#ld-rew"><i class="fa fa-info"></i> More</a></li>
                        <li><a href="#ld-rer"><i class="fa fa-star"></i> References</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pg-list-1" style="background:url(<?= base_url('assets/design/images/profile-bg.jpg') ?>);padding-top:100px">
    <div class="container">
        <div class="row">
            <div class="pg-list-1-left">
                <div style="width:150px">
                    <img style="width:100%;border-radius:75px;object-fit:cover;height:150px;" src="<?= esc($avatar, 'attr') ?>" alt="<?= esc($name, 'attr') ?>">
                </div>
                <h3><?= esc($name) ?></h3>
                <h4>
                    <?= esc($profile['resume_title'] ?: ($profile['current_career_level'] ?? 'Professional')) ?>
                    <?php if (! empty($resume['name'])): ?><br><?= esc($resume['name']) ?><?php endif; ?>
                </h4>
                <div class="list-number pag-p1-phone">
                    <ul>
                        <?php if (! empty($profile['mobile'])): ?>
                            <li><i class="fa fa-phone" aria-hidden="true"></i> <?= esc($profile['mobile']) ?></li>
                        <?php endif; ?>
                        <?php if (! empty($profile['email'])): ?>
                            <li><i class="fa fa-envelope" aria-hidden="true"></i> <?= esc($profile['email']) ?></li>
                        <?php endif; ?>
                        <?php if (! empty($profile['present_city'])): ?>
                            <li><i class="fa fa-map-marker" aria-hidden="true"></i> <?= esc($profile['present_city']) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <br>
                <ul class="profile_social_icon">
                    <li><a href="#!"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                    <li><a href="#!"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#!"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                    <li><a href="#!"><i class="fa fa-envelope" aria-hidden="true"></i></a></li>
                </ul>
            </div>
            <div class="pg-list-1-right">
                <div class="list-enqu-btn pg-list-1-right-p1">
                    <div class="profile_summery">
                        <?= esc($profile['summary'] ?: 'This professional has not added a summary yet.') ?>
                    </div>
                    <div class="list-rat-ch">
                        <span>5.0</span>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                        <i class="fa fa-star" aria-hidden="true"></i>
                    </div>
                    <ul class="list-enqu-btn-ul" style="margin-top:18px;">
                        <li><a href="mailto:<?= esc($profile['email'], 'attr') ?>"><i class="fa fa-envelope-o"></i> Contact</a></li>
                        <?php if ($currentUser && (int) $currentUser['pk_user_id'] === (int) $profile['pk_user_id']): ?>
                            <li><a href="<?= site_url('dashboard/cv') ?>"><i class="fa fa-download"></i> Download my CV</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="list-pg-bg">
    <div class="container">
        <div class="row">
            <div class="com-padd">
                <div class="list-pg-lt list-page-com-p">
                    <!-- EXPERIENCE -->
                    <div class="pglist-p1 pglist-bg pglist-p-com" id="ld-abour">
                        <div class="pglist-p-com-ti">
                            <h3><span>Experience</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($employment === []): ?>
                                <div class="empty-state">No employment history added yet.</div>
                            <?php else: ?>
                                <div class="how-border how-com-mob-bot-space">
                                    <div class="how-com">
                                        <ul>
                                            <?php foreach ($employment as $job): ?>
                                                <li>
                                                    <img src="<?= base_url('assets/design/images/how/3.png') ?>" alt="employment">
                                                    <h4><?= esc($job['designation']) ?></h4>
                                                    <h5><?= esc($job['company_name']) ?></h5>
                                                    <h5>
                                                        <?= esc(date('F Y', strtotime($job['start_date']))) ?>
                                                        to <?= $job['end_date'] ? esc(date('F Y', strtotime($job['end_date']))) : 'current' ?>
                                                        <?php if (! empty($job['total_experience'])): ?>; <?= esc($job['total_experience']) ?><?php endif; ?>
                                                    </h5>
                                                    <br>
                                                    <p><?= nl2br(esc($job['responsibilities'] ?? '')) ?></p>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- EDUCATION -->
                    <div class="pglist-p2 pglist-bg pglist-p-com" id="ld-ser">
                        <div class="pglist-p-com-ti">
                            <h3><span>Education</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($educations === []): ?>
                                <div class="empty-state">No education added yet.</div>
                            <?php else: ?>
                                <div class="how-border">
                                    <div class="how-com">
                                        <ul>
                                            <?php foreach ($educations as $edu): ?>
                                                <li>
                                                    <img src="<?= base_url('assets/design/images/how/2.png') ?>" alt="education">
                                                    <h4><?= esc($edu['certification_name']) ?><?= $edu['major'] ? ' — ' . esc($edu['major']) : '' ?></h4>
                                                    <h5><?= esc($edu['institute_name']) ?></h5>
                                                    <h5><?= esc($edu['year']) ?><?= $edu['duration'] ? ' · ' . esc($edu['duration']) : '' ?></h5>
                                                    <?php if (! empty($edu['result'])): ?><p><?= esc($edu['result']) ?></p><?php endif; ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- CERTIFICATIONS -->
                    <div class="pglist-p3 pglist-bg pglist-p-com" id="ld-gal">
                        <div class="pglist-p-com-ti">
                            <h3><span>Certification</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($sections['certifications'] === []): ?>
                                <div class="empty-state">No certifications added yet.</div>
                            <?php else: ?>
                                <ul class="list-pg-inn-sp-ul">
                                    <?php foreach ($sections['certifications'] as $cert): ?>
                                        <li>
                                            <h4><?= esc($cert['name']) ?></h4>
                                            <p><?= esc($cert['institute']) ?><?= $cert['location'] ? ' — ' . esc($cert['location']) : '' ?></p>
                                            <p><strong><?= esc($cert['period']) ?></strong></p>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- SKILLS -->
                    <div class="pglist-p3 pglist-bg pglist-p-com" id="ld-roo">
                        <div class="pglist-p-com-ti">
                            <h3><span>Skills</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($sections['skills'] === []): ?>
                                <div class="empty-state">No professional skills added yet.</div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($sections['skills'] as $skill): ?>
                                        <div class="col-md-6">
                                            <h4><?= esc($skill['name']) ?></h4>
                                            <p><?= esc($skill['description']) ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- PORTFOLIO -->
                    <div class="pglist-p3 pglist-bg pglist-p-com" id="ld-vie">
                        <div class="pglist-p-com-ti">
                            <h3><span>Portfolio</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($sections['portfolios'] === []): ?>
                                <div class="empty-state">No portfolio items added yet.</div>
                            <?php else: ?>
                                <?php foreach ($sections['portfolios'] as $item): ?>
                                    <div class="pg-list-ser-p2">
                                        <h4><?= esc($item['name']) ?></h4>
                                        <p><?= nl2br(esc($item['description'] ?? '')) ?></p>
                                        <?php if (! empty($item['link'])): ?>
                                            <p><a href="<?= esc($item['link'], 'attr') ?>" target="_blank" rel="noopener">View project</a></p>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- LANGUAGES / MEMBERSHIPS / HONORS / HOBBIES -->
                    <div class="pglist-p3 pglist-bg pglist-p-com" id="ld-rew">
                        <div class="pglist-p-com-ti">
                            <h3><span>More details</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($sections['languages'] !== []): ?>
                                <h4>Languages</h4>
                                <ul>
                                    <?php foreach ($sections['languages'] as $lang): ?>
                                        <li><?= esc($lang['name']) ?> — Reading: <?= esc($lang['reading']) ?>, Writing: <?= esc($lang['writhing']) ?>, Speaking: <?= esc($lang['speaking']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <hr>
                            <?php endif; ?>
                            <?php if ($sections['memberships'] !== []): ?>
                                <h4>Memberships</h4>
                                <ul>
                                    <?php foreach ($sections['memberships'] as $member): ?>
                                        <li><?= esc($member['name']) ?> — <?= esc($member['institute']) ?> (<?= esc($member['expiry_date']) ?>)</li>
                                    <?php endforeach; ?>
                                </ul>
                                <hr>
                            <?php endif; ?>
                            <?php if ($sections['honors'] !== []): ?>
                                <h4>Honors &amp; Awards</h4>
                                <ul>
                                    <?php foreach ($sections['honors'] as $honor): ?>
                                        <li><?= esc($honor['name']) ?> — <?= esc($honor['date']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <hr>
                            <?php endif; ?>
                            <?php if ($sections['hobbies'] !== []): ?>
                                <h4>Hobbies &amp; Interests</h4>
                                <ul>
                                    <?php foreach ($sections['hobbies'] as $hobby): ?>
                                        <li><?= esc($hobby['name']) ?><?= $hobby['description'] ? ' — ' . esc($hobby['description']) : '' ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php if ($sections['languages'] === [] && $sections['memberships'] === [] && $sections['honors'] === [] && $sections['hobbies'] === []): ?>
                                <div class="empty-state">No additional details added yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- REFERENCES -->
                    <div class="pglist-p3 pglist-bg pglist-p-com" id="ld-rer">
                        <div class="pglist-p-com-ti">
                            <h3><span>References</span></h3>
                        </div>
                        <div class="list-pg-inn-sp">
                            <?php if ($sections['references'] === []): ?>
                                <div class="empty-state">No references available.</div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($sections['references'] as $ref): ?>
                                        <div class="col-md-6">
                                            <h4><?= esc($ref['name']) ?></h4>
                                            <p><?= esc($ref['designation']) ?>, <?= esc($ref['organization']) ?></p>
                                            <?php if (! empty($ref['email'])): ?><p><i class="fa fa-envelope"></i> <?= esc($ref['email']) ?></p><?php endif; ?>
                                            <?php if (! empty($ref['mobile_office'])): ?><p><i class="fa fa-phone"></i> <?= esc($ref['mobile_office']) ?></p><?php endif; ?>
                                            <p><em><?= esc($ref['relation']) ?></em></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
