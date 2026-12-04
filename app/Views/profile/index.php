<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
    $avatarPath = ! empty($user['profile_image']) && is_file(FCPATH . $user['profile_image'])
        ? base_url($user['profile_image'])
        : null;
    $initials = strtoupper(substr($user['full_name'] ?? 'U', 0, 2));
?>

<div class="mb-4">
    <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">My Profile & Account Security</h5>
    <p class="text-muted small mb-0">Update your profile photo, personal details, and login password.</p>
</div>

<div class="row g-4">
    <!-- Left Column: Profile Photo -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <span class="fw-bold small">Profile Photo</span>
            </div>
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center align-items-center">
                <?php if ($avatarPath): ?>
                    <img src="<?= esc($avatarPath) ?>" alt="Profile Photo"
                         class="rounded-circle object-fit-cover mb-3 border"
                         style="width: 112px; height: 112px; border: 3px solid var(--accent) !important;">
                <?php else: ?>
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3 mb-3"
                         style="width: 112px; height: 112px; background: var(--brand); color: #FEF3C7; border: 3px solid var(--accent);">
                        <?= esc($initials) ?>
                    </div>
                <?php endif; ?>

                <div class="fw-bold"><?= esc($user['full_name']) ?></div>
                <div class="text-muted small mb-3"><?= esc($user['username']) ?> • <span class="text-uppercase"><?= esc($user['role']) ?></span></div>

                <form action="<?= site_url('profile/photo') ?>" method="post" enctype="multipart/form-data" class="w-100">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <input type="file" name="profile_image" class="form-control form-control-sm" accept="image/png,image/jpeg,image/webp" required>
                    </div>
                    <div class="text-muted mb-3" style="font-size: 0.73rem;">JPG, PNG, or WEBP • Max 2MB</div>
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-camera me-1"></i> Upload Photo
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Account Info & Change Password -->
    <div class="col-lg-8">
        <!-- Basic Account Info -->
        <div class="card mb-4">
            <div class="card-header">
                <span class="fw-bold small">Account Details</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('profile/info') ?>" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Full Name *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= esc($user['full_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= esc($user['email'] ?? '') ?>">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">Save Details</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card">
            <div class="card-header">
                <span class="fw-bold small">Change Password</span>
            </div>
            <div class="card-body p-4">
                <form action="<?= site_url('profile/password') ?>" method="post" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Current Password *</label>
                        <div class="position-relative">
                            <input type="password" id="current_password" name="current_password" class="form-control pe-5" required>
                            <button type="button"
                                    class="btn btn-link password-toggle-btn position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none px-2"
                                    onclick="togglePassword('current_password', this)"
                                    aria-label="Toggle current password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">New Password *</label>
                        <div class="position-relative">
                            <input type="password" id="new_password" name="new_password" class="form-control pe-5" minlength="6" placeholder="Min. 6 characters" required>
                            <button type="button"
                                    class="btn btn-link password-toggle-btn position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none px-2"
                                    onclick="togglePassword('new_password', this)"
                                    aria-label="Toggle new password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Confirm New Password *</label>
                        <div class="position-relative">
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control pe-5" minlength="6" required>
                            <button type="button"
                                    class="btn btn-link password-toggle-btn position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none px-2"
                                    onclick="togglePassword('confirm_password', this)"
                                    aria-label="Toggle confirm password visibility">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary px-4">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>