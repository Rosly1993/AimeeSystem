<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Enroll Student</span>
        <a href="<?= site_url('enrollments') ?>" class="btn btn-sm btn-light border fw-semibold">Back to Enrollments</a>
    </div>

    <div class="card-body p-4">
        <?php if (empty($students)): ?>
            <div class="text-center py-4">
                <p class="text-muted mb-3">No student records exist yet. Register a student first before enrolling.</p>
                <a href="<?= site_url('students/create') ?>" class="btn btn-primary">Register First Student</a>
            </div>
        <?php else: ?>
            <form action="<?= site_url('enrollments/store') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Select Student *</label>
                        <select name="student_id" id="student_id" class="form-select" required>
                            <option value="">-- Choose Student --</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?= $s['id'] ?>" data-type="<?= esc($s['student_type']) ?>" <?= old('student_id') == $s['id'] ? 'selected' : '' ?>>
                                    <?= esc("{$s['student_no']} — {$s['last_name']}, {$s['first_name']} ({$s['student_type']})") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">School Year & Semester / Term *</label>
                        <select name="academic_year_id" id="academic_year_id" class="form-select" required>
                            <?php $defaultTermId = old('academic_year_id', $activeTerm['id'] ?? ''); ?>
                            <?php foreach ($terms as $t): ?>
                                <option value="<?= $t['id'] ?>" data-sem="<?= esc($t['semester']) ?>" <?= $defaultTermId == $t['id'] ? 'selected' : '' ?>>
                                    <?= esc("SY {$t['school_year']} — {$t['semester']}") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Classification *</label>
                        <select name="enrollment_type" id="enrollment_type" class="form-select" required>
                            <option value="New">New</option>
                            <option value="Old">Old / Continuing</option>
                            <option value="Transferee">Transferee</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Grade / Year Level *</label>
                        <select name="grade_level_id" id="grade_level_id" class="form-select" required>
                            <option value="">-- Choose Level --</option>
                            <?php
                                $grouped = [];
                                foreach ($gradeLevels as $gl) {
                                    $grouped[$gl['department']][] = $gl;
                                }
                            ?>
                            <?php foreach ($grouped as $dept => $items): ?>
                                <optgroup label="<?= esc($dept) ?>">
                                    <?php foreach ($items as $item): ?>
                                        <option value="<?= $item['id'] ?>" data-dept="<?= esc($dept) ?>" <?= old('grade_level_id') == $item['id'] ? 'selected' : '' ?>>
                                            <?= esc($item['level_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4" id="program_wrapper" style="display: none;">
                        <label class="form-label small fw-semibold">Strand / Course Program *</label>
                        <select name="program_id" id="program_id" class="form-select">
                            <option value="">-- Choose Strand / Course --</option>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p['id'] ?>" data-dept="<?= esc($p['department']) ?>" <?= old('program_id') == $p['id'] ? 'selected' : '' ?>>
                                    <?= esc("{$p['code']} — {$p['name']}") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Section <span class="text-muted">(Optional)</span></label>
                        <select name="section_id" id="section_id" class="form-select">
                            <option value="">-- Unassigned / TBA --</option>
                            <?php foreach ($sections as $sec): ?>
                                <option value="<?= $sec['id'] ?>" data-level="<?= $sec['grade_level_id'] ?>">
                                    <?= esc($sec['section_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Initial Status</label>
                        <select name="status" class="form-select">
                            <option value="Pending">Pending (For Subject Tagging / Assessment)</option>
                            <option value="Assessed">Assessed (Ready for Payment)</option>
                            <option value="Enrolled">Enrolled (Officially Enrolled)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Registrar Remarks</label>
                        <input type="text" name="remarks" class="form-control" placeholder="e.g., Summer remedial class, Form 137 / TOR pending" value="<?= old('remarks') ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">Save Enrollment</button>
            </form>
        <?php endif; ?>
    </div>
</div>

<script>
    const studentSelect = document.getElementById('student_id');
    const typeSelect    = document.getElementById('enrollment_type');
    const termSelect    = document.getElementById('academic_year_id');
    const levelSelect   = document.getElementById('grade_level_id');
    const programWrap   = document.getElementById('program_wrapper');
    const programSelect = document.getElementById('program_id');
    const sectionSelect = document.getElementById('section_id');

    studentSelect?.addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const studentType = selectedOption.getAttribute('data-type');
        if (studentType) {
            typeSelect.value = studentType;
        }
    });

    function handleLevelChange() {
        const selectedOption = levelSelect.options[levelSelect.selectedIndex];
        const dept = selectedOption ? selectedOption.getAttribute('data-dept') : '';
        const levelId = levelSelect.value;

        if (dept === 'Senior High' || dept === 'College') {
            programWrap.style.display = 'block';
            programSelect.setAttribute('required', 'required');

            Array.from(programSelect.options).forEach(opt => {
                if (!opt.value) return;
                opt.hidden = opt.getAttribute('data-dept') !== dept;
            });
            if (programSelect.selectedOptions[0]?.hidden) {
                programSelect.value = '';
            }
        } else {
            programWrap.style.display = 'none';
            programSelect.removeAttribute('required');
            programSelect.value = '';

            // Auto-suggest Full Year for Daycare to Grade 10 unless Summer is chosen
            if (dept && termSelect.selectedOptions[0]?.getAttribute('data-sem') !== 'Summer') {
                const fullYearOpt = Array.from(termSelect.options).find(o => o.getAttribute('data-sem') === 'Full Year');
                if (fullYearOpt) termSelect.value = fullYearOpt.value;
            }
        }

        Array.from(sectionSelect.options).forEach(opt => {
            if (!opt.value) return;
            opt.hidden = opt.getAttribute('data-level') !== levelId;
        });
        if (sectionSelect.selectedOptions[0]?.hidden) {
            sectionSelect.value = '';
        }
    }

    levelSelect?.addEventListener('change', handleLevelChange);
    handleLevelChange();
</script>
<?= $this->endSection() ?>