<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Student Subject Tagging</h5>
    <p class="text-muted small mb-0">Select an enrolled student to auto-tag block subjects or add individual classes.</p>
</div>

<!-- Student Enrollment Picker -->
<div class="card mb-4">
    <div class="card-body p-4">
        <form method="get" action="<?= site_url('subject-tagging') ?>" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label class="form-label small fw-semibold">Select Enrolled Student</label>
                <select name="enrollment_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Choose an Active Enrollment Record --</option>
                    <?php foreach ($enrollments as $enr): ?>
                        <option value="<?= $enr['id'] ?>" <?= ($selectedEnrollment['id'] ?? '') == $enr['id'] ? 'selected' : '' ?>>
                            <?= esc("{$enr['enrollment_no']} | {$enr['last_name']}, {$enr['first_name']} — {$enr['level_name']}" . ($enr['program_code'] ? " ({$enr['program_code']})" : '') . " [{$enr['semester']} SY {$enr['school_year']}]") ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Load Student</button>
            </div>
        </form>
    </div>
</div>

<?php if ($selectedEnrollment): ?>
    <?php
        $totalUnits = array_sum(array_column($taggedSubjects, 'units'));
        $taggedLoadIds = array_column($taggedSubjects, 'teacher_load_id');
    ?>
    <div class="row g-4">
        <!-- Left: Available Offerings to Tag -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold small">Available Class Offerings</span>
                    <form action="<?= site_url('subject-tagging/auto-block') ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="enrollment_id" value="<?= $selectedEnrollment['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-magic me-1"></i> Auto-Tag Block
                        </button>
                    </form>
                </div>
                <div class="card-body p-3">
                    <?php if (empty($availableLoads)): ?>
                        <div class="text-center text-muted small py-4">
                            No teacher loads exist yet for <strong><?= esc($selectedEnrollment['semester']) ?></strong>.
                            <div class="mt-2">
                                <a href="<?= site_url('teacher-loads') ?>" class="text-brand fw-semibold">Assign Teacher Loads first →</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($availableLoads as $load): ?>
                                <?php $alreadyTagged = in_array($load['id'], $taggedLoadIds); ?>
                                <div class="list-group-item px-1 py-3 d-flex justify-content-between align-items-center gap-2">
                                    <div>
                                        <div class="fw-bold small">
                                            <?= esc($load['subject_code']) ?>
                                            <span class="text-muted fw-normal">(<?= esc($load['units']) ?>u)</span>
                                        </div>
                                        <div class="small"><?= esc($load['subject_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            <?= esc($load['teacher_name'] ?? 'TBA') ?> • <?= esc($load['schedule']) ?>
                                        </div>
                                    </div>

                                    <?php if ($alreadyTagged): ?>
                                        <span class="badge bg-light text-secondary border">Tagged</span>
                                    <?php else: ?>
                                        <form action="<?= site_url('subject-tagging/tag') ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="enrollment_id" value="<?= $selectedEnrollment['id'] ?>">
                                            <input type="hidden" name="teacher_load_id" value="<?= $load['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-primary">+ Tag</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Student's Official Study Load -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Official Study Load</span>
                        <span class="text-muted small ms-2">• <?= esc($selectedEnrollment['last_name'] . ', ' . $selectedEnrollment['first_name']) ?></span>
                    </div>
                    <span class="badge bg-brand-tint px-3 py-2">Total Units: <?= number_format($totalUnits, 1) ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Subject Description</th>
                                <th>Units</th>
                                <th>Schedule & Teacher</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($taggedSubjects)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-5">
                                        No subjects tagged yet. Use <strong>Auto-Tag Block</strong> or click <strong>+ Tag</strong> on the left.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($taggedSubjects as $ts): ?>
                                    <tr>
                                        <td class="fw-bold text-brand"><?= esc($ts['subject_code']) ?></td>
                                        <td class="small fw-medium"><?= esc($ts['subject_name']) ?></td>
                                        <td class="small"><?= esc($ts['units']) ?></td>
                                        <td>
                                            <div class="small"><?= esc($ts['schedule']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;"><?= esc($ts['teacher_name'] ?? 'TBA') ?></div>
                                        </td>
                                        <td class="text-end">
                                            <form action="<?= site_url('subject-tagging/untag/' . $ts['id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>