<?= $this->extend('Layout/Starter') ?>

<?= $this->section('content') ?>

<style>
  :root {
    --bg-dark: #03040a;
    --panel-grad-start: rgba(3,5,10,0.85);
    --panel-grad-end: rgba(6,8,12,0.75);
    --neon: #00ff88;
    --neon-2: #6ef2b1;
    --muted: #9aa6a6;
    --glass: rgba(255,255,255,0.03);
    --accent-border: rgba(0,255,136,0.15);
  }

  html, body {
    height: 100%;
    margin: 0;
    font-family: "Share Tech Mono", monospace;
    background: var(--bg-dark);
    color: var(--neon);
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
  }

  /* Simplified background */
  body::before {
    content: "";
    position: fixed;
    inset: 0;
    z-index: -2;
    background: 
      radial-gradient(circle at 20% 80%, rgba(0,255,136,0.1) 0%, transparent 50%),
      radial-gradient(circle at 80% 20%, rgba(110,242,177,0.05) 0%, transparent 50%),
      var(--bg-dark);
  }

  /* Scanlines */
  .scanlines {
    position: fixed;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    background: repeating-linear-gradient(0deg, 
      rgba(0,255,136,0.03) 0px, 
      rgba(0,255,136,0.03) 1px, 
      transparent 1px, 
      transparent 3px
    );
    animation: scan 8s linear infinite;
  }

  @keyframes scan {
    from { transform: translateY(0); }
    to { transform: translateY(100px); }
  }

  /* Loading Overlay */
  .loader-overlay {
    position: fixed;
    inset: 0;
    background: var(--bg-dark);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    transition: opacity 0.5s ease, visibility 0.5s;
  }

  .loader-overlay.hidden {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }

  .loader-terminal {
    width: 600px;
    max-width: 90%;
    background: rgba(0,0,0,0.8);
    border: 1px solid var(--neon);
    border-radius: 8px;
    padding: 20px;
    color: var(--neon);
    font-family: "Courier New", monospace;
    font-size: 14px;
    line-height: 1.4;
    box-shadow: 0 0 30px rgba(0,255,136,0.2);
  }

  .terminal-line {
    margin-bottom: 8px;
    opacity: 0;
    animation: fadeIn 0.3s ease forwards;
  }

  .terminal-prompt {
    color: var(--neon-2);
  }

  .terminal-text {
    color: var(--neon);
  }

  .terminal-success {
    color: #00ff00;
  }

  .terminal-warning {
    color: #ffff00;
  }

  .terminal-error {
    color: #ff0000;
  }

  .cursor {
    display: inline-block;
    width: 8px;
    height: 16px;
    background: var(--neon);
    margin-left: 2px;
    animation: blink 1s infinite;
  }

  @keyframes blink {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0; }
  }

  @keyframes fadeIn {
    to { opacity: 1; }
  }

  /* Main container */
  .login-container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    opacity: 0;
    animation: fadeInUp 0.8s ease 2.5s forwards;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
    from {
      opacity: 0;
      transform: translateY(20px);
    }
  }

  /* Card layout */
  .card {
    width: 900px;
    max-width: 95%;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    border: 1px solid var(--accent-border);
    background: linear-gradient(135deg, var(--panel-grad-start), var(--panel-grad-end));
    box-shadow: 
      0 20px 60px rgba(0,0,0,0.8),
      inset 0 1px 0 rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    transform: translateY(20px);
    animation: cardSlideIn 0.8s ease 3s forwards;
  }

  @keyframes cardSlideIn {
    to {
      transform: translateY(0);
    }
  }

  /* Left panel */
  .card-aside {
    width: 40%;
    padding: 30px 25px;
    display: flex;
    flex-direction: column;
    gap: 20px;
    background: rgba(0,0,0,0.3);
    border-right: 1px solid var(--accent-border);
  }

  .aside-title {
    font-size: 20px;
    font-weight: 800;
    color: var(--neon);
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background: var(--neon);
    box-shadow: 0 0 15px var(--neon);
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
  }

  .aside-sub {
    font-size: 13px;
    color: var(--muted);
    line-height: 1.4;
  }

  /* Terminal */
  .terminal {
    background: rgba(0,0,0,0.4);
    border-radius: 8px;
    padding: 15px;
    color: var(--neon-2);
    font-size: 12px;
    font-family: "Courier New", monospace;
    height: 200px;
    overflow: auto;
    border: 1px solid rgba(0,255,136,0.1);
  }

  .ln {
    opacity: 0.9;
    margin-bottom: 8px;
    display: flex;
    justify-content: space-between;
  }

  .ok { color: var(--neon); }
  .err { color: #ff6b6b; }

  /* Right panel */
  .card-main {
    flex: 1;
    padding: 30px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 10px;
  }

  .card-main h2 {
    margin: 0 0 10px 0;
    font-size: 22px;
    color: var(--neon);
    letter-spacing: 1px;
  }

  .lead {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 20px;
  }

  /* Form elements - FIXED TEXT COLOR */
  label {
    color: var(--muted);
    font-size: 13px;
    margin-bottom: 8px;
    display: block;
  }

  .form-group {
    margin-bottom: 20px;
    position: relative;
  }

  .form-control {
    width: 100%;
    background: rgba(0,0,0,0.5);
    border: 1px solid rgba(0,255,136,0.2);
    color: var(--neon) !important; /* Force green text color */
    border-radius: 8px;
    padding: 14px 16px;
    outline: none;
    font-family: inherit;
    font-size: 14px;
    transition: all 0.3s ease;
  }

  .form-control::placeholder {
    color: rgba(0,255,136,0.4) !important;
  }

  .form-control:focus {
    border-color: var(--neon);
    box-shadow: 0 0 20px rgba(0,255,136,0.3);
    background: rgba(0,0,0,0.7);
    color: var(--neon) !important;
  }

  /* Ensure all input text is green */
  input, textarea, select {
    color: var(--neon) !important;
  }

  .input-icon i {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--neon);
    font-size: 16px;
  }

  /* Button */
  .btn-login {
    width: 100%;
    padding: 14px;
    border-radius: 8px;
    font-weight: 800;
    letter-spacing: 1px;
    border: 1px solid var(--neon);
    background: rgba(0,255,136,0.1);
    color: var(--neon);
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
  }

  .btn-login:hover {
    background: var(--neon);
    color: #000 !important;
    box-shadow: 0 0 30px rgba(0,255,136,0.5);
    transform: translateY(-2px);
  }

  /* Footer */
  .footer-note {
    color: var(--muted);
    font-size: 13px;
    margin-top: 15px;
    text-align: center;
  }

  .footer-note a {
    color: var(--neon);
    font-weight: 700;
    text-decoration: none;
  }

  .footer-note a:hover {
    text-decoration: underline;
  }

  /* Responsive */
  @media (max-width: 768px) {
    .card {
      flex-direction: column;
    }
    
    .card-aside {
      width: 100%;
      order: 2;
      padding: 20px;
    }
    
    .card-main {
      order: 1;
      padding: 25px;
    }
    
    .terminal {
      height: 150px;
    }

    .loader-terminal {
      width: 95%;
      font-size: 12px;
    }
  }

  /* Glitch effect */
  .glitch {
    position: relative;
    display: inline-block;
  }

  .glitch::before {
    content: attr(data-text);
    position: absolute;
    left: 2px;
    text-shadow: -2px 0 var(--neon-2);
    animation: glitch 3s infinite linear;
    opacity: 0.8;
  }

  @keyframes glitch {
    0%, 100% { transform: translate(0); }
    20% { transform: translate(-2px, 2px); }
    40% { transform: translate(-2px, -2px); }
    60% { transform: translate(2px, 2px); }
    80% { transform: translate(2px, -2px); }
  }
