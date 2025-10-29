<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>
<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        background: radial-gradient(circle at top left, #0f0f0f, #000, #000);
        font-family: 'Segoe UI', sans-serif;
        color: #00ffaa;
        overflow-x: hidden;
    }

    /* Matrix background effect */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: url('https://i.ibb.co/bLQnYmS/matrix-bg.gif') repeat;
        opacity: 0.12;
        z-index: 0;
    }

    /* Navbar / sidebar fix */
    .navbar, .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1100;
    }

    /* Main content wrapper */
    .main-content {
        margin-top: 80px; /* navbar height ke hisaab se */
        padding: 20px;
        position: relative;
        z-index: 1;
    }

    .card {
        background-color: rgba(0, 0, 0, 0.65) !important;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(0, 255, 170, 0.3);
        border-radius: 15px;
        box-shadow: 0 0 20px rgba(0, 255, 170, 0.3);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        margin-bottom: 25px;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 35px rgba(0, 255, 170, 0.5);
    }

    .card-header {
        background-color: rgba(0, 255, 170, 0.05) !important;
        border-bottom: 1px solid rgba(0, 255, 170, 0.3);
        color: #00ffaa !important;
        font-weight: 600;
        padding: 15px 20px;
        text-shadow: 0 0 8px #00ffaa;
    }

    .card-body {
        padding: 20px;
        color: #fff;
    }

    .form-control {
        background-color: rgba(0, 0, 0, 0.6);
        border: 1px solid rgba(0, 255, 170, 0.3);
        color: #00ffaa;
        border-radius: 8px;
        transition: 0.3s;
    }

    .form-control:focus {
        background-color: rgba(0, 255, 170, 0.05);
        border-color: #00ffaa;
        color: #00ffaa;
        box-shadow: 0 0 10px #00ffaa;
    }

    .form-control::placeholder {
        color: rgba(0, 255, 170, 0.4);
    }

    label {
        color: #00ffaa;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .btn-outline-primary, .btn-outline-success {
        color: #00ffaa;
        border: 1px solid rgba(0, 255, 170, 0.5);
        background: rgba(0, 255, 170, 0.05);
        transition: all 0.3s ease;
    }

    .btn-outline-primary:hover, .btn-outline-success:hover {
        background: #00ffaa;
        color: #000;
        box-shadow: 0 0 12px #00ffaa;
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

<div class="main-content"><!-- content wrapper start -->
    <div class="row">
        <div class="col-lg-12">
            <?= $this->include('Layout/msgStatus') ?>
        </div>
        <div class="col-lg-6 animate-in" style="animation-delay: 0.1s">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-key me-2"></i> Change Password
                </div>
                <div class="card-body">
                    <?= form_open() ?>

                    <input type="hidden" name="password_form" value="1">
                    <div class="form-group mb-3">
                        <label for="current">Current Password</label>
                        <input type="password" name="current" id="current" class="form-control mt-2" placeholder="Enter your current password">
                        <?php if ($validation->hasError('current')) : ?>
                            <small id="help-current" class="text-danger"><?= $validation->getError('current') ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" class="form-control mt-2" placeholder="Enter your new password" aria-describedby="help-password">
                        <?php if ($validation->hasError('password')) : ?>
                            <small id="help-password" class="text-danger"><?= $validation->getError('password') ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password2">Confirm Password</label>
                        <input type="password" name="password2" id="password2" class="form-control mt-2" placeholder="Confirm your new password" aria-describedby="help-password2">
                        <?php if ($validation->hasError('password2')) : ?>
                            <small id="help-password2" class="text-danger"><?= $validation->getError('password2') ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group my-3">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="bi bi-check-circle me-2"></i> Change Password
                        </button>
                    </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
        <div class="col-lg-6 animate-in" style="animation-delay: 0.2s">
            <div class="card mb-3">
                <div class="card-header">
                    <i class="bi bi-person-circle me-2"></i> Account Information
                </div>
                <div class="card-body">
                    <?= form_open() ?>

                    <input type="hidden" name="fullname_form" value="1">
                    <div class="form-group mb-3">
                        <label for="fullname">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="form-control mt-2" placeholder="Enter your full name" aria-describedby="help-fullname" value="<?= old('fullname') ?: ($user->fullname ?: '') ?>">
                        <?php if ($validation->hasError('fullname')) : ?>
                            <small id="help-fullname" class="text-danger"><?= $validation->getError('fullname') ?></small>
                        <?php endif; ?>
                    </div>
                    <div class="form-group my-3">
                        <button type="submit" class="btn btn-outline-success">
                            <i class="bi bi-save me-2"></i> Update Account
                        </button>
                    </div>
                    <?= form_close() ?>
                </div>
            </div>
        </div>
    </div>
</div><!-- content wrapper end -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.animate-in');
        animatedElements.forEach(element => {
            element.style.animationPlayState = 'running';
        });
    });
</script>
<?= $this->endSection() ?>
