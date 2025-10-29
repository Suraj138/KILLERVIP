<?php if (session()->getFlashdata('msgDanger')) : ?>
    <div class="alert custom-alert danger-alert" role="alert">
        <div class="alert-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <div class="alert-content">
            <span class="hacker-typewriter"><?= session()->getFlashdata('msgDanger') ?></span>
            <div class="hacker-slogan" id="hackerSlogan"></div>
        </div>
    </div>
<?php elseif (session()->getFlashdata('msgSuccess')) : ?>
    <div class="alert custom-alert success-alert" role="alert">
        <div class="alert-icon"><i class="bi bi-check-circle-fill"></i></div>
        <div class="alert-content">
            <span class="hacker-typewriter"><?= session()->getFlashdata('msgSuccess') ?></span>
            <div class="hacker-slogan" id="hackerSlogan"></div>
        </div>
    </div>
<?php elseif (session()->getFlashdata('msgWarning')) : ?>
    <div class="alert custom-alert warning-alert" role="alert">
        <div class="alert-icon"><i class="bi bi-exclamation-circle-fill"></i></div>
        <div class="alert-content">
            <span class="hacker-typewriter"><?= session()->getFlashdata('msgWarning') ?></span>
            <div class="hacker-slogan" id="hackerSlogan"></div>
        </div>
    </div>
<?php else : ?>
    <?php if (session()->has('userid')) : ?>
        <?php if (isset($messages)) : ?>
            <div class="alert custom-alert <?= $messages[1] ?>-alert" role="alert">
                <div class="alert-icon">
                    <?php if ($messages[1] == 'primary'): ?>
                        <i class="bi bi-info-circle-fill"></i>
                    <?php elseif ($messages[1] == 'success'): ?>
                        <i class="bi bi-check-circle-fill"></i>
                    <?php elseif ($messages[1] == 'danger'): ?>
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    <?php elseif ($messages[1] == 'warning'): ?>
                        <i class="bi bi-exclamation-circle-fill"></i>
                    <?php else: ?>
                        <i class="bi bi-bell-fill"></i>
                    <?php endif; ?>
                </div>
                <div class="alert-content">
                    <span class="hacker-typewriter"><?= $messages[0] ?></span>
                    <div class="hacker-slogan" id="hackerSlogan"></div>
                </div>
            </div>
        <?php else : ?>
            <div class="alert custom-alert primary-alert" role="alert">
                <div class="alert-icon"><i class="bi bi-person-check-fill"></i></div>
                <div class="alert-content">
                    <span class="hacker-typewriter">Welcome back, <span class="fw-bold"><?= getName($user) ?></span>!</span>
                    <div class="hacker-slogan" id="hackerSlogan"></div>
                </div>
            </div>
        <?php endif; ?>
    <?php else : ?>
        <div class="alert custom-alert primary-alert" role="alert">
            <div class="alert-icon"><i class="bi bi-person-fill"></i></div>
            <div class="alert-content">
                <span class="hacker-typewriter">Welcome Stranger... Access Restricted!</span>
                <div class="hacker-slogan" id="hackerSlogan"></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
<?php endif; ?>


<style>
    .custom-alert {
        display: flex;
        align-items: center;
        padding: 15px;
        border-radius: 12px;
        margin-bottom: 20px;
        background-color: rgba(0, 0, 0, 0.85);
        backdrop-filter: blur(6px);
        box-shadow: 0 0 20px rgba(0, 255, 0, 0.2);
        border: 1px solid rgba(0, 255, 0, 0.2);
        color: #0f0;
        position: relative;
        overflow: hidden;
        animation: fadeIn 0.5s ease-out forwards;
        font-family: "Fira Code", monospace;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .alert-icon {
        margin-right: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: rgba(0, 255, 0, 0.1);
        font-size: 18px;
        box-shadow: 0 0 10px rgba(0,255,0,0.5);
    }

    .alert-content {
        flex: 1;
        font-weight: 500;
    }

    /* Neon Borders */
    .primary-alert { border-left: 5px solid #0ff; }
    .success-alert { border-left: 5px solid #0f0; }
    .danger-alert { border-left: 5px solid #f00; }
    .warning-alert { border-left: 5px solid #ff0; }

    /* Typewriter hacker effect */
    .hacker-typewriter {
        overflow: hidden;
        white-space: nowrap;
        border-right: 2px solid #0f0;
        animation: typing 3s steps(30, end), blink 0.7s step-end infinite;
        display: inline-block;
    }
    @keyframes typing {
        from { width: 0 }
        to { width: 100% }
    }
    @keyframes blink {
        from, to { border-color: transparent }
        50% { border-color: #0f0 }
    }

    /* Hacker slogans */
    .hacker-slogan {
        margin-top: 5px;
        font-size: 0.9rem;
        color: #0ff;
        text-shadow: 0 0 8px rgba(0,255,255,0.7);
        min-height: 20px;
    }

    /* Close button */
    .custom-alert .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
</style>

<script>
    const slogans = [
        ">> Access Granted... Stay Vigilant.",
        ">> Encrypt Everything. Decrypt Nothing.",
        ">> Warning: Eyes are Watching...",
        ">> System Secure: Trust No One.",
        ">> Hack the Planet. Secure Your Node.",
        ">> Zero Trust. Maximum Security.",
        ">> Firewall Up. Intruders Down."
    ];

    let sloganIndex = 0;
    const sloganEl = document.getElementById("hackerSlogan");

    function typeSlogan(text, i = 0) {
        if (i < text.length) {
            sloganEl.innerHTML = text.substring(0, i + 1) + "<span class='cursor'>|</span>";
            setTimeout(() => typeSlogan(text, i + 1), 50);
        } else {
            setTimeout(showNextSlogan, 2000);
        }
    }

    function showNextSlogan() {
        sloganIndex = (sloganIndex + 1) % slogans.length;
        sloganEl.innerHTML = "";
        typeSlogan(slogans[sloganIndex]);
    }

    // Start typing first slogan
    typeSlogan(slogans[sloganIndex]);
</script>
