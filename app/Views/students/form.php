<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-semibold"><?= esc($title) ?> — <span class="text-primary"><?= esc($studentNo) ?></span></span>
        <a href="<?= site_url('students') ?>" class="btn btn-sm btn-outline-secondary">Back to List</a>
    </div>

    <div class="card-body">
        <form action="<?= $student ? site_url('students/update/' . $student['id']) : site_url('students/store') ?>" method="post">
            <?= csrf_field() ?>

            <h6 class="text-muted text-uppercase small fw-bold mb-3">Classification & Identifiers</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Student Type *</label>
                    <select name="student_type" id="student_type" class="form-select" required>
                        <?php $selectedType = old('student_type', $student['student_type'] ?? 'New'); ?>
                        <option value="New" <?= $selectedType === 'New' ? 'selected' : '' ?>>New Student</option>
                        <option value="Old" <?= $selectedType === 'Old' ? 'selected' : '' ?>>Old / Continuing Student</option>
                        <option value="Transferee" <?= $selectedType === 'Transferee' ? 'selected' : '' ?>>Transferee</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">DepEd LRN <span class="text-muted">(Optional for Daycare/College)</span></label>
                    <input type="text" name="lrn" class="form-control" maxlength="20" value="<?= old('lrn', $student['lrn'] ?? '') ?>">
                </div>
            </div>

            <div id="transferee_fields" class="row g-3 mb-4 p-3 bg-warning-subtle rounded border border-warning-subtle" style="display: none;">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Previous School Attended *</label>
                    <input type="text" name="previous_school" id="previous_school" class="form-control" value="<?= old('previous_school', $student['previous_school'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Last Grade / Year Level Completed</label>
                    <input type="text" name="last_grade_completed" class="form-control" placeholder="e.g., Grade 6, 1st Year College" value="<?= old('last_grade_completed', $student['last_grade_completed'] ?? '') ?>">
                </div>
            </div>

            <h6 class="text-muted text-uppercase small fw-bold mb-3">Personal Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">First Name *</label>
                    <input type="text" name="first_name" class="form-control" required value="<?= old('first_name', $student['first_name'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Middle Name</label>
                    <input type="text" name="middle_name" class="form-control" value="<?= old('middle_name', $student['middle_name'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Last Name *</label>
                    <input type="text" name="last_name" class="form-control" required value="<?= old('last_name', $student['last_name'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Suffix</label>
                    <input type="text" name="suffix" class="form-control" placeholder="Jr., III" value="<?= old('suffix', $student['suffix'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Gender *</label>
                    <select name="gender" class="form-select" required>
                        <?php $gender = old('gender', $student['gender'] ?? 'Male'); ?>
                        <option value="Male" <?= $gender === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $gender === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Birth Date *</label>
                    <input type="date" name="birth_date" class="form-control" required value="<?= old('birth_date', $student['birth_date'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Student Contact No.</label>
                    <input type="text" name="contact_no" class="form-control" value="<?= old('contact_no', $student['contact_no'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= old('email', $student['email'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Home Address</label>
                    <input type="text" name="address" class="form-control" value="<?= old('address', $student['address'] ?? '') ?>">
                </div>
            </div>

            <h6 class="text-muted text-uppercase small fw-bold mb-3">Parent / Guardian Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Guardian Full Name *</label>
                    <input type="text" name="guardian_name" class="form-control" required value="<?= old('guardian_name', $student['guardian_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Guardian Contact Number *</label>
                    <input type="text" name="guardian_contact" class="form-control" required value="<?= old('guardian_contact', $student['guardian_contact'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary px-4">Save Student Record</button>
        </form>
    </div>
</div>

<script>
    const typeSelect = document.getElementById('student_type');
    const transfereeBox = document.getElementById('transferee_fields');
    const prevSchoolInput = document.getElementById('previous_school');

    function toggleTransfereeFields() {
        if (typeSelect.value === 'Transferee') {
            transfereeBox.style.display = 'flex';
            prevSchoolInput.setAttribute('required', 'required');
        } else {
            transfereeBox.style.display = 'none';
            prevSchoolInput.removeAttribute('required');
        }
    }

    typeSelect.addEventListener('change', toggleTransfereeFields);
    toggleTransfereeFields();
</script>
<?= $this->endSection() ?>