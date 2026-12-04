<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('role'); ?>

<div class="mb-4">
    <h5 class="fw-bold mb-1" style="letter-spacing: -0.02em;">Multi-Department Document Clearance & Releasing</h5>
    <p class="text-muted small mb-0">Requires sequential sign-off from <strong>Teacher</strong>, <strong>Accounting</strong>, and <strong>Registrar</strong> before document release.</p>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <form method="get" action="<?= site_url('document-requests') ?>" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="<?= esc($search ?? '') ?>" class="form-control form-control-sm" style="width: 230px;" placeholder="Request No, Student ID, Name...">
            <select name="status" class="form-select form-select-sm" style="width: 190px;">
                <option value="">All Request Statuses</option>
                <?php foreach (['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($status ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-sm btn-light border fw-semibold px-3">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Request & Student</th>
                    <th>Document & Term</th>
                    <th>Receipt & Balance</th>
                    <th>1. Teacher</th>
                    <th>2. Accounting</th>
                    <th>3. Registrar</th>
                    <th>Overall Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($requests)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5 small">No document requests found for your queue.</td>
                    </tr>
                <?php else: ?>
                    <?php
                        $badgeFor = static fn(string $state) => match ($state) {
                            'Approved' => 'bg-success-subtle text-success border border-success-subtle',
                            'Hold'     => 'bg-danger-subtle text-danger border border-danger-subtle',
                            default    => 'bg-gold-tint border border-warning-subtle',
                        };
                    ?>
                    <?php foreach ($requests as $r): ?>
                        <?php
                            $isFinanciallyZero = (float) $r['unpaid_balance'] <= 0;
                            $allThreeApproved  = $r['teacher_clearance'] === 'Approved'
                                && $r['accounting_clearance'] === 'Approved'
                                && $r['registrar_clearance'] === 'Approved'
                                && $isFinanciallyZero;
                        ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-brand small"><?= esc($r['request_no']) ?></div>
                                <div class="fw-semibold small"><?= esc($r['last_name'] . ', ' . $r['first_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.72rem;"><?= esc($r['student_no']) ?> • <?= date('M d, Y', strtotime($r['created_at'])) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold small"><?= esc($r['document_type']) ?> (x<?= esc($r['copies']) ?>)</div>
                                <div class="text-muted" style="font-size: 0.73rem;">
                                    <?= ! empty($r['school_year']) ? esc("SY {$r['school_year']} • {$r['semester']}") : esc($r['purpose']) ?>
                                </div>
                            </td>
                            <td>
                                <a href="<?= base_url($r['proof_of_payment']) ?>" target="_blank" class="btn btn-sm btn-light border mb-1">
                                    <i class="bi bi-receipt text-brand me-1"></i> Receipt
                                </a>
                                <div>
                                    <?php if ($isFinanciallyZero): ?>
                                        <span class="text-success fw-semibold" style="font-size: 0.72rem;">Bal: ₱0.00</span>
                                    <?php else: ?>
                                        <span class="text-danger fw-semibold" style="font-size: 0.72rem;">Bal: ₱<?= number_format($r['unpaid_balance'], 2) ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill <?= $badgeFor($r['teacher_clearance']) ?>"><?= esc($r['teacher_clearance']) ?></span>
                                <?php if (! empty($r['teacher_approver_name'])): ?>
                                    <div class="text-muted mt-1" style="font-size: 0.69rem;"><?= esc($r['teacher_approver_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill <?= $badgeFor($r['accounting_clearance']) ?>"><?= esc($r['accounting_clearance']) ?></span>
                                <?php if (! empty($r['accounting_approver_name'])): ?>
                                    <div class="text-muted mt-1" style="font-size: 0.69rem;"><?= esc($r['accounting_approver_name']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill <?= $badgeFor($r['registrar_clearance']) ?>"><?= esc($r['registrar_clearance']) ?></span>
                            </td>
                            <td>
                                <?php
                                    $stBadge = match($r['status']) {
                                        'Released'         => 'bg-success-subtle text-success border border-success-subtle',
                                        'Ready for Pickup' => 'bg-info-subtle text-info-emphasis border border-info-subtle',
                                        'Rejected'         => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        default            => 'bg-light text-dark border',
                                    };
                                ?>
                                <span class="badge rounded-pill <?= $stBadge ?>"><?= esc($r['status']) ?></span>
                            </td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#clearanceModal<?= $r['id'] ?>">
                                    Review
                                </button>

                                <!-- Role-Aware Clearance Modal -->
                                <div class="modal fade text-start" id="clearanceModal<?= $r['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content border-0 shadow">
                                            <div class="modal-header">
                                                <h6 class="modal-title fw-bold">Clearance Sign-Off — <?= esc($r['request_no']) ?> (<?= esc($r['last_name'] . ', ' . $r['first_name']) ?>)</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <!-- Stage 1: Teacher Form -->
                                                    <?php if (in_array($role, ['admin', 'teacher'])): ?>
                                                        <div class="col-12">
                                                            <form action="<?= site_url('document-requests/teacher/' . $r['id']) ?>" method="post" class="p-3 rounded-3 border bg-light">
                                                                <?= csrf_field() ?>
                                                                <div class="fw-bold small text-brand mb-2">1. Teacher Academic Clearance</div>
                                                                <div class="row g-2 align-items-end">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-semibold">Decision</label>
                                                                        <select name="teacher_clearance" class="form-select form-select-sm">
                                                                            <?php foreach (['Pending', 'Approved', 'Hold'] as $opt): ?>
                                                                                <option value="<?= $opt ?>" <?= $r['teacher_clearance'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="form-label small fw-semibold">Teacher Remarks</label>
                                                                        <input type="text" name="teacher_remarks" class="form-control form-control-sm" value="<?= esc($r['teacher_remarks'] ?? '') ?>" placeholder="e.g., All grades & requirements cleared">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <button type="submit" class="btn btn-sm btn-primary w-100">Save Teacher Sign-Off</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- Stage 2: Accounting Form -->
                                                    <?php if (in_array($role, ['admin', 'accounting'])): ?>
                                                        <div class="col-12">
                                                            <form action="<?= site_url('document-requests/accounting/' . $r['id']) ?>" method="post" class="p-3 rounded-3 border bg-light">
                                                                <?= csrf_field() ?>
                                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                                    <span class="fw-bold small text-brand">2. Accounting Financial & Receipt Clearance</span>
                                                                    <span class="small fw-bold <?= $isFinanciallyZero ? 'text-success' : 'text-danger' ?>">
                                                                        Tuition Balance: ₱<?= number_format($r['unpaid_balance'], 2) ?>
                                                                    </span>
                                                                </div>
                                                                <div class="row g-2 align-items-end">
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-semibold">Decision</label>
                                                                        <select name="accounting_clearance" class="form-select form-select-sm">
                                                                            <option value="Pending" <?= $r['accounting_clearance'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                                                            <option value="Approved" <?= $r['accounting_clearance'] === 'Approved' ? 'selected' : '' ?> <?= ! $isFinanciallyZero ? 'disabled' : '' ?>>
                                                                                Approved<?= ! $isFinanciallyZero ? ' (Blocked — Unpaid Balance)' : '' ?>
                                                                            </option>
                                                                            <option value="Hold" <?= $r['accounting_clearance'] === 'Hold' ? 'selected' : '' ?>>Hold</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="form-label small fw-semibold">Accounting Remarks</label>
                                                                        <input type="text" name="accounting_remarks" class="form-control form-control-sm" value="<?= esc($r['accounting_remarks'] ?? '') ?>" placeholder="e.g., Receipt verified & balance cleared">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <button type="submit" class="btn btn-sm btn-primary w-100">Save Accounting Sign-Off</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    <?php endif; ?>

                                                    <!-- Stage 3: Registrar Final Release Form -->
                                                    <?php if (in_array($role, ['admin', 'registrar'])): ?>
                                                        <div class="col-12">
                                                            <form action="<?= site_url('document-requests/status/' . $r['id']) ?>" method="post" class="p-3 rounded-3 border bg-light">
                                                                <?= csrf_field() ?>
                                                                <div class="fw-bold small text-brand mb-2">3. Registrar Final Clearance & Document Release</div>

                                                                <?php if ($r['teacher_clearance'] !== 'Approved' || $r['accounting_clearance'] !== 'Approved' || ! $isFinanciallyZero): ?>
                                                                    <div class="alert alert-warning border-0 small py-2 mb-3">
                                                                        <i class="bi bi-lock-fill me-1"></i>
                                                                        <strong>Release Locked:</strong> Waiting for
                                                                        <?= $r['teacher_clearance'] !== 'Approved' ? '<strong>Teacher Approval</strong>' : '' ?>
                                                                        <?= ($r['teacher_clearance'] !== 'Approved' && $r['accounting_clearance'] !== 'Approved') ? ' & ' : '' ?>
                                                                        <?= $r['accounting_clearance'] !== 'Approved' ? '<strong>Accounting Approval</strong>' : '' ?>.
                                                                    </div>
                                                                <?php endif; ?>

                                                                <div class="row g-2 align-items-end">
                                                                    <div class="col-md-3">
                                                                        <label class="form-label small fw-semibold">Registrar Sign-Off</label>
                                                                        <select name="registrar_clearance" class="form-select form-select-sm">
                                                                            <?php foreach (['Pending', 'Approved', 'Hold'] as $opt): ?>
                                                                                <option value="<?= $opt ?>" <?= $r['registrar_clearance'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="form-label small fw-semibold">Document Status</label>
                                                                        <select name="status" class="form-select form-select-sm">
                                                                            <?php $canRelease = $r['teacher_clearance'] === 'Approved' && $r['accounting_clearance'] === 'Approved' && $isFinanciallyZero; ?>
                                                                            <?php foreach (['Pending Verification', 'Processing', 'Ready for Pickup', 'Released', 'Rejected'] as $st): ?>
                                                                                <option value="<?= $st ?>"
                                                                                        <?= $r['status'] === $st ? 'selected' : '' ?>
                                                                                        <?= ($st === 'Released' && ! $canRelease) ? 'disabled' : '' ?>>
                                                                                    <?= $st ?><?= ($st === 'Released' && ! $canRelease) ? ' (Locked)' : '' ?>
                                                                                </option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="form-label small fw-semibold">Registrar Remarks</label>
                                                                        <input type="text" name="registrar_remarks" class="form-control form-control-sm" value="<?= esc($r['registrar_remarks'] ?? '') ?>" placeholder="e.g., Claim at Window 1">
                                                                    </div>
                                                                    <div class="col-12 mt-2 text-end">
                                                                        <button type="submit" class="btn btn-sm btn-primary px-4">Update Final Status</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>