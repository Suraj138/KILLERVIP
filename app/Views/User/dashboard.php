<?php
// Improve database connection handling
include('conn.php');
include('mail.php');
include('UserMail.php');

// Add connection error handling
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// For Credits
$sql = "SELECT * FROM credit where id=1";
$result = mysqli_query($conn, $sql);
$credit = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// For Keys count
$sql = "SELECT COUNT(*) as id_keys FROM keys_code";
$result = mysqli_query($conn, $sql);
$keycount = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// For Active Keys count
$sql = "SELECT COUNT(devices) as devices FROM keys_code";
$result = mysqli_query($conn, $sql);
$active = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// For In-Active Keys Count
$sql = "SELECT COUNT(*) as devices FROM keys_code where devices IS NULL";
$result = mysqli_query($conn, $sql);
$inactive = mysqli_fetch_assoc($result);
mysqli_free_result($result);

// For Users Count
$sql = "SELECT COUNT(*) as id_users FROM users";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_assoc($result);
mysqli_free_result($result);

$userid = session()->userid;
$sql = "SELECT `expiration_date` FROM `users` WHERE `id_users` = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $userid);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$period = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Close the connection when done with all queries
mysqli_close($conn);

function HoursToDays($value)
{
    if($value == 1) {
       return "$value Hour";
    } else if($value >= 2 && $value < 24) {
       return "$value Hours";
    } else if($value == 24) {
       $darkespyt = $value/24;
       return "$darkespyt Day";
    } else if($value > 24) {
       $darkespyt = $value/24;
       return "$darkespyt Days";
    }
}

$dateTime = strtotime($period['expiration_date']);
$getDateTime = date("F d, Y H:i:s", $dateTime);
?>

