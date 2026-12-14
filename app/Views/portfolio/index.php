<?= $this->extend('portfolio/layout') ?>
<?= $this->section('content') ?>
<?php $members = $members ?? []; ?>
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center min-vh-50 g-5">
            <div class="col-lg-7">
                <span class="eyebrow"><i class="fa-solid fa-users me-2"></i>BS INFORMATION SYSTEMS</span>
                <h1 class="display-3 fw-bold mt-3">Three minds.<br><span class="gradient-text">One team.</span></h1>
                <p class="lead text-secondary mt-3 mb-4">Welcome to our team portfolio. Get to know our members, explore their skills, projects, achievements, and certificates.</p>
                <a class="btn btn-primary btn-lg rounded-pill px-4" href="<?= site_url('members') ?>">Explore Members <i class="fa-solid fa-arrow-right ms-2"></i></a>
            </div>
            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="hero-orb orb-one"></div>
                    <div class="hero-orb orb-two"></div>
                    <div class="hero-card-content">
                        <div class="mini-label">OUR TEAM</div>
                        <div class="display-1 fw-bold">03</div>
                        <p class="mb-0">Members • Skills • Projects</p>
                        <div class="avatar-stack mt-4">
                            <?php foreach ($members as $member): ?><span><?= esc($member['initials']) ?></span><?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="section-heading text-center mb-5"><span class="eyebrow">GET TO KNOW US</span>
            <h2 class="fw-bold mt-2">Meet the Members</h2>
            <p class="text-secondary">Select a profile to view that member's complete details.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($members as $member): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="member-card h-100">
                        <img
                            src="<?= base_url($member['image']) ?>"
                            alt="<?= esc($member['name']) ?>"
                            class="member-avatar member-photo"
                        >
                        <h4 class="fw-bold mt-3 mb-1"><?= esc($member['name']) ?></h4>
                        <div class="text-primary fw-semibold mb-2"><?= esc($member['role']) ?></div>
                        <p class="text-secondary small"><?= esc($member['course']) ?> · <?= esc($member['school']) ?></p>
                        <a class="btn btn-outline-primary rounded-pill w-100 mt-2" href="<?= site_url('member/' . $member['id']) ?>">Full Details <i class="fa-solid fa-arrow-right ms-2"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="cta-section">
    <div class="container text-center py-5">
        <h2 class="fw-bold">Ideas become better when we build together.</h2>
        <p class="text-secondary mb-0">Explore our work and discover what each member can contribute.</p>
    </div>
</section>
<?= $this->endSection() ?>