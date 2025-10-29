<?php
include('conn.php');
include('mail.php');

// for maintainece mode
$sql1 ="select * from onoff where id=1";
$result1 = mysqli_query($conn, $sql1);
$userDetails1 = mysqli_fetch_assoc($result1);

// for ftext and status
$sql2 ="select * from _ftext where id=1";
$result2 = mysqli_query($conn, $sql2);
$userDetails2 = mysqli_fetch_assoc($result2);

// for Features Status
$sql3 = "SELECT * FROM Feature WHERE id=1";
$result3 = mysqli_query($conn, $sql3);
$ModFeatureStatus = mysqli_fetch_assoc($result3);

?>

<?= $this->extend('Layout/Starter') ?>
<?= $this->section('content') ?>

<!-- ====== Hacker / Matrix UI + Menu-overlap fix (UI only, PHP logic unchanged) ====== -->
<style>
  /* page + basic font */
  :root{
    --neon: #00ff66;
    --neon-dim: rgba(0,255,102,0.12);
    --panel-bg: rgba(0,0,0,0.72);
    --muted: rgba(255,255,255,0.18);
  }
  html,body{height:100%;margin:0;font-family: "Courier New", monospace;background:#000;color:var(--neon);-webkit-font-smoothing:antialiased}
  /* canvas will sit as background */
  #matrix-canvas{ position: fixed; inset:0; z-index: 0; pointer-events: none; }

  /* ensure navbar (from Layout/Starter) stays above background and menus work */
  .navbar, .topbar, .sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1100 !important;
    background: rgba(0,0,0,0.75) !important;
    border-bottom: 1px solid rgba(0,255,102,0.06);
    backdrop-filter: blur(4px);
  }

  /* main content pushed below navbar to avoid sandwich overlap */
  .main-content { 
    position: relative; 
    z-index: 1050; 
    margin-top: 64px; /* adjust if your navbar height differs */
    padding: 20px;
  }

  /* cards: glass + neon border */
  .card {
    background: var(--panel-bg) !important;
    border: 1px solid var(--neon-dim) !important;
    border-radius: 12px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.6), 0 0 18px rgba(0,255,102,0.04);
    transition: transform .18s ease, box-shadow .18s ease;
    overflow: hidden;
  }
  .card:hover{ transform: translateY(-6px); box-shadow: 0 18px 60px rgba(0,255,102,0.06); }

  .card-header{
    background: linear-gradient(90deg, rgba(0,255,102,0.02), rgba(0,255,102,0.01)) !important;
    border-bottom: 1px solid rgba(0,255,102,0.06);
    color: var(--neon);
    font-weight:700;
    text-shadow: 0 0 8px rgba(0,255,102,0.06);
    padding: 14px 18px;
  }

  .card-body{ padding: 18px; color: var(--neon); }

  /* inputs */
  .form-control, .form-select, textarea {
    background: rgba(0,0,0,0.56);
    border: 1px solid rgba(0,255,102,0.12);
    color: var(--neon);
    border-radius: 8px;
    padding: 8px 12px;
  }
  .form-control::placeholder{ color: rgba(0,255,102,0.28); font-style: italic; }
  .form-control:focus{
    outline: none;
    border-color: var(--neon);
    box-shadow: 0 0 10px rgba(0,255,102,0.08);
    background: rgba(0,0,0,0.72);
    color: var(--neon);
  }
  .input-group-text {
    background: rgba(0,0,0,0.5);
    color: var(--neon);
    border: 1px solid rgba(0,255,102,0.08);
  }

  /* buttons */
  .btn-outline-primary, .btn-outline-success, .btn-outline-danger, .btn-outline-warning {
    color: var(--neon) !important;
    background: transparent !important;
    border: 1px solid rgba(0,255,102,0.12) !important;
  }
  .btn-outline-primary:hover, .btn-outline-success:hover, .btn-outline-danger:hover, .btn-outline-warning:hover {
    background: rgba(0,255,102,0.08) !important;
    color: #000 !important;
    box-shadow: 0 6px 30px rgba(0,255,102,0.06);
  }

  /* hacks switch (neat) */
  .hacks {
    display:flex; align-items:center; justify-content:space-between;
    padding:10px 14px; border-radius:8px;
    background: rgba(0,0,0,0.28); border: 1px solid rgba(0,255,102,0.06);
    margin-bottom:10px;
  }
  .hacks:hover{ background: rgba(0,255,102,0.03); }

  .switch{ position: relative; width:50px; height:24px; }
  .switch input{ display:none; }
  .slider{ position:absolute; inset:0; background: rgba(255,255,255,0.06); border-radius:24px; transition: .28s; }
  .slider:before{ content:""; position:absolute; width:18px; height:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.28s; }
  .switch input:checked + .slider{ background: rgba(0,255,102,0.28); box-shadow: 0 2px 8px rgba(0,255,102,0.06); }
  .switch input:checked + .slider:before{ transform: translateX(26px); background:#0f0; }

  /* animations */
  .animate-in{ animation: slideFade .5s ease-out forwards; opacity:0; }
  @keyframes slideFade{ from{opacity:0; transform: translateY(18px)} to{opacity:1; transform:translateY(0)} }

  /* responsive tweak */
  @media (max-width: 767px){
    .main-content{ margin-top: 72px; padding: 14px; }
    .card-header{ padding:12px; }
  }
</style>

<!-- Matrix canvas background (lightweight) -->
<canvas id="matrix-canvas" aria-hidden="true"></canvas>

<div class="main-content"><!-- ensure navbar doesn't overlap content -->
  <div class="row">
      <div class="col-lg-12">
          <?= $this->include('Layout/msgStatus') ?>
      </div>
  </div>

  <div class="row">
      <?php if($user->level != 2) : ?>
      <div class="col-lg-6">
          <div class="card mb-3 animate-in" style="animation-delay: 0.08s">
              <div class="card-header">
                  <i class="bi bi-server me-2"></i> 𝑺𝒆𝒓𝒗𝒆𝒓 𝑩𝒂𝒔𝒆𝒅 𝑴𝒐𝒅
              </div>
              <div class="card-body">
                  <?= form_open() ?>
                  <input type="hidden" name="status_form" value="1">
                  <div class="form-group mb-3">
                      <label for="status" class="mb-2">Current Maintenance Mode:
                          <span style="color:var(--neon); font-weight:700;"><?php echo $userDetails1['status']; ?></span>
                      </label>

                      <div class="mb-3">
                          <label id="esp" class="hacks">
                              𝐌𝐚𝐢𝐧𝐭𝐞𝐧𝐚𝐧𝐜𝐞 𝐌𝐨𝐝𝐞
                              <div class="switch">
                                  <input type="checkbox" name="radios" id="radio" value="on" <?php if ($userDetails1['status'] == "on"){?> checked="checked" <?php } ?>>
                                  <span class="slider"></span>
                              </div>
                          </label>
                      </div>

                      <label for="modname" class="mb-2">𝑶𝒇𝒇𝒍𝒊𝒏𝒆 𝑴𝒔𝒈:
                          <span style="color:var(--neon); font-weight:600;"><?php echo $userDetails1['myinput']; ?></span>
                      </label>

                      <div class="input-group mb-3">
                          <span class="input-group-text">Offline Msg</span>
                          <textarea class="form-control" placeholder="𝑆𝑒𝑟𝑣𝑒𝑟 𝑖𝑠 𝑈𝑛𝑑𝑒𝑟 𝑀𝑎𝑖𝑛𝑡𝑎𝑖𝑛𝑎𝑛𝑐𝑒" name="myInput" id="myInput" rows="1"></textarea>
                      </div>

                  </div>

                  <div class="form-group my-2">
                      <button type="submit" class="btn btn-outline-primary">
                          <i class="bi bi-arrow-clockwise me-2"></i> 𝑼𝒑𝒅𝒂𝒕𝒆
                      </button>
                  </div>
                  <?= form_close() ?>
              </div>
          </div>
      </div>
      <?php endif; ?>

      <div class="col-lg-6">
          <div class="card mb-3 animate-in" style="animation-delay: 0.16s">
              <div class="card-header">
                  <i class="bi bi-toggles me-2"></i> 𝐌𝐨𝐝 𝐅𝐞𝐚𝐭𝐮𝐫𝐞
              </div>
              <div class="card-body">
                  <?= form_open() ?>
                  <input type="hidden" name="feature_form" value="1">
                  <div class="form-group mb-3">
                      <label for="status" class="mb-3">Current Status:</label>
                      <div class="mb-2" style="color:var(--neon);font-size:13px">
                          ESP: <?php echo $ModFeatureStatus['ESP']; ?> |
                          Items: <?php echo $ModFeatureStatus['Item']; ?> |
                          AIM: <?php echo $ModFeatureStatus['AIM']; ?> |
                          SilentAim: <?php echo $ModFeatureStatus['SilentAim']; ?> |
                          BulletTrack: <?php echo $ModFeatureStatus['BulletTrack']; ?> |
                          Memory: <?php echo $ModFeatureStatus['Memory']; ?> |
                          Floating Texts: <?php echo $ModFeatureStatus['Floating']; ?> |
                          Setting: <?php echo $ModFeatureStatus['Setting']; ?>
                      </div>

                      <label id="ESP" class="hacks">
                          𝐄𝐒𝐏
                          <div class="switch">
                              <input type="checkbox" name="ESP" id="ESP" value="on" <?php if ($ModFeatureStatus['ESP'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="Item" class="hacks">
                          Items
                          <div class="switch">
                              <input type="checkbox" name="Item" id="Item" value="on" <?php if ($ModFeatureStatus['Item'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="AIM" class="hacks">
                          𝐀𝐢𝐦-𝐁𝐨𝐭
                          <div class="switch">
                              <input type="checkbox" name="AIM" id="AIM" value="on" <?php if ($ModFeatureStatus['AIM'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="SilentAim" class="hacks">
                          Silent Aim
                          <div class="switch">
                              <input type="checkbox" name="SilentAim" id="SilentAim" value="on" <?php if ($ModFeatureStatus['SilentAim'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="BulletTrack" class="hacks">
                          𝐁𝐮𝐥𝐥𝐞𝐭 𝐓𝐫𝐚𝐜𝐤
                          <div class="switch">
                              <input type="checkbox" name="BulletTrack" id="BulletTrack" value="on" <?php if ($ModFeatureStatus['BulletTrack'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="Memory" class="hacks">
                          Memory
                          <div class="switch">
                              <input type="checkbox" name="Memory" id="Memory" value="on" <?php if ($ModFeatureStatus['Memory'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="Floating" class="hacks">
                          Floating Texts
                          <div class="switch">
                              <input type="checkbox" name="Floating" id="Floating" value="on" <?php if ($ModFeatureStatus['Floating'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                      <label id="Setting" class="hacks">
                          Settings
                          <div class="switch">
                              <input type="checkbox" name="Setting" id="Setting" value="on" <?php if ($ModFeatureStatus['Setting'] == "on"){?> checked="checked" <?php } ?>>
                              <span class="slider"></span>
                          </div>
                      </label>

                  </div>

                  <div class="form-group my-2">
                      <button type="submit" class="btn btn-outline-danger">
                          <i class="bi bi-arrow-clockwise me-2"></i> 𝑼𝒑𝒅𝒂𝒕𝒆
                      </button>
                  </div>
                  <?= form_close() ?>
              </div>
          </div>
      </div>

      <div class="col-lg-6">
          <div class="card mb-3 animate-in" style="animation-delay: 0.24s">
              <div class="card-header">
                  <i class="bi bi-pencil-square me-2"></i> 𝑪𝒉𝒂𝒏𝒈𝒆 𝑴𝒐𝒅 𝑵𝒂𝒎𝒆
              </div>
              <div class="card-body">
                  <?= form_open() ?>
                  <input type="hidden" name="modname_form" value="1">
                  <div class="form-group mb-3">
                      <label for="modname" class="mb-2">Current Mod Name:
                          <span style="color:var(--neon); font-weight:600;"><?php echo $row['modname']; ?></span>
                      </label>
                      <input type="text" name="modname" id="modname" class="form-control mt-2" placeholder="𝐸𝑛𝑡𝑒𝑟 𝑌𝑜𝑢𝑟 𝑁𝑒𝑤 𝑀𝑜𝑑 𝑁𝑎𝑚𝑒" aria-describedby="help-modname" REQUIRED>
                  </div>
                  <div class="form-group my-2">
                      <button type="submit" class="btn btn-outline-warning">
                          <i class="bi bi-arrow-clockwise me-2"></i> 𝑼𝒑𝒅𝒂𝒕𝒆
                      </button>
                  </div>
                  <?= form_close() ?>
              </div>
          </div>
      </div>

      <div class="col-lg-6">
          <div class="card mb-3 animate-in" style="animation-delay: 0.32s">
              <div class="card-header">
                  <i class="bi bi-chat-text me-2"></i> 𝑪𝒉𝒂𝒏𝒈𝒆 𝑭𝒍𝒐𝒂𝒕𝒊𝒏𝒈 𝑻𝒆𝒙𝒕
              </div>
              <div class="card-body">
                  <?= form_open() ?>
                  <input type="hidden" name="_ftext" value="1">
                  <div class="form-group mb-3">
                      <label for="status" class="mb-2">Current Mod Status:
                          <span style="color:var(--neon); font-weight:600;"><?php echo $userDetails2['_status']; ?></span>
                      </label>
                      <div class="mb-3">
                          <label id="esp" class="hacks">
                              𝐒𝐚𝐟𝐞 𝐌𝐨𝐝𝐞
                              <div class="switch">
                                  <input type="checkbox" name="_ftextr" id="_ftextr" value="Safe" <?php if ($userDetails2['_status'] == "Safe"){?> checked="checked" <?php } ?>>
                                  <span class="slider"></span>
                              </div>
                          </label>
                      </div>

                      <label for="_ftext" class="mb-2">Current Floating Text:
                          <span style="color:var(--neon); font-weight:600;"><?php echo $userDetails2['_ftext']; ?></span>
                      </label>
                      <input type="text" name="_ftext" id="_ftext" class="form-control mt-2" placeholder="𝐺𝑖𝑣𝑒 𝐹𝑒𝑒𝑑𝑏𝑎𝑐𝑘 𝐸𝑙𝑠𝑒 𝐾𝑒𝑦 𝑅𝑒𝑚𝑜𝑣𝑒𝑑!" aria-describedby="help-_ftext" REQUIRED>

                  </div>
                  <div class="form-group my-2">
                      <button type="submit" class="btn btn-outline-success">
                          <i class="bi bi-arrow-clockwise me-2"></i> 𝑼𝒑𝒅𝒂𝒕𝒆
                      </button>
                  </div>
                  <?= form_close() ?>
              </div>
          </div>
      </div>

  </div> <!-- end row -->
</div> <!-- end main-content -->

<!-- small JS: run animate-in & matrix background -->
<script>
  // animate-in reveal
  document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.animate-in').forEach((el,i)=>{
      setTimeout(()=> el.style.opacity = 1, (i+1)*110);
      el.style.transform = 'translateY(0)';
    });
  });

  /* MATRIX CANVAS: lightweight falling characters */
  (function(){
    const canvas = document.getElementById('matrix-canvas');
    if(!canvas) return;
    const ctx = canvas.getContext('2d');
    let w = canvas.width = window.innerWidth;
    let h = canvas.height = window.innerHeight;
    const cols = Math.floor(w / 14) + 1;
    const yPositions = new Array(cols).fill(0);

    const chars = "01"; // binary look; change to "abcdefghijklmnopqrstuvwxyz0123456789@#$%&*" for varied chars
    function draw(){
      ctx.fillStyle = "rgba(0, 0, 0, 0.06)";
      ctx.fillRect(0,0,w,h);
      ctx.fillStyle = "rgba(0,255,102,0.15)";
      ctx.font = "13px monospace";
      for(let i=0;i<cols;i++){
        const text = chars.charAt(Math.floor(Math.random()*chars.length));
        const x = i * 14;
        const y = yPositions[i] * 14;
        ctx.fillText(text, x, y);
        if(y > h && Math.random() > 0.975) yPositions[i] = 0;
        yPositions[i]++;
      }
    }
    let raf;
    function loop(){
      draw();
      raf = requestAnimationFrame(loop);
    }
    loop();

    window.addEventListener('resize', ()=> {
      cancelAnimationFrame(raf);
      w = canvas.width = window.innerWidth;
      h = canvas.height = window.innerHeight;
    });
  })();
</script>

<?= $this->endSection() ?>
