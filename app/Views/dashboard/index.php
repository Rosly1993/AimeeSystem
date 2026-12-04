<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (session()->get('role') === 'student'): ?>
    <div class="mb-4">
        <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Welcome, <?= esc(session()->get('full_name')) ?></h4>
        <p class="text-muted small mb-0">Access your class schedules, tagged subjects, grades, and tuition balance.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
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
        <div class="col-md-6">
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
    </div>
<?php else: ?>
    <!-- Top Greeting & Quick Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="letter-spacing: -0.025em;">Good day, <?= esc(session()->get('full_name')) ?></h4>
            <p class="text-muted small mb-0">Descriptive enrollment insights, collection efficiency, and retention forecasts.</p>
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
                        <span class="p-2 rounded-3 bg-brand-tint"><i class="bi bi-stars"></i></span>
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
        <!-- Enrollment by Department -->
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

        <!-- Student Intake Mix + Monthly Collections -->
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fw-bold small">Student Intake & Cash Trend</span>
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
                            <span class="fw-bold text-brand"><?= $transfereeCount ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Predictive / Early-Warning Watchlists Row -->
    <div class="row g-4">
        <!-- Retention Risk: Unenrolled Students Watchlist -->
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

        <!-- Section Capacity Forecast -->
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
                                $pct = $sec['max_capacity'] > 0 ? min(100, round(($sec['enrolled_count'] / $sec['max_capacity']) * 100)) : 0;
                                $barColor = $pct >= 85 ? '#FF671A' : '#18181B';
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        const brandMaroon = '#800000';
        const brandGold   = '#F59E0B';
        const zincDark    = '#18181B';
        const zincMid     = '#71717A';
        const zincLight   = '#E4E4E7';

        // 1. Department Enrollment Bar Chart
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

        // 2. Student Intake Mix Doughnut Chart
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
        // 2. Student Intake Mix Doughnut Chart
        new Chart(document.getElementById('intakeChart'), {
            type: 'doughnut',
            data: {
                labels: ['New', 'Old / Continuing', 'Transferee'],
                datasets: [{
                    data: [<?= $newCount ?>, <?= $oldCount ?>, <?= $transfereeCount ?>],
                    backgroundColor: [zincDark, zincLight, brandOrange],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 10, font: { size: 11 }, color: zincMid }
                    }
                }
            }
        });
    </script>
<?php endif; ?>
<?= $this->endSection() ?>