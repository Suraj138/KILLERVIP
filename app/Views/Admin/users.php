<?php
function color($value) {
    if($value == 1) {
        return "#0000FF";
    } else {
        return "#FF0000";
    }
}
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
        -webkit-font-smoothing: antialiased;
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

    .alert-dark {
        background: rgba(0,0,0,0.65);
        border: 1px solid rgba(0,255,102,0.1);
        color: var(--neon);
        border-radius: 10px;
        text-shadow: 0 0 5px rgba(0,255,102,0.3);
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

    .table {
        color: var(--neon) !important;
    }
    .table-bordered {
        border-color: rgba(0,255,102,0.1) !important;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,255,102,0.05) !important;
    }
    .table thead th {
        background: rgba(0,255,102,0.08);
        border-color: rgba(0,255,102,0.1) !important;
        color: var(--neon);
    }

    .btn-dark {
        background: rgba(0,0,0,0.7);
        border: 1px solid rgba(0,255,102,0.2);
        color: var(--neon);
        transition: all 0.3s ease;
    }
    .btn-dark:hover {
        background: var(--neon);
        color: #000;
        box-shadow: 0 0 12px var(--neon);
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
        <div class="col-lg-12 animate-in" style="animation-delay: 0.1s">
            <div class="alert alert-dark" role="alert">
                <strong>INFO :</strong> Search specific user by (username, fullname, saldo or uplink).
            </div>
            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center">
                    <i class="bi bi-people-fill me-2"></i>
                    <h2 class="mb-0">𝐌𝐚𝐧𝐚𝐠𝐞 𝐔𝐬𝐞𝐫𝐬</h2>
                </div>
                <div class="card-body">
                    <?php if ($user_list) : ?>
                    <div class="table-responsive">
                        <table id="usersTable" class="table table-bordered table-hover text-center" style="width:100%">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Username</th>
                                    <th>Fullname</th>
                                    <th>Level</th>
                                    <th>Saldo</th>
                                    <th>Status</th>
                                    <th>Uplink</th>
                                    <th>Expiration</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_list as $u) : ?>
                                <tr>
                                    <td><?= $u->id_users ?></td>
                                    <td><?= $u->username ?></td>
                                    <td><?= $u->fullname ?></td>
                                    <td>
                                        <?php if($u->level == 1) : ?>
                                            <span class="badge bg-primary">Owner</span>
                                        <?php elseif($u->level == 2) : ?>
                                            <span class="badge bg-info">Admin</span>
                                        <?php else : ?>
                                            <span class="badge bg-secondary">Reseller</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($u->level == 1) : ?>
                                            <span class="text-primary">&infin;</span>
                                        <?php else : ?>
                                            <span class="text-success"><?= $u->saldo ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($u->status == 1) : ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php elseif($u->status == 2) : ?>
                                            <span class="badge bg-danger">Banned</span>
                                        <?php else : ?>
                                            <span class="badge bg-warning text-dark">Expired</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $u->uplink ?></td>
                                    <td><?= $u->expiration_date ?></td>
                                    <td>
                                        <a href="user/<?php echo $u->id_users ?>" class="btn btn-dark btn-sm"><i class="bi bi-pencil-square"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('css') ?>
<?= link_tag("https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css") ?>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js") ?>
<?= script_tag("https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js") ?>

<script>
    $(document).ready(function() {
        $('#usersTable').DataTable({
            "order": [[0, "desc"]]
        });
        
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