</style>

<!-- Loading Terminal -->
<div class="loader-overlay" id="loaderOverlay">
  <div class="loader-terminal">
    <div class="terminal-line" style="animation-delay: 0.2s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Initializing KILLER VIP System...</span>
    </div>
    <div class="terminal-line" style="animation-delay: 0.6s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Loading security protocols</span>
      <span class="terminal-success"> [OK]</span>
    </div>
    <div class="terminal-line" style="animation-delay: 1.0s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Establishing encrypted connection</span>
      <span class="terminal-success"> [SECURE]</span>
    </div>
    <div class="terminal-line" style="animation-delay: 1.4s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Verifying system integrity</span>
      <span class="terminal-warning"> [PENDING]</span>
    </div>
    <div class="terminal-line" style="animation-delay: 1.8s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Booting user interface</span>
      <span class="terminal-success"> [COMPLETE]</span>
    </div>
    <div class="terminal-line" style="animation-delay: 2.2s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">System ready for authentication</span>
      <span class="terminal-success"> [SUCCESS]</span>
    </div>
    <div class="terminal-line" style="animation-delay: 2.6s">
      <span class="terminal-prompt">$></span> 
      <span class="terminal-text">Welcome to KILLER VIP</span>
      <span class="cursor"></span>
    </div>
  </div>
