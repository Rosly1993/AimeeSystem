<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $role = session()->get('role'); ?>

<?php if ($role === 'student'): ?>
    <!-- =================================================================== -->
    <!-- STUDENT PORTAL OVERVIEW                                             -->
    <!-- =================================================================== -->
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Welcome, <?= esc(session()->get('full_name')) ?></h4>
        <p class="text-muted small mb-0">Access your class schedules, tagged subjects, grades, document requests, and tuition balance.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <a href="<?= site_url('my-enrollment') ?>" class="card text-decoration-none text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="p-3 rounded-3 bg-brand-tint fs-4"><i class="bi bi-card-checklist"></i></div>
                    <div>
                        <div class="fw-bold">My Subjects & Grades</div>
                        <div class="text-muted small">View your enrolled subjects, schedules, and instructors</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= site_url('my-balance') ?>" class="card text-decoration-none text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="p-3 rounded-3 bg-light text-secondary fs-4"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <div class="fw-bold">My Balance & Receipts</div>
                        <div class="text-muted small">Check your tuition assessment and payment history</div>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="<?= site_url('my-documents') ?>" class="card text-decoration-none text-dark h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="p-3 rounded-3 bg-gold-tint fs-4"><i class="bi bi-file-earmark-arrow-up"></i></div>
                    <div>
                        <div class="fw-bold">Request Documents</div>
                        <div class="text-muted small">Request Copy of Grades, TOR, Diploma & upload receipt</div>
                    </div>
                </div>
            </a>
        </div>
    </div>

