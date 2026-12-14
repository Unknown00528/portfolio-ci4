<?= $this->extend('portfolio/layout') ?>
<?= $this->section('content') ?>
<section class="page-banner">
    <div class="container">
        <span class="eyebrow">ADMINISTRATION</span>
        <h1 class="fw-bold display-5 mt-2"><?= esc($title ?? 'Employee Dashboard') ?></h1>
    </div>
</section>
<section class="section-space">
    <div class="container">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Position</th>
                        <th scope="col">Office</th>
                        <th scope="col">Age</th>
                        <th scope="col">Start Date</th>
                        <th scope="col">Salary</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($employees ?? []) as $employee): ?>
                        <tr>
                            <td><?= esc($employee['name']) ?></td>
                            <td><?= esc($employee['position']) ?></td>
                            <td><?= esc($employee['office']) ?></td>
                            <td><?= esc($employee['age']) ?></td>
                            <td><?= esc($employee['start_date']) ?></td>
                            <td><?= esc($employee['salary']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
