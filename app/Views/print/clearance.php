<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Clearance Slip — <?= esc($request['request_no']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #18181B; background: #F4F4F5; font-size: 13px; }
        .slip-box { max-width: 720px; margin: 28px auto; background: #FFF; padding: 36px 42px; border-top: 5px solid #800000; box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        @media print {
            body { background: #FFF; }
            .slip-box { margin: 0; box-shadow: none; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="text-center mt-3 no-print">
        <button onclick="window.print()" class="btn btn-sm text-white fw-semibold px-4" style="background:#800000;">Print Clearance Slip</button>
        <button onclick="window.close()" class="btn btn-sm btn-light border px-3">Close</button>
    </div>

    <div class="slip-box">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-3">
            <div>
                <div class="fw-bold fs-5" style="color:#800000;">AimeeSystem Academic Institution</div>
                <div class="text-muted small">Multi-Department Clearance & Document Release Slip</div>
            </div>
            <div class="text-end">
                <div class="fw-bold" style="color:#800000;"><?= esc($request['request_no']) ?></div>
                <div class="text-muted small">Status: <strong><?= esc($request['status']) ?></strong></div>
            </div>
        </div>

        <table class="table table-sm table-bordered mb-4">
            <tr>
                <th class="bg-light" style="width: 24%;">Student Name</th>
                <td class="fw-bold"><?= esc(strtoupper($request['last_name'] . ', ' . $request['first_name'])) ?> (<?= esc($request['student_no']) ?>)</td>
            </tr>
            <tr>
                <th class="bg-light">Document Requested</th>
                <td class="fw-semibold"><?= esc($request['document_type']) ?> (<?= esc($request['copies']) ?> cop<?= (int) $request['copies'] > 1 ? 'ies' : 'y' ?>)</td>
            </tr>
            <tr>
                <th class="bg-light">Academic Term & Purpose</th>
                <td><?= ! empty($request['school_year']) ? esc("SY {$request['school_year']} • {$request['semester']} • ") : '' ?><?= esc($request['purpose']) ?></td>
            </tr>
            <tr>
                <th class="bg-light">Account Balance</th>
                <td class="fw-bold <?= $unpaidBalance > 0 ? 'text-danger' : 'text-success' ?>">₱<?= number_format($unpaidBalance, 2) ?></td>
            </tr>
        </table>

        <h6 class="fw-bold small text-uppercase text-muted mb-2">Department Clearance Sign-Offs</h6>
        <table class="table table-sm table-bordered mb-4">
            <thead class="table-light">
                <tr>
                    <th>Department</th>
                    <th>Clearance Status</th>
                    <th>Verified By</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">1. Faculty / Teacher</td>
                    <td class="fw-bold"><?= esc($request['teacher_clearance'] ?? 'Pending') ?></td>
                    <td><?= esc($request['teacher_approver_name'] ?? '—') ?></td>
                    <td><?= esc($request['teacher_remarks'] ?? '—') ?></td>
                </tr>
                <tr>
                    <td class="fw-semibold">2. Accounting & Finance</td>
                    <td class="fw-bold"><?= esc($request['accounting_clearance'] ?? 'Pending') ?></td>
                    <td><?= esc($request['accounting_approver_name'] ?? '—') ?></td>
                    <td><?= esc($request['accounting_remarks'] ?? '—') ?></td>
                </tr>
                <tr>
                    <td class="fw-semibold">3. Office of the Registrar</td>
                    <td class="fw-bold"><?= esc($request['registrar_clearance'] ?? 'Pending') ?></td>
                    <td><?= esc($request['registrar_approver_name'] ?? '—') ?></td>
                    <td><?= esc($request['registrar_remarks'] ?? '—') ?></td>
                </tr>
            </tbody>
        </table>

        <div class="text-muted small text-end">
            Generated on <?= date('M d, Y h:i A') ?>
        </div>
    </div>
</body>
</html>