<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>
<style>
    /* ---------- Page + Matrix ---------- */
    body {
        margin: 0;
        background: #000;
        font-family: 'Fira Code', monospace;
        color: #0f0;
        overflow-x: hidden;
    }

    #matrix {
        position: fixed;
        top:0; left:0;
        z-index: -1;
        width:100%; height:100%;
        background: #000;
    }

    /* ---------- Header / Navbar Overrides (Hacker style) ---------- */
    /* Apply to many possible header selectors to ensure override */
    header, .header, .navbar, .main-header, .topbar, .app-header, .page-header, .header-top {
        background: transparent !important;
        border-bottom: 1px solid rgba(0,255,0,0.08) !important;
        backdrop-filter: blur(6px) !important;
        box-shadow: 0 0 20px rgba(0,255,0,0.03) !important;
        position: relative !important;
        z-index: 9999 !important;
    }

    /* Kill any gradient/purple backgrounds */
    [class*="bg-"], .bg-gradient, .navbar.bg-gradient {
        background: transparent !important;
    }

    .navbar-brand {
        color: #0f0 !important;
        font-family: 'Fira Code', monospace !important;
        font-weight: 800 !important;
        letter-spacing: 1px !important;
        text-shadow: 0 0 10px #0f0, 0 0 30px rgba(0,255,0,0.15) !important;
    }
    .navbar-brand::before {
        content: "◈";
        margin-right: 8px;
        color: #0f0;
        opacity: 0.95;
        text-shadow: 0 0 8px #0f0;
    }

    .nav-link, .navbar .nav-link, .navbar .dropdown-toggle {
        color: #a8ff9c !important;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.6px;
        transition: all .18s ease;
    }

    .nav-link:hover, .nav-link:focus, .nav-link.active {
        color: #000 !important;
        background: #0f0 !important;
        border-radius: 6px;
        box-shadow: 0 0 12px #0f0 !important;
    }

    .navbar .btn, .navbar .btn-primary, .navbar .btn-secondary {
        background: transparent !important;
        border: 1px solid #0f0 !important;
        color: #0f0 !important;
        box-shadow: 0 0 8px rgba(0,255,0,0.08) !important;
    }

    .dropdown-menu {
        background: rgba(0,0,0,0.95) !important;
        border: 1px solid rgba(0,255,0,0.15) !important;
        color: #0f0 !important;
        box-shadow: 0 6px 20px rgba(0,255,0,0.06);
    }

    .dropdown-item {
        color: #bfffb0 !important;
    }
    .dropdown-item:hover {
        background: rgba(0,255,0,0.06) !important;
        color: #000 !important;
    }

    /* small header badges / avatar */
    .profile, .user-avatar, .avatar {
        border: 1px solid rgba(0,255,0,0.12) !important;
        box-shadow: 0 0 8px rgba(0,255,0,0.05) !important;
    }

    /* make any welcome banner / alert fit hacker style */
    .alert, .welcome-banner, .hero-banner {
        background: rgba(0,255,0,0.03) !important;
        border: 1px solid rgba(0,255,0,0.08) !important;
        color: #bfffb0 !important;
        box-shadow: 0 0 10px rgba(0,255,0,0.04) !important;
    }

    /* ---------- Dashboard Cards (kept neon look) ---------- */
    .dashboard-container {
        padding: 20px;
    }

    .card {
        background: rgba(0, 0, 0, 0.85) !important;
        border: 1px solid #00ff00;
        border-radius: 12px;
        box-shadow: 0 0 20px rgba(0, 255, 0, 0.4);
        margin-bottom: 25px;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: scale(1.02);
        box-shadow: 0 0 30px rgba(0, 255, 0, 0.6);
    }

    .card-header {
        background: rgba(0, 255, 0, 0.06) !important;
        border-bottom: 1px solid #00ff00;
        color: #00ff00 !important;
        font-weight: bold;
        font-size: 1.1rem;
        text-shadow: 0 0 10px #0f0;
        padding: 12px 16px;
    }

    .card-body {
        color: #bfffb0;
        padding: 20px;
    }

    #exp {
        font-size: 2rem;
        text-align: center;
        text-shadow: 0 0 10px #0f0, 0 0 20px rgba(0,255,0,0.2);
        animation: glitch 1s infinite;
        color: #0f0;
        font-weight: 700;
    }

    @keyframes glitch {
        0% { text-shadow: 2px 2px #0f0, -2px -2px #0f0; transform: skewX(0deg); }
        25% { text-shadow: -2px 1px #0f0; transform: skewX(-1deg); }
        50% { text-shadow: 1px -2px #0f0; transform: skewX(1deg); }
        75% { text-shadow: -1px 2px #0f0; transform: skewX(-0.5deg); }
        100% { text-shadow: 2px 2px #0f0, -2px -2px #0f0; transform: skewX(0deg); }
    }

    .list-group-item {
        background: rgba(0, 255, 0, 0.03);
        border: 1px solid rgba(0, 255, 0, 0.12);
        color: #bfffb0;
        margin-bottom: 8px;
        border-radius: 6px;
        transition: 0.25s;
    }

    .list-group-item:hover {
        background: rgba(0, 255, 0, 0.08);
        transform: translateX(5px);
    }

    .badge {
        border: 1px solid #0f0;
        background: rgba(0,0,0,0.6);
        color: #0f0;
        padding: 6px 10px;
        border-radius: 6px;
        box-shadow: 0 0 8px #0f0;
        font-size: 0.85rem;
    }

    .stat-card { text-align: center; }
    .stat-icon { font-size: 2rem; margin-bottom: 10px; color: #0f0; text-shadow: 0 0 8px #0f0; }
    .stat-value { font-size: 2rem; font-weight: bold; text-shadow: 0 0 20px #0f0; color: #0f0; }
    .stat-label { font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.85; color: #bfffb0; }

    .table { color: #bfffb0; }
    .table-bordered { border-color: rgba(0,255,0,0.12); }
    .table-hover tbody tr:hover { background: rgba(0,255,0,0.04); }

    /* small screens */
    @media only screen and (max-width: 768px) {
        #exp { font-size: 1.6rem; }
        .stat-value { font-size: 1.6rem; }
    }
</style>

<canvas id="matrix"></canvas>

<div class="dashboard-container">
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>

        <!-- Stats Cards Row -->
        <div class="col-lg-12 mb-4">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body stat-card">
                            <div class="stat-icon"><i class="bi bi-key-fill"></i></div>
                            <div class="stat-value"><?php echo $keycount['id_keys']; ?></div>
                            <div class="stat-label">Total Keys</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body stat-card">
                            <div class="stat-icon"><i class="bi bi-unlock-fill"></i></div>
                            <div class="stat-value"><?php echo $active['devices']; ?></div>
                            <div class="stat-label">Used Keys</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body stat-card">
                            <div class="stat-icon"><i class="bi bi-lock-fill"></i></div>
                            <div class="stat-value"><?php echo $inactive['devices']; ?></div>
                            <div class="stat-label">Unused Keys</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="card">
                        <div class="card-body stat-card">
                            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                            <div class="stat-value"><?php echo $users['id_users']; ?></div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Expiration Card -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i> Expiration</div>
                <div class="card-body"><p id="exp"></p></div>
            </div>
        </div>

        <!-- User Info Card -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><i class="bi bi-person-badge me-2"></i> Information</div>
                <div class="card-body">
                    <ul class="list-group list-hover mb-3">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-person-fill me-2"></i> Role</span>
                            <span class="badge"><?= getLevel($user->level) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-wallet-fill me-2"></i> Balance</span>
                            <span class="badge">₹<?= $user->saldo ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-clock-fill me-2"></i> Login Time</span>
                            <span class="badge"><?= $time::parse(session()->time_since)->humanize() ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-box-arrow-right me-2"></i> Auto Log-out</span>
                            <span class="badge"><?= $time::now()->difference($time::parse(session()->time_login))->humanize() ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- History Card -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header"><i class="bi bi-clock-history me-2"></i> History</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Info</th>
                                    <th>Code</th>
                                    <th>Duration</th>
                                    <th>Devices</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($history as $h) : ?>
                                    <?php $in = explode("|", $h->info) ?>
                                    <tr>
                                        <td><span class="badge">#3812<?= $h->id_history ?></span></td>
                                        <td><?= $in[0] ?></td>
                                        <td><span class="badge"><?= $in[1] ?>**</span></td>
                                        <td><span class="badge"><?= HoursToDays($in[2]); ?></span></td>
                                        <td><span class="badge"><?= $in[3] ?> Devices</span></td>
                                        <td><i class="badge"><?= $time::parse($h->created_at)->humanize() ?></i></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Chart -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><i class="bi bi-activity me-2"></i> Activity</div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 250px;">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Matrix BG Effect -->
<script>
const c = document.getElementById("matrix");
const ctx = c.getContext("2d");
function resizeCanvas(){
  c.height = window.innerHeight;
  c.width = window.innerWidth;
}
resizeCanvas();
window.addEventListener('resize', resizeCanvas);

const letters = "01";
const fontSize = 14;
let columns = Math.floor(c.width / fontSize);
let drops = Array(columns).fill(1);

function draw() {
  ctx.fillStyle = "rgba(0, 0, 0, 0.06)";
  ctx.fillRect(0, 0, c.width, c.height);
  ctx.fillStyle = "#0f0";
  ctx.font = fontSize + "px monospace";

  drops.forEach((y, i) => {
    const text = letters[Math.floor(Math.random() * letters.length)];
    ctx.fillText(text, i * fontSize, y * fontSize);
    if (y * fontSize > c.height && Math.random() > 0.975) drops[i] = 0;
    drops[i]++;
  });
}
setInterval(draw, 33);
</script>

<!-- Required JS Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Small DOM tweaks to ensure navbar elements get neon classes if they exist
    document.addEventListener('DOMContentLoaded', function() {
        // activate animation style if present
        const brand = document.querySelector('.navbar-brand');
        if(brand){
            brand.classList.add('neon-logo');
        }
        const navlinks = document.querySelectorAll('.nav-link');
        navlinks.forEach(n => n.classList.add('neon-link'));

        // Expiration Timer
        var countDownTimer = new Date("<?php echo "$getDateTime"; ?>").getTime();
        var interval = setInterval(function() {
            var current = new Date().getTime();
            var diff = countDownTimer - current;
            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((diff % (1000 * 60)) / 1000);

            document.getElementById("exp").innerHTML = days + "d : " + hours + "h : " + minutes + "m : " + seconds + "s ";
            if (diff < 0) {
                clearInterval(interval);
                document.getElementById("exp").innerHTML = "EXPIRED";
            }
        }, 1000);

        // Activity Chart
        const activityCtx = document.getElementById('activityChart').getContext('2d');
        const activityChart = new Chart(activityCtx, {
            type: 'doughnut',
            data: {
                labels: ['Used Keys', 'Unused Keys'],
                datasets: [{
                    data: [<?php echo $active['devices']; ?>, <?php echo $inactive['devices']; ?>],
                    backgroundColor: ['rgba(0, 255, 0, 0.9)','rgba(0, 255, 0, 0.25)'],
                    borderColor: ['#0f0','#0f0'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#bfffb0', padding: 12 }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
<?= $this->endSection() ?>
