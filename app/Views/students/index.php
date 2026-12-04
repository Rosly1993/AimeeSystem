<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <form method="get" action="<?= site_url('students') ?>" class="d-flex gap-2">
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control form-control-sm" placeholder="Search Student No, LRN, Name...">
            <select name="type" class="form-select form-select-sm" style="width: 150px;">
                <option value="">All Types</option>
                <option value="New" <?= ($type ?? '') === 'New' ? 'selected' : '' ?>>New</option>
                <option value="Old" <?= ($type ?? '') === 'Old' ? 'selected' : '' ?>>Old</option>
                <option value="Transferee" <?= ($type ?? '') === 'Transferee' ? 'selected' : '' ?>>Transferee</option>
            </select>
            <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
            <a href="<?= site_url('export/students') ?>" class="btn btn-sm btn-light border fw-semibold">
    <i class="bi bi-file-earmark-excel text-success me-1"></i> Export Excel
</a>
        </form>

        <a href="<?= site_url('students/create') ?>" class="btn btn-sm btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Register Student
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Student No.</th>
                    <th>LRN</th>
                    <th>Full Name</th>
                    <th>Type</th>
                    <th>Gender</th>
                    <th>Guardian & Contact</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No student records found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $s): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($s['student_no']) ?></td>
                            <td><?= esc($s['lrn'] ?: '—') ?></td>
                            <td><?= esc($s['last_name'] . ', ' . $s['first_name'] . ' ' . ($s['middle_name'] ?? '')) ?></td>
                            <td>
                                <?php
                                    $badge = match($s['student_type']) {
                                        'New'        => 'bg-success',
                                        'Transferee' => 'bg-warning text-dark',
                                        default      => 'bg-info text-dark',
                                    };
                                ?>
                                <span class="badge <?= $badge ?>"><?= esc($s['student_type']) ?></span>
                            </td>
                            <td><?= esc($s['gender']) ?></td>
                            <td>
                                <div class="small fw-semibold"><?= esc($s['guardian_name']) ?></div>
                                <div class="small text-muted"><?= esc($s['guardian_contact']) ?></div>
                            </td>
                            <td class="text-end">
                                <a href="<?= site_url('students/edit/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($pager): ?>
        <div class="card-footer bg-white">
            <?= $pager->links() ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>