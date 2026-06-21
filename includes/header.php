<?php
// includes/header.php
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo isset($page_title) ? $page_title . ' — Arts Store' : 'Arts Store'; ?></title>
  <link rel="stylesheet" href="<?php echo $root ?? ''; ?>css/style.css"/>
  <link rel="stylesheet" href="<?php echo $root ?? ''; ?>css/responsive.css"/>
  <link rel="stylesheet" href="<?php echo $root ?? ''; ?>css/darkmode.css"/>
  <script src="<?php echo $root ?? ''; ?>js/darkmode.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

  <style>
  /* SIMPLE VIP LOADER - 100% WORKING */
  #vip-loader{
    position:fixed;top:0;left:0;width:100%;height:100vh;
    background:linear-gradient(135deg,#1a1a2e,#2d1f4a);
    display:flex;align-items:center;justify-content:center;
    z-index:99999;transition:opacity 0.5s ease-out;
  }
  #vip-loader.hidden{opacity:0;pointer-events:none;}
  
  .loader-circle{
    width:60px;height:60px;
    border:4px solid rgba(255,255,255,0.1);
    border-top:4px solid #C9A84C;
    border-radius:50%;
    animation:spin 1s linear infinite;
    margin-bottom:20px;
  }
  @keyframes spin{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}
  
  .loader-text{
    color:#fff;font-size:24px;font-weight:800;letter-spacing:2px;
    background:linear-gradient(45deg,#C9A84C,#FFD700);
    -webkit-background-clip:text;-webkit-text-fill-color:transparent;
    background-clip:text;
  }
  .loader-sub{
    color:rgba(255,255,255,0.7);font-size:12px;letter-spacing:1px;margin-top:5px;
  }

  /* REST OF STYLES SAME */
  .announce-bar{background:#1a1a2e;height:36px;overflow:hidden;display:flex;align-items:center;position:relative;z-index:1000}
  .announce-links{display:flex;align-items:center;flex-shrink:0;border-left:1px solid rgba(255,255,255,.12);height:100%}
  .announce-links a{color:rgba(255,255,255,.65);font-size:11px;font-weight:500;letter-spacing:.06em;padding:0 16px;border-right:1px solid rgba(255,255,255,.12);height:100%;display:flex;align-items:center;text-decoration:none;transition:color .2s,background .2s;white-space:nowrap}
  .announce-links a:hover{color:#fff;background:rgba(255,255,255,.06)}
  .announce-ticker{flex:1;overflow:hidden;height:100%;display:flex;align-items:center;position:relative}
  .announce-ticker::before,.announce-ticker::after{content:'';position:absolute;top:0;bottom:0;width:40px;z-index:2;pointer-events:none}
  .announce-ticker::before{left:0;background:linear-gradient(90deg,#1a1a2e,transparent)}
  .announce-ticker::after{right:0;background:linear-gradient(270deg,#1a1a2e,transparent)}
  .announce-track{display:flex;align-items:center;white-space:nowrap;animation:tickerScroll 28s linear infinite}
  .announce-track:hover{animation-play-state:paused}
  @keyframes tickerScroll{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}
  .announce-item{display:inline-flex;align-items:center;gap:8px;padding:0 36px;font-size:11px;font-weight:500;letter-spacing:.05em;color:rgba(255,255,255,.75)}
  .ai-gold i{color:#F5C842}.ai-green i{color:#22C55E}.ai-blue i{color:#60A5FA}.ai-red i{color:#F87171}.ai-pink i{color:#F472B6}

  .nav-logo{display:flex;align-items:center;gap:12px;text-decoration:none;height:50px}
  .logo-bag-wrap{transition:transform .3s cubic-bezier(.34,1.56,.64,1)}
  .logo-bag-wrap svg{width:40px;height:auto;display:block}
  .nav-logo:hover .logo-bag-wrap{transform:scale(1.12) rotate(-4deg)}
  .logo-divider{width:1px;height:30px;background:#E0D0F5}
  .logo-text-wrap{display:flex;flex-direction:column;justify-content:center;line-height:1.2}
  .logo-arts{font-family:Georgia,serif;font-size:22px;font-weight:800;color:#1a1a2e;letter-spacing:1px;text-transform:uppercase}
  .logo-store{font-family:sans-serif;font-size:10px;font-weight:700;color:#7B5EA7;letter-spacing:4px;text-transform:uppercase}

  .nav-register-btn{
    display:inline-flex;align-items:center;gap:6px;padding:7px 16px;background:transparent;color:#7B5EA7;
    border:1.5px solid #7B5EA7;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;
    border-radius:4px;text-decoration:none;transition:background .2s,color .2s;
  }
  .nav-register-btn:hover{background:#7B5EA7;color:#fff}

  .nav-hamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;background:none;border:none;padding:6px;z-index:10001}
  .nav-hamburger span{display:block;width:24px;height:2px;background:#1a1a2e;border-radius:2px;transition:transform .35s cubic-bezier(.34,1.56,.64,1),opacity .3s ease}
  .nav-close{display:none;position:fixed;top:18px;right:20px;font-size:28px;color:#fff;cursor:pointer;z-index:10002;background:none;border:none}

  @media(max-width:768px){
    .announce-links{display:none}.nav-hamburger{display:flex!important}
    .nav-menu{display:none;position:fixed;inset:0;background:rgba(26,26,46,.97);flex-direction:column;align-items:center;justify-content:center;gap:28px;z-index:10000;list-style:none;margin:0;padding:0}
    .nav-menu.open{display:flex;animation:mobileMenuIn .35s cubic-bezier(.16,1,.3,1) both}
    @keyframes mobileMenuIn{from{opacity:0;transform:scale(.95)}to{opacity:1;transform:none}}
    .nav-menu a{font-size:22px!important;color:#fff!important;font-family:Georgia,serif}
    .nav-menu a:hover,.nav-menu a.active{color:#7B5EA7!important}
    .nav-close.show{display:block}.hide-mobile{display:none!important}
    .nav-register-btn{padding:6px 12px;font-size:10px}
  }
  @media(min-width:769px){.nav-hamburger{display:none!important}.nav-close{display:none!important}}
  </style>
</head>
<body>

<!-- SIMPLIFIED VIP LOADER -->
<div id="vip-loader">
  <div class="loader-circle"></div>
  <div class="loader-text">Arts Store</div>
  <div class="loader-sub">Loading...</div>
</div>

<!-- TICKER -->
<div class="announce-bar">
  <div class="announce-ticker">
    <div class="announce-track">
      <span class="announce-item ai-gold"><i class="fas fa-truck"></i> Free shipping on orders over Rs. 5,000</span>
      <span class="announce-item ai-green"><i class="fas fa-gift"></i> Gift wrapping available on all orders</span>
      <span class="announce-item ai-blue"><i class="fas fa-undo-alt"></i> Easy 7-day returns & replacements</span>
      <span class="announce-item ai-red"><i class="fas fa-tag"></i> Special offer — Up to 30% off on gift articles</span>
      <span class="announce-item ai-pink"><i class="fas fa-shield-alt"></i> 100% secure payments — Card, Cheque & COD</span>
      <span class="announce-item ai-gold"><i class="fas fa-headset"></i> Customer support: Mon–Sat 9AM to 8PM</span>
      <span class="announce-item ai-gold"><i class="fas fa-truck"></i> Free shipping on orders over Rs. 5,000</span>
    </div>
  </div>
  <div class="announce-links">
    <a href="<?php echo $root??''; ?>help.php"><i class="fas fa-question-circle" style="margin-right:5px;color:#60A5FA"></i>Help</a>
    <?php if(isset($_SESSION['customer_id'])): ?>
    <a href="<?php echo $root??''; ?>logout.php"><i class="fas fa-sign-out-alt" style="margin-right:5px;color:#F87171"></i>Logout</a>
    <?php endif; ?>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar">
  <a href="<?php echo $root??''; ?>index.php" class="nav-logo" title="Arts Store">
    <div class="logo-bag-wrap">
      <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M22 22V15C22 9.47715 26.4772 5 32 5C37.5228 5 42 9.47715 42 15V22" stroke="#C9A84C" stroke-width="5" stroke-linecap="round"/>
        <rect x="12" y="22" width="40" height="36" rx="4" fill="#7B5EA7"/>
        <path d="M32 34L34 38L39 39L34 40L32 44L30 40L25 39L30 38L32 34Z" fill="#FFD700"/>
      </svg>
    </div>
    <div class="logo-divider"></div>
    <div class="logo-text-wrap">
      <span class="logo-arts">Arts</span>
      <span class="logo-store">Store</span>
    </div>
  </a>

  <button class="nav-hamburger" id="navHamburger" aria-label="Open menu">
    <span></span><span></span><span></span>
  </button>

  <ul class="nav-menu" id="navMenu">
    <li><a href="<?php echo $root??''; ?>index.php" class="<?php echo $current=='index.php'?'active':''; ?>">Home</a></li>
    <li><a href="<?php echo $root??''; ?>products.php" class="<?php echo $current=='products.php'?'active':''; ?>">Shop</a></li>
    <li><a href="<?php echo $root??''; ?>categories.php" class="<?php echo $current=='categories.php'?'active':''; ?>">Categories</a></li>
    <li><a href="<?php echo $root??''; ?>about.php" class="<?php echo $current=='about.php'?'active':''; ?>">About</a></li>
    <li><a href="<?php echo $root??''; ?>contact.php" class="<?php echo $current=='contact.php'?'active':''; ?>">Contact</a></li>
  </ul>

  <button class="nav-close" id="navClose" aria-label="Close menu">
    <i class="fas fa-times"></i>
  </button>

  <div class="nav-icons">
    <a href="<?php echo $root??''; ?>products.php?search=1" class="nav-icon"><i class="fas fa-search"></i></a>
    <a href="<?php echo $root??''; ?>cart.php" class="nav-icon">
      <i class="fas fa-shopping-cart"></i>
      <span class="badge"><?php echo isset($_SESSION['cart'])?count($_SESSION['cart']):0; ?></span>
    </a>
    <a href="<?php echo $root??''; ?>wishlist.php" class="nav-icon">
      <i class="fas fa-heart"></i>
      <span class="badge"><?php echo isset($_SESSION['wishlist'])?count($_SESSION['wishlist']):0; ?></span>
    </a>

    <?php if(isset($_SESSION['customer_id'])): ?>
      <a href="<?php echo $root??''; ?>my-account.php" class="nav-icon"><i class="fas fa-user"></i></a>
    <?php else: ?>
      <a href="<?php echo $root??''; ?>register.php" class="nav-register-btn"><i class="fas fa-user-plus"></i><span class="hide-mobile">Register</span></a>
      <a href="<?php echo $root??''; ?>login.php" style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;background:#1a1a2e;color:#fff;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;border-radius:4px;text-decoration:none;"><i class="fas fa-sign-in-alt"></i><span class="hide-mobile">Login</span></a>
      <a href="<?php echo $root??''; ?>admin/login.php" style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;background:#7B5EA7;color:#fff;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;border-radius:4px;text-decoration:none;"><i class="fas fa-user-shield"></i><span class="hide-mobile">Admin</span></a>
      <a href="<?php echo $root??''; ?>employee/login.php" style="display:inline-flex;align-items:center;gap:5px;padding:7px 14px;background:#27ae60;color:#fff;font-size:11px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;border-radius:4px;text-decoration:none;"><i class="fas fa-user-tie"></i><span class="hide-mobile">Staff</span></a>
    <?php endif; ?>
  </div>
</nav>

<script src="<?php echo $root??''; ?>js/animations.js" defer></script>

<script>
/* LOADER - EXACTLY 1 SECOND - 100% GUARANTEED */
setTimeout(function(){
  var loader = document.getElementById('vip-loader');
  if(loader) loader.classList.add('hidden');
}, 1000);

/* MOBILE MENU */
(function(){
  var hb=document.getElementById('navHamburger'),menu=document.getElementById('navMenu'),cls=document.getElementById('navClose');
  function o(){if(menu)menu.classList.add('open');if(cls)cls.classList.add('show');if(hb)hb.classList.add('open');document.body.style.overflow='hidden';}
  function c(){if(menu)menu.classList.remove('open');if(cls)cls.classList.remove('show');if(hb)hb.classList.remove('open');document.body.style.overflow='';}
  if(hb)hb.addEventListener('click',o);
  if(cls)cls.addEventListener('click',c);
  if(menu)menu.querySelectorAll('a').forEach(function(a){a.addEventListener('click',c);});
})();
</script>