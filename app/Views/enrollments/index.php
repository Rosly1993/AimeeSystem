<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Enrollment Records</h5>
        <p class="text-muted small mb-0">Manage student enrollments across Full Year, 1st/2nd Semester, and Summer terms.</p>
    </div>

    <a href="<?= site_url('enrollments/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Enroll Student
    </a>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="get" action="<?= site_url('enrollments') ?>" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control form-control-sm" style="width: 220px;" placeholder="Enrollment No, Student ID, Name...">

            <select name="term_id" class="form-select form-select-sm" style="width: 210px;">
                <option value="">All School Years & Terms</option>
                <?php foreach ($terms as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= ($termId ?? '') == $t['id'] ? 'selected' : '' ?>>
                        <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="status" class="form-select form-select-sm" style="width: 145px;">
                <option value="">All Statuses</option>
                <?php foreach (['Pending', 'Assessed', 'Enrolled', 'Cancelled'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Filter</button>
            <a href="<?= site_url('export/enrollments') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
                <i class="bi bi-file-earmark-excel text-success me-1"></i> Export Excel
            </a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Enrollment No.</th>
                    <th>Student</th>
                    <th>Term / Semester</th>
                    <th>Department & Level</th>
                    <th>Strand / Course</th>
                    <th>Status</th>
                    <th class="text-end">Quick Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($enrollments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            No enrollments found. Click <strong>Enroll Student</strong> to begin.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($enrollments as $e): ?>
                        <tr>
                            <td class="fw-semibold text-brand"><?= esc($e['enrollment_no']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($e['last_name'] . ', ' . $e['first_name']) ?></div>
                                <div class="text-muted small"><?= esc($e['student_no']) ?> • <?= esc($e['enrollment_type']) ?></div>
                            </td>
                            <td>
                                <div class="fw-medium small"><?= esc($e['semester']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">SY <?= esc($e['school_year']) ?></div>
                            </td>
                            <td>
                                <div class="fw-medium"><?= esc($e['level_name']) ?></div>
                                <div class="text-muted small"><?= esc($e['department']) ?></div>
                            </td>
                            <td>
                                <?= $e['program_code'] ? '<span class="badge bg-light text-dark border">' . esc($e['program_code']) . '</span>' : '<span class="text-muted small">N/A</span>' ?>
                            </td>
                            <td>
                                <?php
                                    $statusBadge = match($e['status']) {
                                        'Enrolled'  => 'bg-success-subtle text-success border border-success-subtle',
                                        'Assessed'  => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                        'Cancelled' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        default     => 'bg-brand-tint border border-warning-subtle',
                                    };
                                ?>
                                <span class="badge rounded-pill <?= $statusBadge ?>"><?= esc($e['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="<?= site_url('print/cor/' . $e['id']) ?>" target="_blank" class="btn btn-sm btn-light border" title="Print Certificate of Registration">
                                        <i class="bi bi-printer text-brand me-1"></i> COR
                                    </a>
                                    <form action="<?= site_url('enrollments/status/' . $e['id']) ?>" method="post" class="d-inline-flex">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm" style="width: 118px;" onchange="this.form.submit()">
                                            <?php foreach (['Pending', 'Assessed', 'Enrolled', 'Cancelled'] as $st): ?>
                                                <option value="<?= $st ?>" <?= $e['status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager): ?>
        <div class="card-footer bg-white border-top">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>