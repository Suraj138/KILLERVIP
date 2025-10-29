<?php
include('mail.php');
?>

<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<style>
    body {
        background: #000000 !important;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        font-family: 'Courier New', monospace;
        color: #00ff00;
        padding-top: 70px; /* Added for fixed navbar */
    }
    
    /* Fix for navbar/sidebar - HIGHEST PRIORITY */
    .navbar, .topbar, .sidebar, .offcanvas {
        z-index: 9999 !important;
        position: fixed !important;
        width: 100%;
    }
    
    .navbar {
        background: rgba(0, 0, 0, 0.95) !important;
        border-bottom: 1px solid #00ff00 !important;
        box-shadow: 0 0 20px rgba(0, 255, 0, 0.3) !important;
    }
    
    .offcanvas {
        background: #000000 !important;
        border-right: 1px solid #00ff00 !important;
        box-shadow: 0 0 30px rgba(0, 255, 0, 0.4) !important;
    }
    
    .offcanvas-header {
        border-bottom: 1px solid #00ff00 !important;
        background: rgba(0, 20, 0, 0.8) !important;
    }
    
    .offcanvas-body {
        background: #000000 !important;
    }
    
    .card {
        background: rgba(10, 10, 10, 0.95) !important;
        backdrop-filter: blur(10px);
        border: 1px solid #00ff00;
        border-radius: 8px;
        box-shadow: 
            0 0 20px rgba(0, 255, 0, 0.3),
            inset 0 0 20px rgba(0, 255, 0, 0.1);
        transition: all 0.3s ease;
        margin-bottom: 25px;
        overflow: hidden;
        position: relative;
        z-index: 100;
    }
    
    .card:hover {
        box-shadow: 
            0 0 30px rgba(0, 255, 0, 0.5),
            inset 0 0 30px rgba(0, 255, 0, 0.15);
        border-color: #00ff66;
    }
    
    .card-header {
        background: rgba(0, 20, 0, 0.8) !important;
        border-bottom: 1px solid #00ff00;
        color: #00ff00 !important;
        font-weight: 700;
        padding: 15px 20px;
        font-size: 1.1rem;
        text-shadow: 0 0 10px rgba(0, 255, 0, 0.5);
        letter-spacing: 1px;
        font-family: 'Courier New', monospace;
    }
    
    .card-body {
        padding: 25px 20px;
        color: #00ff00;
        background: rgba(0, 0, 0, 0.8);
    }
    
    .form-control, .form-select {
        background: rgba(0, 0, 0, 0.9);
        border: 1px solid #00ff00;
        color: #00ff00;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 14px;
        font-family: 'Courier New', monospace;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        background: rgba(0, 10, 0, 0.9);
        border-color: #00ff66;
        color: #00ff66;
        box-shadow: 
            0 0 15px rgba(0, 255, 0, 0.5),
            inset 0 0 10px rgba(0, 255, 0, 0.1);
        outline: none;
    }
    
    .form-control::placeholder {
        color: #00ff00;
        opacity: 0.6;
        font-family: 'Courier New', monospace;
    }
    
    .form-select option {
        background: #000000;
        color: #00ff00;
        padding: 10px;
        font-family: 'Courier New', monospace;
    }
    
    .form-select option:checked {
        background: #00ff00;
        color: #000000;
    }
    
    .form-label {
        color: #00ff00;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-family: 'Courier New', monospace;
    }
    
    .btn-outline-light {
        color: #00ff00;
        border: 1px solid #00ff00;
        background: rgba(0, 255, 0, 0.1);
        border-radius: 4px;
        padding: 8px 16px;
        font-weight: 600;
        font-family: 'Courier New', monospace;
        transition: all 0.3s ease;
    }
    
    .btn-outline-light:hover {
        background: #00ff00;
        color: #000000;
        border-color: #00ff00;
        box-shadow: 0 0 15px rgba(0, 255, 0, 0.5);
        text-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
    }
    
    .btn-outline-dark {
        background: rgba(0, 255, 0, 0.2);
        border: 1px solid #00ff00;
        color: #00ff00;
        border-radius: 4px;
        padding: 12px 24px;
        font-weight: 700;
        font-family: 'Courier New', monospace;
        transition: all 0.3s ease;
        width: 100%;
    }
    
    .btn-outline-dark:hover {
        background: #00ff00;
        color: #000000;
        border-color: #00ff00;
        box-shadow: 0 0 20px rgba(0, 255, 0, 0.7);
        transform: translateY(-2px);
    }
    
    .animate-in {
        animation: terminalIn 0.6s ease-out forwards;
        opacity: 0;
    }
    
    @keyframes terminalIn {
        from { 
            opacity: 0; 
            transform: translateY(20px); 
        }
        to { 
            opacity: 1; 
            transform: translateY(0); 
        }
    }
    
    .input-hint {
        color: #00ff00;
        opacity: 0.7;
        font-size: 11px;
        margin-top: 5px;
        margin-left: 2px;
        font-family: 'Courier New', monospace;
    }
    
    /* Matrix scan line effect */
    .card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, transparent, #00ff00, transparent);
        animation: scanLine 2s linear infinite;
    }
    
    @keyframes scanLine {
        0% { transform: translateY(0); }
        100% { transform: translateY(100%); }
    }
    
    /* Terminal text effect */
    .terminal-text {
        color: #00ff00;
        text-shadow: 0 0 5px rgba(0, 255, 0, 0.5);
    }
    
    /* Navigation menu items styling */
    .nav-link {
        color: #00ff00 !important;
        font-family: 'Courier New', monospace;
        border-left: 2px solid transparent;
        transition: all 0.3s ease;
    }
    
    .nav-link:hover {
        background: rgba(0, 255, 0, 0.1) !important;
        border-left: 2px solid #00ff00;
        color: #00ff66 !important;
    }
    
    .navbar-toggler {
        border: 1px solid #00ff00 !important;
        color: #00ff00 !important;
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(0, 255, 0, 1)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
    }
