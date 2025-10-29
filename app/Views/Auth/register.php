<?php
include('conn.php');
include('mail.php');

// For Credits
$sql = "SELECT * FROM credit where id=1";
$result = mysqli_query($conn, $sql);
$credit = mysqli_fetch_assoc($result);

?>

<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #000;
        color: #00ff88;
        font-family: "Share Tech Mono", monospace;
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Matrix Effect Canvas */
    #matrix {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -2;
        background: black;
    }

    /* Overlay for better contrast */
    body::after {
        content: "";
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.7);
        z-index: -1;
    }

    /* Fix sandwich menu overlap */
    .navbar, .offcanvas {
        z-index: 2000 !important;
    }

    .register-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
        position: relative;
    }

    .card {
        background: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(15px);
        border: 1px solid #00ff88;
        border-radius: 15px;
        box-shadow: 
            0 0 30px rgba(0, 255, 136, 0.3),
            inset 0 0 30px rgba(0, 255, 136, 0.1);
        animation: fadeIn 1s ease-in-out;
        width: 100%;
        max-width: 500px;
        position: relative;
        overflow: hidden;
    }

    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #00ff88, transparent);
        animation: scanLine 3s linear infinite;
    }

    @keyframes scanLine {
        0% { transform: translateY(0); }
        100% { transform: translateY(400px); }
    }

    .card-header {
        background: linear-gradient(135deg, rgba(0, 255, 136, 0.1), rgba(0, 255, 136, 0.05)) !important;
        border-bottom: 1px solid rgba(0, 255, 136, 0.3);
        color: #00ffcc !important;
        text-align: center;
        font-size: 24px;
        letter-spacing: 2px;
        font-weight: bold;
        text-shadow: 0 0 10px rgba(0, 255, 136, 0.8);
        padding: 20px;
        text-transform: uppercase;
    }

    .card-body {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    label {
        color: #00ff88;
        font-size: 14px;
        margin-bottom: 8px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: bold;
        text-shadow: 0 0 5px rgba(0, 255, 136, 0.5);
    }

    .form-control {
        background: rgba(0, 0, 0, 0.8);
        border: 1px solid rgba(0, 255, 136, 0.4);
        color: #00ff88 !important;
        border-radius: 8px;
        padding: 15px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: "Courier New", monospace;
        width: 100%;
    }

    .form-control::placeholder {
        color: rgba(0, 255, 136, 0.6) !important;
        font-style: italic;
    }

    .form-control:focus {
        border-color: #00ffcc;
        box-shadow: 0 0 20px rgba(0, 255, 136, 0.6);
        background: rgba(0, 10, 0, 0.8);
        color: #00ffcc !important;
        outline: none;
        transform: translateY(-2px);
    }

    .input-icon {
        position: relative;
    }

    .input-icon i {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #00ff88;
        font-size: 18px;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .input-icon i:hover {
        color: #00ffcc;
        text-shadow: 0 0 10px rgba(0, 255, 136, 0.8);
    }

    .btn-register {
        background: linear-gradient(135deg, #00ff66, #00ffaa);
        color: #000 !important;
        border-radius: 8px;
        padding: 15px;
        font-weight: bold;
        width: 100%;
        border: none;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 16px;
        font-family: "Share Tech Mono", monospace;
        cursor: pointer;
        box-shadow: 0 0 20px rgba(0, 255, 136, 0.4);
        position: relative;
        overflow: hidden;
    }

    .btn-register:hover {
        transform: translateY(-3px);
        box-shadow: 0 0 30px rgba(0, 255, 136, 0.7);
        background: linear-gradient(135deg, #00ffaa, #00ff66);
    }

    .btn-register:active {
        transform: translateY(-1px);
    }

    .after-card {
        color: #00ff88 !important;
        margin-top: 20px;
        text-align: center;
        font-size: 14px;
        text-shadow: 0 0 5px rgba(0, 255, 136, 0.5);
    }

    .after-card a {
        color: #00ffcc !important;
        text-decoration: none;
        font-weight: bold;
        text-shadow: 0 0 10px rgba(0, 255, 136, 0.8);
        transition: all 0.3s ease;
    }

    .after-card a:hover {
        text-decoration: underline;
        color: #ffffff !important;
        text-shadow: 0 0 15px rgba(0, 255, 136, 1);
    }

    .input-hint {
        color: rgba(0, 255, 136, 0.7);
        font-size: 11px;
        margin-top: 5px;
        margin-left: 5px;
        font-style: italic;
        text-shadow: 0 0 3px rgba(0, 255, 136, 0.3);
    }

    .form-text.text-danger {
        color: #ff4444 !important;
        font-size: 12px;
        margin-top: 5px;
        text-shadow: 0 0 5px rgba(255, 68, 68, 0.5);
        font-weight: bold;
    }

    @keyframes fadeIn {
        from { 
            opacity: 0; 
            transform: translateY(20px) scale(0.95); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0) scale(1); 
        }
    }

    /* Success Popup Styles */
    .success-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.5s ease;
    }

    .success-popup.active {
        opacity: 1;
        visibility: visible;
    }

    .success-content {
        background: rgba(0, 0, 0, 0.95);
        border: 2px solid #00ff88;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 0 40px rgba(0, 255, 136, 0.5);
        transform: scale(0.9);
        transition: transform 0.5s ease;
    }

    .success-popup.active .success-content {
        transform: scale(1);
    }

    .success-icon {
        font-size: 50px;
        color: #00ff88;
        margin-bottom: 20px;
        text-shadow: 0 0 20px rgba(0, 255, 136, 0.8);
        animation: pulse 2s infinite;
    }

    .success-title {
        color: #00ff88;
        font-size: 24px;
        margin-bottom: 15px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 0 10px rgba(0, 255, 136, 0.8);
    }

    .success-message {
        color: #00ffcc;
        font-size: 16px;
        margin-bottom: 25px;
        line-height: 1.5;
    }

    .success-button {
        background: linear-gradient(135deg, #00ff66, #00ffaa);
        color: #000;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-family: "Share Tech Mono", monospace;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(0, 255, 136, 0.4);
    }

    .success-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 25px rgba(0, 255, 136, 0.7);
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .register-container {
            padding: 15px;
        }
        
        .card {
            max-width: 100%;
            margin: 0 10px;
        }
        
        .card-header {
            font-size: 20px;
            padding: 15px;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .form-control {
            padding: 12px;
            font-size: 13px;
        }
        
        .btn-register {
            padding: 12px;
            font-size: 14px;
        }
        
        label {
            font-size: 13px;
        }

        .success-content {
            padding: 20px;
            margin: 15px;
        }

        .success-title {
            font-size: 20px;
        }

        .success-message {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .register-container {
            padding: 10px;
        }
        
        .card-body {
            padding: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
    }

    /* Glitch effect for header */
    .card-header {
        position: relative;
    }

    .card-header::before {
        content: attr(data-text);
        position: absolute;
        left: 2px;
        text-shadow: -2px 0 #ff00ff;
        top: 0;
        color: #00ffcc;
        background: black;
        overflow: hidden;
        clip: rect(0, 900px, 0, 0);
        animation: noise-anim 2s infinite linear alternate-reverse;
    }

    .card-header::after {
        content: attr(data-text);
        position: absolute;
        left: -2px;
        text-shadow: 2px 0 #00ffff;
        top: 0;
        color: #00ffcc;
        background: black;
        overflow: hidden;
        clip: rect(0, 900px, 0, 0);
        animation: noise-anim-2 3s infinite linear alternate-reverse;
    }

    @keyframes noise-anim {
        0% { clip: rect(32px, 9999px, 13px, 0); }
        5% { clip: rect(2px, 9999px, 87px, 0); }
        10% { clip: rect(35px, 9999px, 28px, 0); }
        15% { clip: rect(16px, 9999px, 43px, 0); }
        20% { clip: rect(86px, 9999px, 12px, 0); }
        25% { clip: rect(62px, 9999px, 19px, 0); }
        30% { clip: rect(23px, 9999px, 81px, 0); }
        35% { clip: rect(41px, 9999px, 26px, 0); }
        40% { clip: rect(79px, 9999px, 68px, 0); }
        45% { clip: rect(11px, 9999px, 37px, 0); }
        50% { clip: rect(94px, 9999px, 52px, 0); }
        55% { clip: rect(28px, 9999px, 73px, 0); }
        60% { clip: rect(65px, 9999px, 8px, 0); }
        65% { clip: rect(47px, 9999px, 91px, 0); }
        70% { clip: rect(83px, 9999px, 34px, 0); }
        75% { clip: rect(19px, 9999px, 57px, 0); }
        80% { clip: rect(71px, 9999px, 44px, 0); }
        85% { clip: rect(38px, 9999px, 95px, 0); }
        90% { clip: rect(54px, 9999px, 21px, 0); }
        95% { clip: rect(87px, 9999px, 66px, 0); }
        100% { clip: rect(4px, 9999px, 29px, 0); }
    }

    @keyframes noise-anim-2 {
        0% { clip: rect(13px, 9999px, 32px, 0); }
        5% { clip: rect(87px, 9999px, 2px, 0); }
        10% { clip: rect(28px, 9999px, 35px, 0); }
        15% { clip: rect(43px, 9999px, 16px, 0); }
        20% { clip: rect(12px, 9999px, 86px, 0); }
        25% { clip: rect(19px, 9999px, 62px, 0); }
        30% { clip: rect(81px, 9999px, 23px, 0); }
        35% { clip: rect(26px, 9999px, 41px, 0); }
        40% { clip: rect(68px, 9999px, 79px, 0); }
        45% { clip: rect(37px, 9999px, 11px, 0); }
        50% { clip: rect(52px, 9999px, 94px, 0); }
        55% { clip: rect(73px, 9999px, 28px, 0); }
        60% { clip: rect(8px, 9999px, 65px, 0); }
        65% { clip: rect(91px, 9999px, 47px, 0); }
        70% { clip: rect(34px, 9999px, 83px, 0); }
        75% { clip: rect(57px, 9999px, 19px, 0); }
        80% { clip: rect(44px, 9999px, 71px, 0); }
        85% { clip: rect(95px, 9999px, 38px, 0); }
        90% { clip: rect(21px, 9999px, 54px, 0); }
        95% { clip: rect(66px, 9999px, 87px, 0); }
        100% { clip: rect(29px, 9999px, 4px, 0); }
    }
</style>

<!-- Matrix Canvas -->
<canvas id="matrix"></canvas>

<!-- Success Popup -->
<div class="success-popup" id="successPopup">
    <div class="success-content">
        <div class="success-icon">✅</div>
        <h2 class="success-title">ACCOUNT CREATED</h2>
        <p class="success-message">
            🎉 Registration Successful!<br>
            Your account has been created successfully.<br>
            You can now login to your account.
        </p>
        <button class="success-button" onclick="redirectToLogin()">
            PROCEED TO LOGIN
        </button>
    </div>
</div>

<div class="register-container">
    <div class="col-lg-5 col-md-6 col-sm-10">
        <?= $this->include('Layout/msgStatus') ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header" data-text="ACCOUNT REGISTRATION">
                ACCOUNT REGISTRATION
            </div>
            <div class="card-body">
                <?= form_open('', ['id' => 'registerForm']) ?>

                <div class="form-group input-icon">
                    <label for="email">📧 EMAIL ADDRESS</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="your.email@domain.com" value="<?= old('email') ?>" required>
                    <i class="bi bi-envelope-fill"></i>
                    <?php if ($validation->hasError('email')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('email') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">Secure and encrypted communication</div>
                </div>

                <div class="form-group input-icon">
                    <label for="username">👤 USERNAME</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Choose your username" value="<?= old('username') ?>" required>
                    <i class="bi bi-person-fill"></i>
                    <?php if ($validation->hasError('username')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('username') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">Your unique identity in the system</div>
                </div>

                <div class="form-group input-icon">
                    <label for="fullname">📝 FULL NAME</label>
                    <input type="text" class="form-control" name="fullname" id="fullname" placeholder="Enter your full name (e.g., SURAJ KUMAR)" value="<?= old('fullname') ?>" 
                           pattern="[a-zA-Z\s]+" 
                           title="Only alphabetic characters and spaces are allowed" required>
                    <i class="bi bi-person-badge-fill"></i>
                    <?php if ($validation->hasError('fullname')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('fullname') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">As per your official identification (letters and spaces only)</div>
                </div>

                <div class="form-group input-icon">
                    <label for="password">🔒 PASSWORD</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Create strong password" required>
                    <i class="bi bi-lock-fill toggle-password"></i>
                    <?php if ($validation->hasError('password')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('password') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">Minimum 8 characters with mixed case and numbers</div>
                </div>

                <div class="form-group input-icon">
                    <label for="password2">✅ CONFIRM PASSWORD</label>
                    <input type="password" name="password2" id="password2" class="form-control" placeholder="Re-enter your password" required>
                    <i class="bi bi-lock-fill toggle-password2"></i>
                    <?php if ($validation->hasError('password2')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('password2') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">Must match the password above</div>
                </div>

                <div class="form-group input-icon">
                    <label for="referral">🎁 REFERRAL CODE</label>
                    <input type="text" name="referral" id="referral" class="form-control" placeholder="Enter referral code" value="<?= old('referral') ?>" required>
                    <i class="bi bi-gift-fill"></i>
                    <?php if ($validation->hasError('referral')) : ?>
                        <small class="form-text text-danger"><?= $validation->getError('referral') ?></small>
                    <?php endif; ?>
                    <div class="input-hint">Provided by your inviter</div>
                </div>

                <div class="form-group input-icon">
                    <label for="ip">🌐 YOUR IP ADDRESS</label>
                    <input type="text" id="ip" class="form-control" value="<?php echo $user_ip ?>" readonly>
                    <i class="bi bi-globe"></i>
                    <div class="input-hint">Automatically detected for security purposes</div>
                </div>

                <input type="hidden" name="ip" value="<?php echo $_SERVER['HTTP_USER_AGENT']; ?>">

                <div class="form-group mt-4">
                    <button type="submit" class="btn-register">
                        🚀 CREATE MY ACCOUNT
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>

        <p class="after-card">
            Already registered? <a href="<?= site_url('login') ?>">Access your account here</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    // Toggle password visibility
    $(document).on('click', '.toggle-password', function() {
        $(this).toggleClass("bi-lock-fill bi-unlock-fill");
        var input = $("#password");
        input.attr('type') === 'password' ? input.attr('type','text') : input.attr('type','password')
    });
    $(document).on('click', '.toggle-password2', function() {
        $(this).toggleClass("bi-lock-fill bi-unlock-fill");
        var input = $("#password2");
        input.attr('type') === 'password' ? input.attr('type','text') : input.attr('type','password')
    });

    // Matrix Effect
    const canvas = document.getElementById("matrix");
    const ctx = canvas.getContext("2d");

    canvas.height = window.innerHeight;
    canvas.width = window.innerWidth;

    const letters = "01010101010101010101010101";
    const fontSize = 14;
    const columns = canvas.width / fontSize;
    const drops = [];

    for (let x = 0; x < columns; x++) drops[x] = Math.floor(Math.random() * canvas.height / fontSize);

    function draw() {
        ctx.fillStyle = "rgba(0,0,0,0.05)";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        ctx.fillStyle = "#00ff88";
        ctx.font = fontSize + "px monospace";

        for (let i = 0; i < drops.length; i++) {
            const text = letters[Math.floor(Math.random() * letters.length)];
            ctx.fillText(text, i * fontSize, drops[i] * fontSize);

            if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }

    setInterval(draw, 33);

    // Resize Fix
    window.addEventListener("resize", () => {
        canvas.height = window.innerHeight;
        canvas.width = window.innerWidth;
    });

    // Add focus effects
    document.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });

    // Auto focus first input
    setTimeout(() => {
        document.getElementById('email')?.focus();
    }, 1000);

    // Success popup functions
    function showSuccessPopup() {
        const popup = document.getElementById('successPopup');
        popup.classList.add('active');
    }

    function redirectToLogin() {
        window.location.href = "<?= site_url('login') ?>";
    }

    // Auto redirect after 5 seconds if popup is shown
    function autoRedirect() {
        setTimeout(() => {
            redirectToLogin();
        }, 5000);
    }

    // Check if registration was successful (you'll need to set this from PHP)
    <?php if (session()->getFlashdata('success')): ?>
        document.addEventListener('DOMContentLoaded', function() {
            showSuccessPopup();
            autoRedirect();
        });
    <?php endif; ?>

    // Form submission success handler (for AJAX submission)
    document.getElementById('registerForm')?.addEventListener('submit', function(e) {
        // This would be handled by your form submission
        // For demonstration, we're just preventing default and showing popup
        // e.preventDefault();
        // showSuccessPopup();
        // autoRedirect();
    });
</script> 
<?= $this->endSection() ?>