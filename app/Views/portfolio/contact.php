<?= $this->extend('portfolio/layout') ?>
<?= $this->section('content') ?>
<section class="page-banner">
    <div class="container"><span class="eyebrow">GET IN TOUCH</span>
        <h1 class="display-5 fw-bold mt-2">Contact Our Team</h1>
        <p class="text-secondary">Reach out through the contact details listed on each member's profile.</p>
    </div>
</section>
<section class="section-space">
    <div class="container text-center">
        <div class="content-card"><i class="fa-solid fa-envelope-open-text display-4 text-primary mb-3"></i>
            <h3 class="fw-bold">Let's Connect</h3>
            <p class="text-secondary">Visit the Members page and open a profile to see individual contact information and social links.</p><a href="<?= site_url('members') ?>" class="btn btn-primary rounded-pill px-4">View Members</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>