</style>

<div class="row justify-content-center pt-4">
    <div class="col-lg-10 col-xl-8">
        <?= $this->include('Layout/msgStatus') ?>
    </div>
    <div class="col-lg-10 col-xl-8 mb-4 animate-in">
        <div class="card position-relative">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-terminal me-3"></i>
                        <div>
                            <div class="fw-bold">[ROOT@SYSTEM:~] ACCOUNT_MANAGEMENT</div>
                            <small class="opacity-75">> Editing User: <?= getName($target) ?></small>
                        </div>
                    </div>
                    <div>
                        <a class="btn btn-outline-light btn-sm" href="<?= site_url('admin/manage-users') ?>">
                            <i class="bi bi-arrow-left me-1"></i> ../BACK
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?= form_open() ?>
                <input type="hidden" name="user_id" value="<?= $target->id_users ?>">
                
                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-md-6 mb-3">
                        <label for="username" class="form-label">> USERNAME</label>
                        <input type="text" name="username" id="username" class="form-control terminal-text" placeholder="Enter username" value="<?= old('username') ?: $target->username ?>">
                        <?php if ($validation->hasError('username')) : ?>
                            <small class="text-danger mt-1 d-block">[ERROR] <?= $validation->getError('username') ?></small>
                        <?php endif; ?>
                        <div class="input-hint">[INFO] Unique user identifier</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="fullname" class="form-label">> FULL_NAME</label>
                        <input type="text" name="fullname" id="fullname" class="form-control terminal-text" placeholder="Enter full name" value="<?= old('fullname') ?: $target->fullname ?>">
                        <?php if ($validation->hasError('fullname')) : ?>
                            <small class="text-danger mt-1 d-block">[ERROR] <?= $validation->getError('fullname') ?></small>
                        <?php endif; ?>
                        <div class="input-hint">[INFO] User's complete name</div>
                    </div>

                    <!-- Account Settings -->
                    <div class="col-md-6 mb-3">
                        <label for="level" class="form-label">> USER_ROLE</label>
                        <?php $sel_level = ['' => '[SELECT_ROLE]', '1' => '[ROOT] OWNER', '2' => '[ADMIN] ADMIN', '3' => '[USER] RESELLER']; ?>
                        <?= form_dropdown(['class' => 'form-select terminal-text', 'name' => 'level', 'id' => 'level'], $sel_level, $target->level) ?>
                        <div class="input-hint">[INFO] Set access permissions level</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">> ACCOUNT_STATUS</label>
                        <?php $sel_status = ['' => '[SELECT_STATUS]', '2' => '[BLOCKED] BANNED', '1' => '[ACTIVE] ACTIVE', '3' => '[EXPIRED] EXPIRED']; ?>
                        <?= form_dropdown(['class' => 'form-select terminal-text', 'name' => 'status', 'id' => 'status'], $sel_status, $target->status) ?>
                        <div class="input-hint">[INFO] Current account state</div>
                    </div>

                    <!-- Financial Settings -->
                    <div class="col-md-6 mb-3">
                        <label for="saldo" class="form-label">> BALANCE</label>
                        <input type="number" name="saldo" id="saldo" class="form-control terminal-text" placeholder="Enter balance amount" value="<?= old('saldo') ?: $target->saldo ?>">
                        <?php if ($validation->hasError('saldo')) : ?>
                            <small class="text-danger mt-1 d-block">[ERROR] <?= $validation->getError('saldo') ?></small>
                        <?php endif; ?>
                        <div class="input-hint">[INFO] User's current balance</div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label for="uplink" class="form-label">> UPLINK</label>
                        <input type="text" name="uplink" id="uplink" class="form-control terminal-text" placeholder="Enter uplink reference" value="<?= old('uplink') ?: $target->uplink ?>">
                        <?php if ($validation->hasError('uplink')) : ?>
                            <small class="text-danger mt-1 d-block">[ERROR] <?= $validation->getError('uplink') ?></small>
                        <?php endif; ?>
                        <div class="input-hint">[INFO] Referral or parent user</div>
                    </div>

                    <!-- Account Expiration -->
                    <div class="col-12 mb-4">
                        <label for="expiration" class="form-label">> EXPIRATION_DATE</label>
                        <input type="text" name="expiration" id="expiration" class="form-control terminal-text" placeholder="YYYY-MM-DD HH:MM:SS" value="<?= old('expiration') ?: $target->expiration_date ?>">
                        <?php if ($validation->hasError('expiration')) : ?>
                            <small class="text-danger mt-1 d-block">[ERROR] <?= $validation->getError('expiration') ?></small>
                        <?php endif; ?>
                        <div class="input-hint">[INFO] Account expiration timestamp</div>
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-outline-dark py-2">
                            <i class="bi bi-play-fill me-2"></i> EXECUTE_UPDATE_COMMAND
                        </button>
                    </div>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.animate-in');
        animatedElements.forEach(element => {
            element.style.animationPlayState = 'running';
        });

        // Force navbar to front
        const navbar = document.querySelector('.navbar');
        const offcanvas = document.querySelector('.offcanvas');
        
        if (navbar) {
            navbar.style.zIndex = '9999';
            navbar.style.position = 'fixed';
            navbar.style.width = '100%';
        }
        
        if (offcanvas) {
            offcanvas.style.zIndex = '10000';
        }

        // Add terminal-like typing effect to inputs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.animation = 'none';
            });
        });
    });
</script>
<?= $this->endSection() ?>