</div>

<div class="scanlines" aria-hidden="true"></div>

<div class="login-container">
  <div class="card">
    <!-- Left Panel -->
    <aside class="card-aside">
      <div>
        <div class="aside-title">
          <span class="dot"></span>
          <span>KILLER VIP</span>
        </div>
        <div class="aside-sub">
          Secure Access Panel • Stealth Mode Activated
        </div>
      </div>

      <div class="terminal">
        <div class="ln">
          <span>> SYSTEM: Initializing...</span>
          <span class="ok">OK</span>
        </div>
        <div class="ln">
          <span>> AUTH: Security check</span>
          <span class="ok">OK</span>
        </div>
        <div class="ln">
          <span>> NETWORK: Secure tunnel</span>
          <span class="ok">OK</span>
        </div>
        <div class="ln">
          <span>> INTERFACE: Loading UI</span>
          <span class="ok">OK</span>
        </div>
        <div class="ln">
          <span>> READY: Awaiting credentials</span>
          <span class="ok">OK</span>
        </div>
      </div>

      <div style="margin-top: auto; font-size: 12px; color: var(--muted);">
        <small>All access attempts are logged and monitored</small>
      </div>
    </aside>

    <!-- Right Panel -->
    <main class="card-main">
      <h2 class="glitch" data-text="SECURE LOGIN">SECURE LOGIN</h2>
      <div class="lead">Enter your credentials to access the system</div>

      <?= form_open() ?>
        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" class="form-control" name="username" id="username" 
                 placeholder="Enter username" required value="<?= old('username') ?>">
          <i class="bi bi-person-fill"></i>
          <?php if ($validation->hasError('username')) : ?>
            <small style="color: #ff6b6b; font-size: 12px; margin-top: 5px; display: block;">
              <?= $validation->getError('username') ?>
            </small>
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" class="form-control" name="password" id="password" 
                 placeholder="Enter password" required>
          <i class="bi bi-lock-fill"></i>
          <?php if ($validation->hasError('password')) : ?>
            <small style="color: #ff6b6b; font-size: 12px; margin-top: 5px; display: block;">
              <?= $validation->getError('password') ?>
            </small>
          <?php endif; ?>
        </div>

        <input type="hidden" name="ip" value="<?php echo $_SERVER['HTTP_USER_AGENT']; ?>">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
          <label style="display: flex; align-items: center; gap: 8px; margin: 0; cursor: pointer;">
            <input type="checkbox" name="stay_log" value="yes" style="accent-color: var(--neon);">
            <span style="color: var(--muted); font-size: 13px;">Remember me</span>
          </label>
          <a href="#" style="color: var(--muted); font-size: 13px; text-decoration: none;">
            Forgot password?
          </a>
        </div>

        <div class="form-group">
          <button type="submit" class="btn-login">
            ACCESS SYSTEM
          </button>
        </div>

        <div class="footer-note">
          Need access? <a href="<?= site_url('register') ?>">Create account</a>
        </div>
      <?= form_close() ?>
    </main>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Hide loader after 3 seconds
    setTimeout(() => {
      const loader = document.getElementById('loaderOverlay');
      if (loader) {
        loader.classList.add('hidden');
      }
    }, 3000);

    // Add focus effects
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
      });
    });

    // Add real-time terminal updates
    const terminal = document.querySelector('.terminal');
    if (terminal) {
      setTimeout(() => {
        const newLine = document.createElement('div');
        newLine.className = 'ln';
        newLine.innerHTML = '<span>> SESSION: Ready for authentication</span> <span class="ok">OK</span>';
        terminal.appendChild(newLine);
        terminal.scrollTop = terminal.scrollHeight;
      }, 1000);
    }

    // Quick focus with '/' key
    document.addEventListener('keydown', function(e) {
      if (e.key === '/' && !e.target.matches('input, textarea')) {
        e.preventDefault();
        document.getElementById('username')?.focus();
      }
    });

    // Auto-focus username after load
    setTimeout(() => {
      document.getElementById('username')?.focus();
    }, 3500);
  });
</script>

<?= $this->endSection() ?>