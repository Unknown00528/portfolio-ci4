<?= $this->extend('portfolio/layout') ?>
<?= $this->section('content') ?>
<?php /** @var array $member */ ?>
<section class="profile-banner">
    <div class="container py-5">
        <a href="<?= site_url('members') ?>" class="back-link"><i class="fa-solid fa-arrow-left me-2"></i>Back to Members</a>
        <div class="row align-items-center g-4 mt-3">
            <div class="col-md-auto">
                <img
                    src="<?= base_url($member['image']) ?>"
                    alt="<?= esc($member['name']) ?>"
                    class="profile-avatar profile-photo"
                >
            </div>
            <div class="col"><span class="eyebrow">MEMBER PROFILE</span>
                <h1 class="display-5 fw-bold mt-2"><?= esc($member['name']) ?></h1>
                <p class="lead text-secondary mb-1"><?= esc($member['role']) ?></p><span class="text-secondary"><?= esc($member['course']) ?> · <?= esc($member['school']) ?></span>
            </div>
        </div>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="content-card mb-4">
                    <h3 class="h4 fw-bold section-title">About Me</h3>
                    <p class="text-secondary mb-0"><?= esc($member['bio']) ?></p>
                </div>
                <div class="content-card mb-4">
                    <h3 class="h4 fw-bold section-title">Educational Background</h3>
                    <?php foreach ($member['education'] as $edu): ?><div class="timeline-item"><span class="timeline-dot"></span>
                            <div>
                                <div class="fw-bold"><?= esc($edu['level']) ?></div>
                                <div><?= esc($edu['school']) ?></div><small class="text-secondary"><?= esc($edu['detail']) ?></small>
                            </div>
                        </div><?php endforeach; ?>
                </div>
                <div class="content-card mb-4">
                    <h3 class="h4 fw-bold section-title">Skills</h3>
                    <div class="d-flex flex-wrap gap-2"><?php foreach ($member['skills'] as $skill): ?><span class="skill-chip"><?= esc($skill) ?></span><?php endforeach; ?></div>
                </div>
                <div class="content-card mb-4">
                    <h3 class="h4 fw-bold section-title">Projects</h3>
                    <div class="row g-3">
                        <?php $projects = $member['projects'] ?? []; ?>
                        <?php if ($projects === []): ?>
                            <p class="text-secondary mb-0">No projects listed yet.</p>
                        <?php else: ?>
                            <?php foreach ($projects as $project): ?>
                                <div class="col-md-6">
                                    <div class="project-card h-100"><span class="project-icon"><i class="fa-solid fa-code"></i></span><span class="small text-primary fw-semibold"><?= esc($project['type']) ?></span>
                                        <h5 class="fw-bold mt-2"><?= esc($project['name']) ?></h5>
                                        <p class="small text-secondary mb-0"><?= esc($project['description']) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="content-card mb-4">
                    <h3 class="h4 fw-bold section-title">Certificates &amp; Trainings</h3>
                    <?php foreach ($member['certificates'] as $cert): ?><div class="certificate-row">
                            <div class="certificate-icon"><i class="fa-solid fa-award"></i></div>
                            <div class="flex-grow-1">
                                <div class="fw-bold"><?= esc($cert['name']) ?></div><small class="text-secondary"><?= esc($cert['issuer']) ?> · <?= esc($cert['date']) ?></small>
                            </div><span class="badge text-bg-light">Sample</span>
                        </div><?php endforeach; ?>
                    <p class="small text-secondary mt-3 mb-0">Sample certificate entries only. Replace with actual certificates and upload certificate images/PDFs when available.</p>
                </div>
                <div class="content-card">
                    <h3 class="h4 fw-bold section-title">Achievements</h3>
                    <ul class="achievement-list"><?php foreach ($member['achievements'] as $achievement): ?><li><?= esc($achievement) ?></li><?php endforeach; ?></ul>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="content-card contact-card">
                    <h3 class="h5 fw-bold section-title">Personal Information</h3>
                    <div class="info-line"><i class="fa-solid fa-graduation-cap"></i>
                        <div><small>Year Level</small>
                            <div><?= esc($member['year']) ?></div>
                        </div>
                    </div>
                    <div class="info-line"><i class="fa-solid fa-location-dot"></i>
                        <div><small>Location</small>
                            <div><?= esc($member['location']) ?></div>
                        </div>
                    </div>
                    <div class="info-line"><i class="fa-solid fa-envelope"></i>
                        <div><small>Email</small>
                            <div class="text-break"><?= esc($member['email']) ?></div>
                        </div>
                    </div>
                    <div class="info-line"><i class="fa-solid fa-phone"></i>
                        <div><small>Phone</small>
                            <div><?= esc($member['phone']) ?></div>
                        </div>
                    </div>
                    <hr><a class="btn btn-outline-primary rounded-pill w-100 mb-2" target="_blank" rel="noopener" href="<?= esc($member['facebook']) ?>"><i class="fa-brands fa-facebook me-2"></i>Facebook</a>
                    <a class="btn btn-outline-dark rounded-pill w-100" target="_blank" rel="noopener" href="<?= esc($member['github']) ?>"><i class="fa-brands fa-github me-2"></i>GitHub</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>