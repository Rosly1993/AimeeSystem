<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">My Subjects & Grades</h5>
        <p class="text-muted small mb-0">
            Student ID: <strong class="text-dark"><?= esc($student['student_no']) ?></strong>
            <?= $student['lrn'] ? ' • LRN: ' . esc($student['lrn']) : '' ?>
        </p>
    </div>

    <?php if (count($enrollments) > 1): ?>
        <form method="get" action="<?= site_url('my-enrollment') ?>">
            <select name="enrollment_id" class="form-select form-select-sm" onchange="this.form.submit()">
                <?php foreach ($enrollments as $enr): ?>
                    <option value="<?= $enr['id'] ?>" <?= $selectedEnrollment['id'] == $enr['id'] ? 'selected' : '' ?>>
                        <?= esc("SY {$enr['school_year']} — {$enr['semester']} ({$enr['level_name']})") ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    <?php endif; ?>
</div>

<?php if (! $selectedEnrollment): ?>
    <div class="card">
        <div class="card-body text-center py-5 text-muted">
            You do not have an active enrollment record yet. Please visit the Registrar's Office.
        </div>
    </div>
<?php else: ?>
    <?php $totalUnits = array_sum(array_column($taggedSubjects, 'units')); ?>

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row g-3 align-items-center">
                <div class="col-md-3">
                    <div class="text-muted small">Enrollment No.</div>
                    <div class="fw-bold text-brand"><?= esc($selectedEnrollment['enrollment_no']) ?></div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Grade / Year Level</div>
                    <div class="fw-semibold">
                        <?= esc($selectedEnrollment['level_name']) ?>
                        <?= $selectedEnrollment['program_code'] ? " ({$selectedEnrollment['program_code']})" : '' ?>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">School Year & Term</div>
                    <div class="fw-semibold"><?= esc("{$selectedEnrollment['semester']} • SY {$selectedEnrollment['school_year']}") ?></div>
                </div>
                <div class="col-md-3 text-md-end d-flex flex-wrap justify-content-md-end align-items-center gap-2">
                    <span class="badge bg-brand-tint rounded-pill px-3 py-2">
                        Status: <?= esc($selectedEnrollment['status']) ?>
                    </span>
                    <a href="<?= site_url('print/cor/' . $selectedEnrollment['id']) ?>" target="_blank" class="btn btn-sm btn-light border fw-semibold">
                        <i class="bi bi-printer text-brand me-1"></i> Print COR
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold small">Official Study Load & Grades</span>
            <span class="small fw-semibold text-muted">Total Units: <strong class="text-dark"><?= number_format($totalUnits, 1) ?></strong></span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject Description</th>
                        <th>Units</th>
                        <th>Schedule & Room</th>
                        <th>Instructor</th>
                        <th class="text-center">Prelim</th>
                        <th class="text-center">Midterm</th>
                        <th class="text-center">Finals</th>
                        <th class="text-center">Final Grade</th>
                        <th class="text-end">Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($taggedSubjects)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5 small">
                                No subjects have been tagged to your enrollment yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($taggedSubjects as $sub): ?>
                            <?php
                                $remarks = $sub['remarks'] ?? '';
                                $remBadge = match ($remarks) {
                                    'Passed'            => 'bg-success-subtle text-success border border-success-subtle',
                                    'Failed', 'Dropped' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    'INC'               => 'bg-gold-tint border border-warning-subtle',
                                    default             => 'bg-light text-muted border',
                                };
                            ?>
                            <tr>
                                <td class="fw-bold text-brand"><?= esc($sub['subject_code']) ?></td>
                                <td class="fw-medium small"><?= esc($sub['subject_name']) ?></td>
                                <td class="small"><?= esc($sub['units']) ?></td>
                                <td>
                                    <div class="small"><?= esc($sub['schedule'] ?: 'TBA') ?></div>
                                    <div class="text-muted" style="font-size: 0.74rem;">Room: <?= esc($sub['room'] ?: 'TBA') ?></div>
                                </td>
                                <td class="small"><?= esc($sub['teacher_name'] ?? 'TBA') ?></td>
                                <td class="text-center small text-muted">
                                    <?= isset($sub['prelim_grade']) && $sub['prelim_grade'] !== null ? number_format((float) $sub['prelim_grade'], 2) : '—' ?>
                                </td>
                                <td class="text-center small text-muted">
                                    <?= isset($sub['midterm_grade']) && $sub['midterm_grade'] !== null ? number_format((float) $sub['midterm_grade'], 2) : '—' ?>
                                </td>
                                <td class="text-center small text-muted">
                                    <?= isset($sub['final_term_grade']) && $sub['final_term_grade'] !== null ? number_format((float) $sub['final_term_grade'], 2) : '—' ?>
                                </td>
                                <td class="text-center fw-bold">
                                    <?= isset($sub['final_grade']) && $sub['final_grade'] !== null ? number_format((float) $sub['final_grade'], 2) : '<span class="text-muted fw-normal small">—</span>' ?>
                                </td>
                                <td class="text-end">
                                    <span class="badge rounded-pill <?= $remBadge ?>"><?= esc($remarks ?: 'In Progress') ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>