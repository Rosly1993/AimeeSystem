<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-body text-center py-5">
        <div class="p-3 rounded-circle bg-brand-tint d-inline-flex mb-3">
            <i class="bi bi-person-badge fs-4"></i>
        </div>
        <h6 class="fw-bold">Student Profile Not Linked Yet</h6>
        <p class="text-muted small mx-auto mb-0" style="max-width: 440px;">
            Your login username (<strong><?= esc(session()->get('username')) ?></strong>) is not yet matched to a Student Number in the Registrar's records. Ask the Registrar or Admin to create your student account using your exact <strong>Student Number</strong> (e.g., <code>2026-00001</code>) as your username.
        </p>
    </div>
</div>
<?= $this->endSection() ?>