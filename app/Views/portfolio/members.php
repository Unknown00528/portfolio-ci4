<?= $this->extend('portfolio/layout') ?>
<?= $this->section('content') ?>
<section class="page-banner">
    <div class="container"><span class="eyebrow">OUR PEOPLE</span>
        <h1 class="fw-bold display-5 mt-2">Team Members</h1>
        <p class="text-secondary mb-0">Choose a member to view their individual portfolio.</p>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="row g-4">
            <?php foreach (($members ?? []) as $member): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="member-card h-100">
                         <img
                            src="<?= base_url($member['image']) ?>"
                            alt="<?= esc($member['name']) ?>"
                            class="member-avatar member-photo"
                        >
                        <h4 class="fw-bold mt-3"><?= esc($member['name']) ?></h4>
                        <p class="text-primary fw-semibold"><?= esc($member['role']) ?></p>
                        <p class="text-secondary small"><?= esc($member['location']) ?></p><a href="<?= site_url('member/' . $member['id']) ?>" class="btn btn-primary rounded-pill w-100">View Full Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>