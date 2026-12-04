<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Grading & Class Rosters</h5>
        <p class="text-muted small mb-0">Select a class offering to encode Prelim, Midterm, and Final grades.</p>
    </div>

    <form method="get" action="<?= site_url('grades') ?>" class="d-flex gap-2">
        <select name="term_id" class="form-select form-select-sm" style="width: 220px;">
            <option value="">All School Years & Terms</option>
            <?php foreach ($terms as $t): ?>
                <option value="<?= $t['id'] ?>" <?= ($termId ?? '') == $t['id'] ? 'selected' : '' ?>>
                    <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Filter</button>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Level / Program</th>
                    <th>Term</th>
                    <th>Instructor</th>
                    <th>Schedule & Room</th>
                    <th class="text-center">Students</th>
                    <th class="text-end">Gradebook</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($loads)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5 small">
                            No assigned classes found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($loads as $l): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-brand small"><?= esc($l['subject_code']) ?></div>
                                <div class="small"><?= esc($l['subject_name']) ?></div>
                            </td>
                            <td class="small">
                                <?= esc($l['level_name']) ?><?= ! empty($l['program_code']) ? ' • ' . esc($l['program_code']) : '' ?>
                            </td>
                            <td class="small">
                                <div><?= esc($l['semester']) ?></div>
                                <div class="text-muted" style="font-size: 0.72rem;">SY <?= esc($l['school_year']) ?></div>
                            </td>
                            <td class="small fw-semibold"><?= esc($l['teacher_name'] ?? 'Unassigned') ?></td>
                            <td class="small text-muted">
                                <?= esc($l['schedule'] ?: 'TBA') ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-brand-tint rounded-pill"><?= (int) $l['student_count'] ?></span>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('grades/class/' . $l['id']) ?>" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil-square me-1"></i> Encode Grades
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>