<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('role'); ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Teacher Load Assigning</h5>
        <p class="text-muted small mb-0">Assign faculty members, schedules, and rooms across Daycare, K–12, and College subjects.</p>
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
                                <div class="text-muted" style="font-size: 0.75rem;">Room: <?= esc($l['room'] ?: 'TBA') ?></div>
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

<!-- Modal 1: Assign Teacher Load -->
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
                            <option value="<?= $t['id'] ?>"><?= esc("SY {$t['school_year']} — {$t['semester']}") ?></option>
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
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Faculty / Teacher *</label>
                    <select name="teacher_id" class="form-select" required>
                        <option value="">-- Choose Teacher --</option>
                        <?php foreach ($teachers as $teach): ?>
                            <option value="<?= $teach['id'] ?>"><?= esc($teach['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold">Schedule</label>
                        <input type="text" name="schedule" class="form-control" placeholder="e.g., MWF 8:00-9:00 AM">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Room</label>
                        <input type="text" name="room" class="form-control" placeholder="e.g., Room 204">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Load</button>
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