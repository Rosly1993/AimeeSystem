<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — AimeeSystem</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #800000;
            --brand-hover: #630000;
            --brand-tint: rgba(128, 0, 0, 0.10);
            --accent: #F59E0B;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAFAFA;
            color: #09090B;
            min-height: 100vh;
            display: flex;
            align-items: center;
            -webkit-font-smoothing: antialiased;
        }
        .login-card {
            border: 1px solid #E4E4E7;
            border-top: 4px solid var(--brand);
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 12px 32px rgba(9, 9, 11, 0.05);
            position: relative;
            overflow: hidden;
        }
        .login-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 35%;
            height: 4px;
            background: var(--accent);
        }
        .brand-badge {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #800000 0%, #A51C1C 100%);
            border-bottom: 2px solid var(--accent);
            color: #FDE68A;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 6px 16px rgba(128, 0, 0, 0.25);
        }
        .btn-brand {
            background-color: var(--brand);
            border-color: var(--brand);
            color: #FFFFFF;
            font-weight: 600;
            font-size: 0.9rem;
            border-radius: 10px;
            padding: 0.65rem;
            transition: all 0.15s ease;
        }
        .btn-brand:hover {
            background-color: var(--brand-hover);
            border-color: var(--brand-hover);
            color: #FFFFFF;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.62rem 0.85rem;
            border-color: #E4E4E7;
            font-size: 0.9rem;
        }
        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px var(--brand-tint);
        }
        .password-toggle-btn:hover {
            color: var(--brand) !important;
        }
    </style>
</head>
<body class="px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-9 col-md-6 col-lg-4">
                <div class="login-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-badge mb-3">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="letter-spacing: -0.03em;">Aimee<span style="color: #800000;">System</span></h4>
                        <p class="text-muted small mb-0">Campus Enrollment & Records Portal</p>
                    </div>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger border-0 py-2 small rounded-3">
                            <?= esc(session()->getFlashdata('error')) ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('login') ?>" method="post">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold text-secondary">Username or Student ID</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?= old('username') ?>" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                            <div class="position-relative">
                                <input type="password" class="form-control pe-5" id="password" name="password" required>
                                <button type="button"
                                        class="btn btn-link password-toggle-btn position-absolute top-50 end-0 translate-middle-y text-secondary text-decoration-none px-3"
                                        onclick="togglePassword('password', this)"
                                        aria-label="Toggle password visibility">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-brand w-100">Continue to Portal</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon  = btn.querySelector('i');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>