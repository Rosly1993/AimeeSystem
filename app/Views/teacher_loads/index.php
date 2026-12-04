<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('role'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Teacher Load & Room Availability</h5>
        <p class="text-muted small mb-0">Check faculty and classroom availability, prevent double-bookings, and assign class schedules.</p>
    </div>

    <?php if (in_array($role, ['admin', 'registrar'])): ?>
        <div class="d-flex gap-2">
            <button class="btn btn-light border btn-sm px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#newSubjectModal">
                <i class="bi bi-book me-1"></i> + Add Subject
            </button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#assignLoadModal">
                <i class="bi bi-plus-lg me-1"></i> Assign Teacher Load
            </button>
        </div>
    <?php endif; ?>
</div>

<?php if (in_array($role, ['admin', 'registrar'])): ?>
    <!-- Real-Time Availability Checker Card -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="fw-bold small"><i class="bi bi-calendar-check text-brand me-1"></i> Check Teacher & Room Availability</span>
            <?php if ($availability): ?>
                <a href="<?= site_url('teacher-loads') ?>" class="small text-muted text-decoration-none">Clear Check</a>
            <?php endif; ?>
        </div>
        <div class="card-body p-4">
            <form method="get" action="<?= site_url('teacher-loads') ?>" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">School Year & Term</label>
                    <select name="check_term" class="form-select form-select-sm" required>
                        <?php foreach ($terms as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= ($availability['checkTerm'] ?? '') == $t['id'] ? 'selected' : '' ?>>
                                <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Days</label>
                    <select name="check_days" class="form-select form-select-sm" required>
                        <?php
                            $dayOptions = [
                                'MWF' => 'MWF (Mon / Wed / Fri)',
                                'TTH' => 'TTH (Tue / Thu)',
                                'M-F' => 'M-F (Daily Mon–Fri)',
                                'SAT' => 'SAT (Saturday Only)',
                            ];
                        ?>
                        <?php foreach ($dayOptions as $code => $label): ?>
                            <option value="<?= $code ?>" <?= ($availability['checkDays'] ?? '') === $code ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Start Time</label>
                    <input type="time" name="check_start" class="form-control form-control-sm" value="<?= esc($availability['checkStart'] ?? '08:00') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">End Time</label>
                    <input type="time" name="check_end" class="form-control form-control-sm" value="<?= esc($availability['checkEnd'] ?? '09:00') ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-sm btn-primary w-100">Check Slot</button>
                </div>
            </form>

            <?php if ($availability): ?>
                <div class="row g-3 mt-3 pt-3 border-top">
                    <!-- Room Availability Status -->
                    <div class="col-md-6">
                        <div class="fw-bold small text-uppercase text-muted mb-2" style="font-size: 0.72rem;">Room Availability</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($rooms as $rm): ?>
                                <?php $conflict = $availability['busyRooms'][(int) $rm['id']] ?? null; ?>
                                <?php if ($conflict): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-2" title="Occupied by <?= esc($conflict) ?>">
                                        <i class="bi bi-x-circle me-1"></i> <?= esc($rm['room_code']) ?> (Busy: <?= esc($conflict) ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-2">
                                        <i class="bi bi-check-circle me-1"></i> <?= esc($rm['room_code']) ?> — Available
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Teacher Availability Status -->
                    <div class="col-md-6">
                        <div class="fw-bold small text-uppercase text-muted mb-2" style="font-size: 0.72rem;">Faculty Availability</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($teachers as $teach): ?>
                                <?php $conflict = $availability['busyTeachers'][(int) $teach['id']] ?? null; ?>
                                <?php if ($conflict): ?>
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle py-2 px-2" title="Teaching <?= esc($conflict) ?>">
                                        <i class="bi bi-x-circle me-1"></i> <?= esc($teach['full_name']) ?> (Busy: <?= esc($conflict) ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle py-2 px-2">
                                        <i class="bi bi-check-circle me-1"></i> <?= esc($teach['full_name']) ?> — Available
                                    </span>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Assigned Loads Directory -->
<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="get" action="<?= site_url('teacher-loads') ?>" class="d-flex flex-wrap gap-2">
            <select name="term_id" class="form-select form-select-sm" style="width: 220px;">
                <option value="">All Terms & Semesters</option>
                <?php foreach ($terms as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= ($termId ?? '') == $t['id'] ? 'selected' : '' ?>>
                        <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <?php if ($role !== 'teacher'): ?>
                <select name="teacher_id" class="form-select form-select-sm" style="width: 200px;">
                    <option value="">All Faculty</option>
                    <?php foreach ($teachers as $teach): ?>
                        <option value="<?= $teach['id'] ?>" <?= ($teacherId ?? '') == $teach['id'] ? 'selected' : '' ?>>
                            <?= esc($teach['full_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Level / Program</th>
                    <th>Term</th>
                    <th>Assigned Teacher</th>
                    <th>Schedule & Room</th>
                    <?php if (in_array($role, ['admin', 'registrar'])): ?>
                        <th class="text-end">Action</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($loads)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            No teacher loads assigned yet. Click <strong>Assign Teacher Load</strong> to create a class offering.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($loads as $l): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-brand"><?= esc($l['subject_code']) ?></div>
                                <div class="small"><?= esc($l['subject_name']) ?> <span class="text-muted">(<?= esc($l['units']) ?> units)</span></div>
                            </td>
                            <td>
                                <div class="small fw-medium"><?= esc($l['level_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <?= esc($l['department']) ?><?= $l['program_code'] ? ' • ' . esc($l['program_code']) : '' ?>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-medium"><?= esc($l['semester']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">SY <?= esc($l['school_year']) ?></div>
                            </td>
                            <td class="fw-semibold"><?= esc($l['teacher_name'] ?? 'Unassigned') ?></td>
                            <td>
                                <div class="small fw-medium"><?= esc($l['schedule'] ?: 'TBA') ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    Room: <?= esc(! empty($l['room_code']) ? "{$l['room_code']} ({$l['room_name']})" : ($l['room'] ?? 'TBA')) ?>
                                </div>
                            </td>
                            <?php if (in_array($role, ['admin', 'registrar'])): ?>
                                <td class="text-end">
                                    <form action="<?= site_url('teacher-loads/delete/' . $l['id']) ?>" method="post" onsubmit="return confirm('Remove this teacher load?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal 1: Assign Teacher Load (with Conflict Detection) -->
<div class="modal fade" id="assignLoadModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= site_url('teacher-loads/store') ?>" method="post" class="modal-content border-0 shadow">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Assign Teacher Load</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">School Year & Term *</label>
                    <select name="academic_year_id" class="form-select" required>
                        <?php foreach ($terms as $t): ?>
                            <option value="<?= $t['id'] ?>" <?= ($availability['checkTerm'] ?? '') == $t['id'] ? 'selected' : '' ?>>
                                <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Subject *</label>
                    <select name="subject_id" class="form-select" required>
                        <option value="">-- Choose Subject --</option>
                        <?php foreach ($subjects as $sub): ?>
                            <option value="<?= $sub['id'] ?>">
                                <?= esc("{$sub['subject_code']} — {$sub['subject_name']} ({$sub['level_name']}" . ($sub['program_code'] ? " / {$sub['program_code']}" : '') . ")") ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Days *</label>
                        <select name="days" class="form-select" required>
                            <option value="MWF" <?= ($availability['checkDays'] ?? '') === 'MWF' ? 'selected' : '' ?>>MWF</option>
                            <option value="TTH" <?= ($availability['checkDays'] ?? '') === 'TTH' ? 'selected' : '' ?>>TTH</option>
                            <option value="M-F" <?= ($availability['checkDays'] ?? '') === 'M-F' ? 'selected' : '' ?>>M-F (Daily)</option>
                            <option value="SAT" <?= ($availability['checkDays'] ?? '') === 'SAT' ? 'selected' : '' ?>>SAT</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Start Time *</label>
                        <input type="time" name="start_time" class="form-control" value="<?= esc($availability['checkStart'] ?? '08:00') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">End Time *</label>
                        <input type="time" name="end_time" class="form-control" value="<?= esc($availability['checkEnd'] ?? '09:00') ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Faculty / Teacher *</label>
                    <select name="teacher_id" class="form-select" required>
                        <option value="">-- Choose Teacher --</option>
                        <?php foreach ($teachers as $teach): ?>
                            <option value="<?= $teach['id'] ?>"><?= esc($teach['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Assigned Room *</label>
                    <select name="room_id" class="form-select" required>
                        <option value="">-- Choose Room --</option>
                        <?php foreach ($rooms as $rm): ?>
                            <option value="<?= $rm['id'] ?>"><?= esc("{$rm['room_code']} — {$rm['room_name']} ({$rm['capacity']} cap.)") ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Verify & Save Load</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Create Subject -->
<div class="modal fade" id="newSubjectModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= site_url('teacher-loads/subject/store') ?>" method="post" class="modal-content border-0 shadow">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Add Curriculum Subject</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Subject Code *</label>
                        <input type="text" name="subject_code" class="form-control" placeholder="e.g., MATH-101" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Units *</label>
                        <input type="number" step="0.5" name="units" class="form-control" value="3.0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Term *</label>
                        <select name="semester" class="form-select" required>
                            <option value="Full Year">Full Year</option>
                            <option value="1st Semester" selected>1st Sem</option>
                            <option value="2nd Semester">2nd Sem</option>
                            <option value="Summer">Summer</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Subject Description / Title *</label>
                    <input type="text" name="subject_name" class="form-control" placeholder="e.g., College Algebra" required>
                </div>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Grade / Year Level *</label>
                        <select name="grade_level_id" class="form-select" required>
                            <?php foreach ($gradeLevels as $gl): ?>
                                <option value="<?= $gl['id'] ?>"><?= esc("{$gl['department']} — {$gl['level_name']}") ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Strand / Course <span class="text-muted">(SHS/College)</span></label>
                        <select name="program_id" class="form-select">
                            <option value="">-- None / General --</option>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc("{$p['code']} ({$p['department']})") ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Subject</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>