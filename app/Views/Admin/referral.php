<?php
include('conn.php');
include('mail.php');

// For Highest id Ref
$sqli = "SELECT * FROM referral_code ORDER BY id_reff DESC LIMIT 1;";
$result = mysqli_query($conn, $sqli);
$id_reff = mysqli_fetch_assoc($result);

// For Referral Code
$sql = "SELECT Referral FROM referral_code";
$result = mysqli_query($conn, $sql);
$refcode = mysqli_fetch_assoc($result);
$row = $refcode;
?>

<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>

<style>
    :root {
        --neon: #00ff66;
        --panel-bg: rgba(0,0,0,0.75);
        --muted: rgba(255,255,255,0.12);
    }
    html, body {
        height: 100%;
        margin: 0;
        font-family: "Courier New", monospace;
        background: #000;
        color: var(--neon);
    }

    /* Matrix canvas background */
    #matrix-canvas {
        position: fixed;
        inset: 0;
        z-index: 0;
        pointer-events: none;
    }

    /* Navbar fix */
    .navbar, .topbar, .sidebar {
        position: fixed !important;
        top: 0; left: 0; right: 0;
        z-index: 1100 !important;
        background: rgba(0,0,0,0.8) !important;
        border-bottom: 1px solid rgba(0,255,102,0.06);
        backdrop-filter: blur(6px);
    }

    .main-content {
        position: relative;
        z-index: 100;
        margin-top: 64px; /* prevent overlap with navbar */
        padding: 20px;
    }

    .card {
        background: var(--panel-bg) !important;
        border: 1px solid var(--muted);
        border-radius: 12px;
        box-shadow: 0 0 18px rgba(0,255,102,0.08);
        margin-bottom: 25px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 0 30px rgba(0,255,102,0.15);
    }
    .card-header {
        background: rgba(0,255,102,0.05) !important;
        border-bottom: 1px solid rgba(0,255,102,0.12);
        color: var(--neon) !important;
        font-weight: 600;
        text-shadow: 0 0 8px rgba(0,255,102,0.2);
        padding: 15px 20px;
    }
    .card-body {
        padding: 20px;
        color: #eee;
    }

    .form-control, .form-select {
        background: rgba(0,255,102,0.05);
        border: 1px solid rgba(0,255,102,0.2);
        color: var(--neon);
    }
    .form-control:focus, .form-select:focus {
        background: rgba(0,255,102,0.1);
        border-color: var(--neon);
        color: var(--neon);
        box-shadow: 0 0 12px rgba(0,255,102,0.4);
    }
    .form-control::placeholder {
        color: rgba(0,255,102,0.5);
    }
    .form-select option {
        background: #000;
        color: var(--neon);
    }
    .form-label {
        color: var(--neon);
        font-weight: 500;
    }
    .input-group-text {
        background: rgba(0,255,102,0.1);
        border: 1px solid rgba(0,255,102,0.2);
        color: var(--neon);
    }

    .btn-outline-dark {
        color: var(--neon);
        border: 1px solid rgba(0,255,102,0.3);
        transition: all 0.3s ease;
    }
    .btn-outline-dark:hover {
        background: var(--neon);
        color: #000;
        box-shadow: 0 0 12px var(--neon);
    }

    .table {
        color: var(--neon) !important;
    }
    .table-bordered {
        border-color: rgba(0,255,102,0.1) !important;
    }
    .table-hover tbody tr:hover {
        background: rgba(0,255,102,0.05) !important;
    }
    .table thead th {
        background: rgba(0,255,102,0.08);
        border-color: rgba(0,255,102,0.1) !important;
        color: var(--neon);
    }

    .animate-in {
        animation: fadeIn 0.6s ease-out forwards;
        opacity: 0;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<canvas id="matrix-canvas" aria-hidden="true"></canvas>

<div class="main-content">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        <div class="col-lg-4 mb-3 animate-in" style="animation-delay: 0.1s">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-ticket-perforated me-2"></i> Generate <?= $title ?>
                </div>
                <div class="card-body">
                    <?= form_open() ?>
                        <div class="form-group mb-3">
                            <label for="set_saldo" class="form-label">You can set with multiple saldo</label>
                            <div class="input-group mt-2">
                                <span class="input-group-text"><i class="bi bi-currency-dollar"></i></span>
                                <input type="number" class="form-control" name="set_saldo" id="set_saldo" minlength="1" maxlength="11" value="5">
                            </div>
                            <?php if ($validation->hasError('set_saldo')) : ?>
                                <small id="help-saldo" class="text-danger"><?= $validation->getError('set_saldo') ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="accExpire" class="form-label">Account Expiration</label>
                            <?= form_dropdown(['class' => 'form-select', 'name' => 'accExpire', 'id' => 'accExpire'], $accExpire, old('accExpire') ?: '') ?>
                            <?php if ($validation->hasError('accExpire')) : ?>
                                <small id="help-accExpire" class="text-danger"><?= $validation->getError('accExpire') ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-3">
                            <label for="accLevel" class="form-label">Account Level</label>
                            <?= form_dropdown(['class' => 'form-select', 'name' => 'accLevel', 'id' => 'accLevel'], $accLevel, old('accLevel') ?: '') ?>
                            <?php if ($validation->hasError('accLevel')) : ?>
                                <small id="help-accLevel" class="text-danger"><?= $validation->getError('accLevel') ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-outline-dark w-100">
                                <i class="bi bi-plus-circle me-2"></i> Create Code
                            </button>
                        </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        <div class="col-lg-8 animate-in" style="animation-delay: 0.2s">
            <?php if ($code) : ?>
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-clock-history me-2"></i> History Generate - Total <?= $total_code ?>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover text-center" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Referral</th>
                                        <th>Hashed</th>
                                        <th>Saldo</th>
                                        <th>Level</th>
                                        <th>Expiration</th>
                                        <th>Used by</th>
                                        <th>Create by</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($code as $c) : ?>
                                        <tr>
                                            <td><?= $c->id_reff ?></td>
                                            <td><span class="badge bg-primary"><?= $c->Referral ?></span></td>
                                            <td><span class="text-warning"><?= substr($c->code, 1, 15) ?></span></td>
                                            <td><span class="text-success">₹<?= $c->set_saldo ?></span></td>
                                            <td><?= $c->level ?></td>
                                            <td><?= $c->acc_expiration ?></td>
                                            <td><?= $c->used_by ?: '<span class="text-muted">Not used</span>' ?></td>
                                            <td><?= $c->created_by ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.animate-in').forEach(el => {
            el.style.animationPlayState = 'running';
        });
    });

    // Matrix canvas effect
    (function(){
        const canvas = document.getElementById('matrix-canvas');
        const ctx = canvas.getContext('2d');
        let w = canvas.width = window.innerWidth;
        let h = canvas.height = window.innerHeight;
        const cols = Math.floor(w / 14) + 1;
        const ypos = Array(cols).fill(0);
        const chars = "01";

        function draw(){
            ctx.fillStyle = "rgba(0,0,0,0.05)";
            ctx.fillRect(0,0,w,h);
            ctx.fillStyle = "#0f0";
            ctx.font = "14px monospace";
            ypos.forEach((y, ind) => {
                const text = chars.charAt(Math.floor(Math.random() * chars.length));
                const x = ind * 14;
                ctx.fillText(text, x, y);
                if(y > h && Math.random() > 0.975) ypos[ind] = 0;
                else ypos[ind] = y + 14;
            });
        }
        setInterval(draw, 50);

        window.addEventListener('resize', () => {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
        });
    })();
</script>

<?= $this->endSection() ?>
