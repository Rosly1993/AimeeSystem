<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Academic Setup</h5>
    <p class="text-muted small mb-0">Configure school years, semesters, Senior High strands, College courses, class sections, and campus rooms.</p>
</div>

<div class="row g-4">
    <!-- 1. School Years & Semesters -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold small">School Years & Terms</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('academic-setup/term') ?>" method="post" class="row g-2 mb-4">
                    <?= csrf_field() ?>
                    <div class="col-md-5">
                        <input type="text" name="school_year" class="form-control form-control-sm" placeholder="e.g., 2027-2028" required>
                    </div>
                    <div class="col-md-4">
                        <select name="semester" class="form-select form-select-sm" required>
                            <option value="Full Year">Full Year</option>
                            <option value="1st Semester" selected>1st Semester</option>
                            <option value="2nd Semester">2nd Semester</option>
                            <option value="Summer">Summer</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-sm btn-primary w-100">+ Add Term</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>School Year</th>
                                <th>Term / Semester</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($terms as $t): ?>
                                <tr>
                                    <td class="fw-semibold small"><?= esc($t['school_year']) ?></td>
                                    <td class="small"><?= esc($t['semester']) ?></td>
                                    <td>
                                        <?php if ($t['is_active']): ?>
                                            <span class="badge bg-brand-tint rounded-pill">Active Default</span>
                                        <?php else: ?>
                                            <span class="badge bg-light text-secondary border rounded-pill">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <?php if (! $t['is_active']): ?>
                                            <form action="<?= site_url('academic-setup/term/activate/' . $t['id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Set Active</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Class Sections -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <span class="fw-bold small">Class Sections</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('academic-setup/section') ?>" method="post" class="row g-2 mb-4">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <select name="grade_level_id" class="form-select form-select-sm" required>
                            <option value="">-- Grade Level --</option>
                            <?php foreach ($gradeLevels as $gl): ?>
                                <option value="<?= $gl['id'] ?>"><?= esc($gl['level_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="program_id" class="form-select form-select-sm">
                            <option value="">No Strand/Course</option>
                            <?php foreach ($programs as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['code']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="section_name" class="form-control form-control-sm" placeholder="Section (e.g. Rizal)" required>
                    </div>
                    <div class="col-md-2">
                        <input type="hidden" name="max_capacity" value="40">
                        <button type="submit" class="btn btn-sm btn-primary w-100">+ Add</button>
                    </div>
                </form>

                <div class="table-responsive" style="max-height: 290px;">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Section Name</th>
                                <th>Grade / Year Level</th>
                                <th>Program</th>
                                <th class="text-end">Cap.</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($sections)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted small py-4">No sections created yet.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($sections as $sec): ?>
                                    <tr>
                                        <td class="fw-semibold small"><?= esc($sec['section_name']) ?></td>
                                        <td class="small"><?= esc($sec['level_name']) ?></td>
                                        <td class="small"><?= esc($sec['program_code'] ?: '—') ?></td>
                                        <td class="text-end small text-muted"><?= esc($sec['max_capacity']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. SHS Strands & College Courses -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">Senior High Strands & College Courses</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('academic-setup/program') ?>" method="post" class="row g-2 mb-4">
                    <?= csrf_field() ?>
                    <div class="col-md-2">
                        <select name="department" class="form-select form-select-sm" required>
                            <option value="Senior High">Senior High</option>
                            <option value="College" selected>College</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="text" name="code" class="form-control form-control-sm" placeholder="Code (e.g. BSN)" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="Full Program / Strand Name" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">+ Add Program</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Department</th>
                                <th>Code</th>
                                <th>Program / Strand Title</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($programs as $p): ?>
                                <tr>
                                    <td class="small text-muted"><?= esc($p['department']) ?></td>
                                    <td class="fw-bold text-brand small"><?= esc($p['code']) ?></td>
                                    <td class="small fw-medium"><?= esc($p['name']) ?></td>
                                    <td>
                                        <span class="badge rounded-pill <?= $p['is_active'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-secondary border' ?>">
                                            <?= $p['is_active'] ? 'Active' : 'Disabled' ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="<?= site_url('academic-setup/program/toggle/' . $p['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-light border">
                                                <?= $p['is_active'] ? 'Disable' : 'Enable' ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Campus Rooms & Laboratories -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">Campus Rooms & Laboratories</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('academic-setup/room') ?>" method="post" class="row g-2 mb-4">
                    <?= csrf_field() ?>
                    <div class="col-md-2">
                        <input type="text" name="room_code" class="form-control form-control-sm" placeholder="Code (e.g. RM-201)" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="room_name" class="form-control form-control-sm" placeholder="Room Name / Building" required>
                    </div>
                    <div class="col-md-2">
                        <select name="room_type" class="form-select form-select-sm" required>
                            <option value="Lecture Room">Lecture Room</option>
                            <option value="Computer Lab">Computer Lab</option>
                            <option value="Science Lab">Science Lab</option>
                            <option value="Daycare / Playroom">Daycare / Playroom</option>
                            <option value="Gym / Court">Gym / Court</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="capacity" class="form-control form-control-sm" value="40" min="1" placeholder="Capacity" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">+ Add Room</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Room Code</th>
                                <th>Room Name</th>
                                <th>Type</th>
                                <th>Capacity</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rooms as $rm): ?>
                                <tr>
                                    <td class="fw-bold text-brand small"><?= esc($rm['room_code']) ?></td>
                                    <td class="small fw-medium"><?= esc($rm['room_name']) ?></td>
                                    <td class="small text-muted"><?= esc($rm['room_type']) ?></td>
                                    <td class="small"><?= esc($rm['capacity']) ?> seats</td>
                                    <td>
                                        <span class="badge rounded-pill <?= $rm['is_active'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-light text-secondary border' ?>">
                                            <?= $rm['is_active'] ? 'Available' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <form action="<?= site_url('academic-setup/room/toggle/' . $rm['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-light border">
                                                <?= $rm['is_active'] ? 'Disable' : 'Enable' ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>