<?php elseif ($role === 'teacher'): ?>
    <!-- =================================================================== -->
    <!-- FACULTY / TEACHER WORKSPACE                                         -->
    <!-- =================================================================== -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Good day, <?= esc(session()->get('full_name')) ?></h4>
            <p class="text-muted small mb-0">Your teaching schedule, class rosters, grade encoding, and student clearance queue.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('document-requests') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
                <i class="bi bi-shield-check text-brand me-1"></i> Document Clearance
            </a>
            <a href="<?= site_url('grades') ?>" class="btn btn-primary">
                <i class="bi bi-award me-1"></i> Encode Grades
            </a>
        </div>
    </div>

    <!-- Teacher KPI Strip -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Assigned Classes</span>
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-person-workspace"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;"><?= count($myLoads) ?></h2>
                    <div class="small text-muted">Active subject offerings</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Teaching Load</span>
                        <span class="p-2 rounded-3 bg-gold-tint"><i class="bi bi-clock-history"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;"><?= number_format($totalUnits, 1) ?></h2>
                    <div class="small text-muted">Total assigned academic units</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Enrolled Students</span>
                        <span class="p-2 rounded-3 bg-light text-secondary"><i class="bi bi-people"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;"><?= number_format($totalStudents) ?></h2>
                    <div class="small text-muted">Across all your class rosters</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100" style="border-left: 3px solid var(--brand) !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Pending Clearances</span>
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-shield-exclamation"></i></span>
                    </div>
                    <h2 class="fw-bold text-brand mb-1" style="letter-spacing: -0.03em;"><?= count($pendingClearances) ?></h2>
                    <div class="small text-muted">Awaiting your academic sign-off</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- My Class Schedule & Quick Gradebook -->
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">My Teaching Schedule & Class Rosters</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Click Grade Sheet to encode Prelim, Midterm, and Final grades</div>
                    </div>
                    <a href="<?= site_url('teacher-loads') ?>" class="small text-brand fw-semibold text-decoration-none">Full Schedule →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>Schedule & Room</th>
                                <th class="text-center">Students</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($myLoads)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 small">
                                        No teaching loads assigned to your account yet.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($myLoads as $l): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-brand small"><?= esc($l['subject_code']) ?></div>
                                            <div class="small"><?= esc($l['subject_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($l['level_name']) ?> • <?= esc($l['semester']) ?></div>
                                        </td>
                                        <td>
                                            <div class="small fw-medium"><?= esc($l['schedule'] ?: 'TBA') ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;">
                                                Room: <?= esc(! empty($l['room_code']) ? "{$l['room_code']} ({$l['room_name']})" : ($l['room'] ?? 'TBA')) ?>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-brand-tint rounded-pill"><?= (int) $l['student_count'] ?></span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= site_url('grades/class/' . $l['id']) ?>" class="btn btn-sm btn-outline-primary">
                                                Grade Sheet
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pending Student Document Clearances -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Pending Student Clearances</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Students in your classes requesting documents</div>
                    </div>
                    <a href="<?= site_url('document-requests') ?>" class="small text-brand fw-semibold text-decoration-none">Open Queue →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Document</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendingClearances)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-5 small">
                                        No pending student document clearances.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingClearances, 0, 6) as $pc): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= esc($pc['last_name'] . ', ' . $pc['first_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($pc['request_no']) ?></div>
                                        </td>
                                        <td class="small"><?= esc($pc['document_type']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= site_url('document-requests') ?>" class="btn btn-sm btn-primary">Review</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php elseif ($role === 'accounting'): ?>
    <!-- =================================================================== -->
    <!-- ACCOUNTING & CASHIERING WORKSPACE                                   -->
    <!-- =================================================================== -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Good day, <?= esc(session()->get('full_name')) ?></h4>
            <p class="text-muted small mb-0">Cashier collections, outstanding student receivables, fee schedules, and financial clearances.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('accounting/fees') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
                Fee Schedules
            </a>
            <a href="<?= site_url('accounting') ?>" class="btn btn-primary">
                <i class="bi bi-cash-coin me-1"></i> Open Student Balances
            </a>
        </div>
    </div>

    <!-- Accounting KPI Strip -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Today's Collections</span>
                        <span class="p-2 rounded-3 bg-gold-tint"><i class="bi bi-cash-stack"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;">₱<?= number_format($todayCollected, 2) ?></h2>
                    <div class="small text-muted"><?= date('M d, Y') ?> cashier total</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Total Collected</span>
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;">₱<?= number_format($totalCollected, 0) ?></h2>
                    <div class="small text-muted"><?= number_format($collectionRate, 1) ?>% of ₱<?= number_format($totalBilled, 0) ?> billed</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Unpaid Receivables</span>
                        <span class="p-2 rounded-3 bg-light text-secondary"><i class="bi bi-wallet2"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;">₱<?= number_format($receivables, 2) ?></h2>
                    <div class="small text-muted"><?= count($unpaidAccounts) ?> accounts with balance</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100" style="border-left: 3px solid var(--brand) !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Pending Clearances</span>
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-receipt-cutoff"></i></span>
                    </div>
                    <h2 class="fw-bold text-brand mb-1" style="letter-spacing: -0.03em;"><?= count($pendingClearances) ?></h2>
                    <div class="small text-muted">Receipts & balances to verify</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pending Accounting Clearances -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Pending Financial Clearances</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Verify document payment receipts & tuition balances</div>
                    </div>
                    <a href="<?= site_url('document-requests') ?>" class="small text-brand fw-semibold text-decoration-none">Open Clearance →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Document</th>
                                <th>Tuition Bal.</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendingClearances)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 small">
                                        No pending financial clearances.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (array_slice($pendingClearances, 0, 6) as $pc): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= esc($pc['last_name'] . ', ' . $pc['first_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($pc['request_no']) ?></div>
                                        </td>
                                        <td class="small"><?= esc($pc['document_type']) ?></td>
                                        <td class="small fw-semibold <?= (float) $pc['unpaid_balance'] > 0 ? 'text-danger' : 'text-success' ?>">
                                            ₱<?= number_format($pc['unpaid_balance'], 2) ?>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= site_url('document-requests') ?>" class="btn btn-sm btn-primary">Verify</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Unpaid Student Ledgers -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Accounts with Remaining Balance</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Click Ledger to post cashier payments & issue OR</div>
                    </div>
                    <a href="<?= site_url('accounting') ?>" class="small text-brand fw-semibold text-decoration-none">All Ledgers →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Level</th>
                                <th class="text-end">Balance</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($unpaidAccounts)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 small">
                                        All assessed accounts are fully paid.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($unpaidAccounts as $ua): ?>
                                    <?php $bal = max(0, (float) $ua['total_amount'] - (float) $ua['total_paid']); ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= esc($ua['last_name'] . ', ' . $ua['first_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($ua['student_no']) ?></div>
                                        </td>
                                        <td class="small text-muted"><?= esc($ua['level_name']) ?></td>
                                        <td class="text-end fw-bold text-danger small">₱<?= number_format($bal, 2) ?></td>
                                        <td class="text-end">
                                            <a href="<?= site_url('accounting/ledger/' . $ua['enrollment_id']) ?>" class="btn btn-sm btn-outline-primary">Ledger</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <!-- =================================================================== -->
    <!-- ADMIN & REGISTRAR EXECUTIVE OVERVIEW & ANALYTICS                    -->
    <!-- =================================================================== -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Good day, <?= esc(session()->get('full_name')) ?></h4>
            <p class="text-muted small mb-0">Descriptive enrollment insights, collection efficiency, retention forecasts, and facility status.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= site_url('enrollments/create') ?>" class="btn btn-light border btn-sm px-3 py-2 fw-semibold">
                + Enroll Student
            </a>
            <a href="<?= site_url('students/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Register Student
            </a>
        </div>
    </div>

    <!-- Primary KPI Strip -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Official Enrollees</span>
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-journal-check"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;"><?= number_format($enrolledCount) ?></h2>
                    <div class="small text-muted">
                        <span class="text-brand fw-semibold"><?= $pendingCount ?> pending</span> in pipeline
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Collection Efficiency</span>
                        <span class="p-2 rounded-3 bg-light text-secondary"><i class="bi bi-graph-up-arrow"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;"><?= number_format($collectionRate, 1) ?>%</h2>
                    <div class="small text-muted">
                        ₱<?= number_format($totalCollected, 0) ?> of ₱<?= number_format($totalBilled, 0) ?> billed
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Unpaid Receivables</span>
                        <span class="p-2 rounded-3 bg-light text-secondary"><i class="bi bi-wallet2"></i></span>
                    </div>
                    <h2 class="fw-bold mb-1" style="letter-spacing: -0.03em;">₱<?= number_format($receivables, 2) ?></h2>
                    <div class="small text-muted">Outstanding student balances</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card h-100" style="border-left: 3px solid var(--brand) !important;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-semibold">Forecasted Revenue</span>
                        <span class="p-2 rounded-3 bg-gold-tint"><i class="bi bi-stars"></i></span>
                    </div>
                    <h2 class="fw-bold text-brand mb-1" style="letter-spacing: -0.03em;">₱<?= number_format($forecastedTotalRevenue, 0) ?></h2>
                    <div class="small text-muted">
                        Includes +₱<?= number_format($projectedPipeline, 0) ?> pipeline
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Descriptive Analytics Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Enrollment Distribution by Department</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Descriptive headcount from Daycare through College</div>
                    </div>
                    <span class="badge bg-light text-dark border">Total Records: <?= $totalStudents ?></span>
                </div>
                <div class="card-body p-4">
                    <canvas id="deptChart" height="130"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Student Intake Mix</span>
                        <div class="text-muted" style="font-size: 0.74rem;">New vs. Continuing vs. Transferee ratio</div>
                    </div>
                </div>
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div style="max-height: 170px;" class="d-flex justify-content-center mb-3">
                        <canvas id="intakeChart"></canvas>
                    </div>
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">New Admissions</span>
                            <span class="fw-bold"><?= $newCount ?></span>
                        </div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="text-muted">Old / Continuing</span>
                            <span class="fw-bold"><?= $oldCount ?></span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span class="text-muted">Transferees</span>
                            <span class="fw-bold text-gold"><?= $transfereeCount ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Predictive / Early-Warning Watchlists Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Retention Watchlist (Not Yet Enrolled)</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Registered students with no active term enrollment</div>
                    </div>
                    <span class="badge bg-brand-tint rounded-pill"><?= count($unenrolledStudents) ?> Flagged</span>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Type</th>
                                <th>Guardian Contact</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($unenrolledStudents)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">
                                        All registered students have an active enrollment.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($unenrolledStudents as $us): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-semibold small"><?= esc($us['last_name'] . ', ' . $us['first_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.73rem;"><?= esc($us['student_no']) ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border"><?= esc($us['student_type']) ?></span></td>
                                        <td class="small text-muted"><?= esc($us['guardian_contact']) ?></td>
                                        <td class="text-end">
                                            <a href="<?= site_url('enrollments/create') ?>" class="btn btn-sm btn-outline-primary">Enroll</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Section Capacity Utilization</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Monitors classroom load & overflow risk</div>
                    </div>
                    <a href="<?= site_url('academic-setup') ?>" class="small text-brand fw-semibold text-decoration-none">Manage →</a>
                </div>
                <div class="card-body p-4">
                    <?php if (empty($sectionUtilization)): ?>
                        <div class="text-center text-muted small py-4">
                            No sections configured yet. Add sections in <strong>Academic Setup</strong> to monitor capacity.
                        </div>
                    <?php else: ?>
                        <?php foreach ($sectionUtilization as $sec): ?>
                            <?php
                                $pct      = $sec['max_capacity'] > 0 ? min(100, round(($sec['enrolled_count'] / $sec['max_capacity']) * 100)) : 0;
                                $barColor = $pct >= 85 ? '#800000' : '#F59E0B';
                            ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="fw-semibold">
                                        <?= esc($sec['section_name']) ?>
                                        <span class="text-muted fw-normal">• <?= esc($sec['level_name']) ?><?= $sec['program_code'] ? " ({$sec['program_code']})" : '' ?></span>
                                    </span>
                                    <span class="fw-semibold"><?= $sec['enrolled_count'] ?> / <?= $sec['max_capacity'] ?> (<?= $pct ?>%)</span>
                                </div>
                                <div class="progress" style="height: 6px; background-color: #F4F4F5;">
                                    <div class="progress-bar" role="progressbar" style="width: <?= $pct ?>%; background-color: <?= $barColor ?>;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Faculty Workload & Campus Room Availability Row -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Faculty Teaching Load Summary</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Assigned subjects & total units for the active term</div>
                    </div>
                    <a href="<?= site_url('teacher-loads') ?>" class="small text-brand fw-semibold text-decoration-none">Check Slots →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Instructor</th>
                                <th class="text-center">Classes</th>
                                <th class="text-center">Total Units</th>
                                <th class="text-end">Availability</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($teacherWorkload)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">
                                        No active faculty accounts found.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($teacherWorkload as $tw): ?>
                                    <?php
                                        $classes = (int) $tw['subject_count'];
                                        $isOpen  = $classes === 0;
                                    ?>
                                    <tr>
                                        <td class="fw-semibold small"><?= esc($tw['full_name']) ?></td>
                                        <td class="text-center small"><?= $classes ?></td>
                                        <td class="text-center small"><?= number_format((float) $tw['total_units'], 1) ?></td>
                                        <td class="text-end">
                                            <?php if ($isOpen): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Open / Unassigned</span>
                                            <?php else: ?>
                                                <span class="badge bg-gold-tint border border-warning-subtle rounded-pill">Active (<?= $classes ?> load<?= $classes > 1 ? 's' : '' ?>)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Campus Rooms & Facility Status</span>
                        <div class="text-muted" style="font-size: 0.74rem;">Scheduled class blocks per room & facility readiness</div>
                    </div>
                    <a href="<?= site_url('teacher-loads') ?>" class="small text-brand fw-semibold text-decoration-none">Room Checker →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Room</th>
                                <th>Type & Cap.</th>
                                <th class="text-center">Booked Slots</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($roomStatusList)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4 small">
                                        No rooms configured yet. Add rooms in <strong>Academic Setup</strong>.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($roomStatusList as $rm): ?>
                                    <?php
                                        $booked   = (int) $rm['scheduled_classes'];
                                        $isActive = (int) $rm['is_active'] === 1;
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-brand small"><?= esc($rm['room_code']) ?></div>
                                            <div class="text-muted" style="font-size: 0.72rem;"><?= esc($rm['room_name']) ?></div>
                                        </td>
                                        <td class="small text-muted">
                                            <?= esc($rm['room_type']) ?> • <?= esc($rm['capacity']) ?> seats
                                        </td>
                                        <td class="text-center fw-semibold small"><?= $booked ?></td>
                                        <td class="text-end">
                                            <?php if (! $isActive): ?>
                                                <span class="badge bg-light text-secondary border rounded-pill">Inactive</span>
                                            <?php elseif ($booked === 0): ?>
                                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Fully Open</span>
                                            <?php else: ?>
                                                <span class="badge bg-brand-tint rounded-pill">In Use (<?= $booked ?>)</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const brandMaroon = '#800000';
        const brandGold   = '#F59E0B';
        const zincMid     = '#71717A';
        const zincLight   = '#E4E4E7';

        new Chart(document.getElementById('deptChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($deptLabels) ?>,
                datasets: [{
                    label: 'Enrolled Students',
                    data: <?= json_encode($deptCounts) ?>,
                    backgroundColor: brandMaroon,
                    hoverBackgroundColor: brandGold,
                    borderRadius: 6,
                    barThickness: 24
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: zincMid, font: { size: 11 } },
                        grid: { color: '#F4F4F5' }
                    },
                    x: {
                        ticks: { color: zincMid, font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });

        new Chart(document.getElementById('intakeChart'), {
            type: 'doughnut',
            data: {
                labels: ['New', 'Old / Continuing', 'Transferee'],
                datasets: [{
                    data: [<?= $newCount ?>, <?= $oldCount ?>, <?= $transfereeCount ?>],
                    backgroundColor: [brandMaroon, zincLight, brandGold],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, font: { size: 11 }, color: zincMid }
                    }
                }
            }
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>