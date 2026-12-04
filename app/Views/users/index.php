<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">User Accounts & Access Control</h5>
        <p class="text-muted small mb-0">Manage login credentials and role permissions for Admin, Registrar, Accounting, Faculty, and Students.</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newUserModal">
        <i class="bi bi-person-plus me-1"></i> Create User Account
    </button>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <form method="get" action="<?= site_url('users') ?>" class="d-flex gap-2">
            <select name="role" class="form-select form-select-sm" style="width: 180px;" onchange="this.form.submit()">
                <option value="">All Roles</option>
                <?php foreach (['admin', 'registrar', 'accounting', 'teacher', 'student'] as $r): ?>
                    <option value="<?= $r ?>" <?= ($roleFilter ?? '') === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Username / ID</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold small"><?= esc($u['full_name']) ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?= esc($u['email'] ?: 'No email') ?></div>
                        </td>
                        <td class="fw-medium small"><?= esc($u['username']) ?></td>
                        <td>
                            <?php
                                $roleBadge = match($u['role']) {
                                    'admin'      => 'bg-brand-tint',
                                    'registrar'  => 'bg-primary-subtle text-primary',
                                    'accounting' => 'bg-success-subtle text-success',
                                    'teacher'    => 'bg-info-subtle text-info-emphasis',
                                    default      => 'bg-light text-dark border',
                                };
                            ?>
                            <span class="badge rounded-pill text-uppercase <?= $roleBadge ?>" style="font-size: 0.68rem;">
                                <?= esc($u['role']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill <?= $u['is_active'] ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                <?= $u['is_active'] ? 'Active' : 'Deactivated' ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-light border"
                                        data-bs-toggle="modal"
                                        data-bs-target="#resetModal<?= $u['id'] ?>">
                                    Reset Password
                                </button>

                                <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                    <form action="<?= site_url('users/toggle/' . $u['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm <?= $u['is_active'] ? 'btn-outline-danger' : 'btn-outline-primary' ?>">
                                            <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>

                            <!-- Password Reset Modal -->
                            <div class="modal fade text-start" id="resetModal<?= $u['id'] ?>" tabindex="-1">
                                <div class="modal-dialog modal-sm">
                                    <form action="<?= site_url('users/reset-password/' . $u['id']) ?>" method="post" class="modal-content border-0 shadow">
                                        <?= csrf_field() ?>
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold small">Reset Password</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted mb-2">Set new password for <strong><?= esc($u['username']) ?></strong>:</p>
                                            <input type="password" name="new_password" class="form-control form-control-sm" minlength="6" placeholder="Min. 6 characters" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-sm btn-primary w-100">Update Password</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="newUserModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= site_url('users/store') ?>" method="post" class="modal-content border-0 shadow">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Create New System Account</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="e.g., Juan Dela Cruz" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Username / Student No. *</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Role *</label>
                        <select name="role" class="form-select" required>
                            <option value="registrar">Registrar</option>
                            <option value="accounting">Accounting / Cashier</option>
                            <option value="teacher">Teacher / Faculty</option>
                            <option value="student">Student</option>
                            <option value="admin">System Admin</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Email Address <span class="text-muted">(Optional)</span></label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Initial Password *</label>
                    <input type="password" name="password" class="form-control" minlength="6" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Account</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>