<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <a href="<?= site_url('grades') ?>" class="text-decoration-none small text-muted">← Back to Class Rosters</a>
        <h5 class="fw-bold mb-1 mt-1" style="letter-spacing: -0.02em;">
            <?= esc($load['subject_code']) ?> — <?= esc($load['subject_name']) ?>
        </h5>
        <p class="text-muted small mb-0">
            SY <?= esc($load['school_year']) ?> (<?= esc($load['semester']) ?>) •
            Instructor: <strong><?= esc($load['teacher_name'] ?? 'Unassigned') ?></strong> •
            Schedule: <?= esc($load['schedule'] ?: 'TBA') ?>
        </p>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold small">Enrolled Student Grade Sheet (<?= count($roster) ?> Students)</span>
        <span class="text-muted" style="font-size: 0.74rem;">Passing Grade: <strong>75.00</strong> • Final Grade auto-calculates from entered periods</span>
    </div>

    <form action="<?= site_url('grades/save/' . $load['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student No.</th>
                        <th>Student Name</th>
                        <th style="width: 115px;">Prelim</th>
                        <th style="width: 115px;">Midterm</th>
                        <th style="width: 115px;">Finals</th>
                        <th class="text-center" style="width: 115px;">Final Grade</th>
                        <th style="width: 135px;">Special Status</th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($roster)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5 small">
                                No students tagged in this class yet. Use <strong>Subject Tagging</strong> to enroll students into this subject.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($roster as $stu): ?>
                            <?php
                                $remarks = $stu['remarks'] ?? '';
                                $remBadge = match ($remarks) {
                                    'Passed'          => 'bg-success-subtle text-success border border-success-subtle',
                                    'Failed', 'Dropped' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                    'INC'             => 'bg-gold-tint border border-warning-subtle',
                                    default           => 'bg-light text-muted border',
                                };
                            ?>
                            <tr>
                                <td class="fw-bold text-brand small"><?= esc($stu['student_no']) ?></td>
                                <td class="fw-semibold small"><?= esc($stu['last_name'] . ', ' . $stu['first_name']) ?></td>
                                <td>
                                    <input type="number" step="0.01" min="50" max="100"
                                           name="grades[<?= $stu['id'] ?>][prelim_grade]"
                                           value="<?= esc($stu['prelim_grade'] ?? '') ?>"
                                           class="form-control form-control-sm text-center" placeholder="—">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="50" max="100"
                                           name="grades[<?= $stu['id'] ?>][midterm_grade]"
                                           value="<?= esc($stu['midterm_grade'] ?? '') ?>"
                                           class="form-control form-control-sm text-center" placeholder="—">
                                </td>
                                <td>
                                    <input type="number" step="0.01" min="50" max="100"
                                           name="grades[<?= $stu['id'] ?>][final_term_grade]"
                                           value="<?= esc($stu['final_term_grade'] ?? '') ?>"
                                           class="form-control form-control-sm text-center" placeholder="—">
                                </td>
                                <td class="text-center fw-bold">
                                    <?= $stu['final_grade'] !== null ? number_format((float) $stu['final_grade'], 2) : '—' ?>
                                </td>
                                <td>
                                    <select name="grades[<?= $stu['id'] ?>][remarks_override]" class="form-select form-select-sm">
                                        <option value="">Auto</option>
                                        <option value="INC" <?= $remarks === 'INC' ? 'selected' : '' ?>>INC</option>
                                        <option value="Dropped" <?= $remarks === 'Dropped' ? 'selected' : '' ?>>Dropped</option>
                                    </select>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?= $remBadge ?>"><?= esc($remarks ?: 'Pending') ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (! empty($roster)): ?>
            <div class="card-footer bg-white d-flex justify-content-end py-3 px-4">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check2-circle me-1"></i> Save & Compute Grades
                </button>
            </div>
        <?php endif; ?>
    </form>
</div>
<?= $this->endSection() ?>