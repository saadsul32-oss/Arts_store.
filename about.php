<?php
session_start();
$page_title = 'About';

$team = [
  [
    'name'    => 'Muhammad Saad Sultan',
    'role'    => 'Team Leader & Project Manager',
    'id'      => '1659728',
    'avatar'  => 'SS',
    'color'   => '#7B5EA7',
    'bg'      => 'linear-gradient(135deg,#1a0a2e,#3d1f6b)',
    'leader'  => true,
    'desc'    => 'Muhammad Saad Sultan is the Team Leader of the Arts Store project. He managed overall project planning, coordination among team members, and ensured timely delivery of all modules. His leadership and vision shaped the direction of the entire application.',
    'skills'  => ['Project Management','Team Leadership','System Design','Quality Assurance'],
    'contrib' => 'Led the entire project — planned modules, assigned tasks, reviewed code, and coordinated with all team members. Responsible for final integration and complete project documentation.',
  ],
  [
    'name'    => 'Muhammad Affan',
    'role'    => 'Frontend Developer',
    'id'      => '1659727',
    'avatar'  => 'MA',
    'color'   => '#0891B2',
    'bg'      => 'linear-gradient(135deg,#042f3e,#0e7490)',
    'leader'  => false,
    'desc'    => 'Muhammad Affan worked as the Frontend Developer on Arts Store. He designed and developed the user interface, ensuring a clean, professional and responsive design across all pages of the website.',
    'skills'  => ['HTML5','CSS3','JavaScript','Responsive Design'],
    'contrib' => 'Designed the homepage, product pages, categories, and all customer-facing UI. Created the hero slider, product cards, and the fully responsive layout.',
  ],
  [
    'name'    => 'Muhammad Ahmed Shaukat',
    'role'    => 'Backend Developer',
    'id'      => '1659414',
    'avatar'  => 'AS',
    'color'   => '#22C55E',
    'bg'      => 'linear-gradient(135deg,#052e12,#166534)',
    'leader'  => false,
    'desc'    => 'Muhammad Ahmed Shaukat handled the backend development. He built the PHP logic for orders, checkout system, and the admin dashboard to manage the entire store operations efficiently.',
    'skills'  => ['PHP','MySQL','Admin Panel','REST Logic'],
    'contrib' => 'Built the checkout system, order management, 16-digit order number generation, and the complete admin dashboard with reports and analytics.',
  ],
  [
    'name'    => 'Muhammad Ghaus Shaukat',
    'role'    => 'Database Designer',
    'id'      => '1659380',
    'avatar'  => 'GS',
    'color'   => '#F97316',
    'bg'      => 'linear-gradient(135deg,#3a1200,#9a3412)',
    'leader'  => false,
    'desc'    => 'Muhammad Ghaus Shaukat designed and managed the database structure for Arts Store. He created all 8 tables and ensured proper relationships and data integrity throughout the system.',
    'skills'  => ['MySQL','Database Design','ER Diagrams','Query Optimization'],
    'contrib' => 'Designed the arts_store database — 8 tables including products, orders, customers, employees. Wrote complex JOIN queries for reports and order tracking.',
  ],
  [
    'name'    => 'Muhammad Ghufran',
    'role'    => 'Testing & Documentation',
    'id'      => '1658456',
    'avatar'  => 'MG',
    'color'   => '#8B5CF6',
    'bg'      => 'linear-gradient(135deg,#1e0a4e,#4c1d95)',
    'leader'  => false,
    'desc'    => 'Muhammad Ghufran was responsible for testing all modules of Arts Store and preparing the project documentation including the eProject report, user guide, and developer guide.',
    'skills'  => ['Software Testing','Documentation','User Guide','Bug Reporting'],
    'contrib' => 'Tested all 25+ pages, reported and tracked bugs, and prepared the complete eProject documentation including DFDs, flowcharts, and user manual.',
  ],
  [
    'name'    => 'Muhammad Dawood',
    'role'    => 'Security & Authentication',
    'id'      => '1659426',
    'avatar'  => 'MD',
    'color'   => '#EC4899',
    'bg'      => 'linear-gradient(135deg,#3a0a20,#9d174d)',
    'leader'  => false,
    'desc'    => 'Muhammad Dawood implemented the security layer of Arts Store — including login systems for all three portals, password hashing, session management, and SQL injection prevention.',
    'skills'  => ['PHP Security','Password Hashing','Session Management','SQL Injection Prevention'],
    'contrib' => 'Built all 3 login portals (Admin, Employee, Customer), implemented bcrypt hashing, prepared statements, and session guards across all protected pages.',
  ],
];
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero"><h1>About</h1></div>

<!-- OUR STORY -->
<section class="about-section">
  <div class="about-grid">
    <div class="reveal-left">
      <img class="about-img" src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=700" alt="Arts Store"/>
    </div>
    <div class="about-text reveal-right">
      <h2>Our Story</h2>
      <p>Arts Store was founded with one simple mission — to make beautiful, meaningful gifts and accessories accessible to everyone. From our humble beginning as a small stationery shop, we have grown into a beloved destination for gift articles, greeting cards, dolls, handbags, wallets, and beauty products.</p>
      <p>In this fast-paced world where time is precious, we believe shopping for the perfect gift or accessory should be effortless. That is why we built Arts Store — so you can browse our carefully curated collection and place your order from the comfort of your home.</p>
      <p>Every product in our store is chosen with care. We work with talented artisans and quality-conscious brands to bring you items that are not just beautiful, but meaningful.</p>
      <a href="products.php" class="btn-shop" style="margin-top:10px;">Browse Our Collection</a>
    </div>
  </div>

  <!-- STATS -->
  <div class="about-stats-grid">
    <?php foreach([['5','+','Years in Business'],['200','+','Products Available'],['10000','','Happy Customers'],['7','','Days Return Policy']] as $s): ?>
    <div class="about-stat-card reveal-up">
      <div class="about-stat-num" data-target="<?php echo $s[0]; ?>" data-suffix="<?php echo $s[1]; ?>">0<?php echo $s[1]; ?></div>
      <p class="about-stat-lbl"><?php echo $s[2]; ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- MEET THE TEAM -->
<section class="team-section">
  <div class="section-header">
    <h2>Meet Our Team</h2>
    <div class="section-line"></div>
    <p style="margin-top:14px;">The talented people behind Arts Store</p>
  </div>

  <!-- LEADER -->
  <?php $l = $team[0]; ?>
  <div class="team-leader reveal-up" onclick="openProfile(0)">
    <div class="tl-avatar-wrap">
      <div class="tl-avatar" style="background:<?php echo $l['bg']; ?>">
        <?php echo $l['avatar']; ?>
        <div class="tl-crown"><i class="fas fa-crown"></i></div>
      </div>
    </div>
    <div class="tl-info">
      <span class="tl-badge"><i class="fas fa-crown"></i> Team Leader</span>
      <h3 class="tl-name"><?php echo $l['name']; ?></h3>
      <p class="tl-role"><?php echo $l['role']; ?></p>
      <p class="tl-desc"><?php echo substr($l['desc'],0,165); ?>...</p>
      <div class="tl-skills">
        <?php foreach($l['skills'] as $sk): ?>
        <span class="skill-tag" style="border-color:<?php echo $l['color']; ?>;color:<?php echo $l['color']; ?>"><?php echo $sk; ?></span>
        <?php endforeach; ?>
      </div>
      <button class="tl-btn" style="background:<?php echo $l['color']; ?>"><i class="fas fa-user"></i> View Full Profile</button>
    </div>
  </div>

  <!-- MEMBERS GRID -->
  <div class="team-grid">
    <?php foreach(array_slice($team,1) as $i => $m): ?>
    <div class="team-card reveal-up" style="transition-delay:<?php echo $i*0.08; ?>s" onclick="openProfile(<?php echo $i+1; ?>)">
      <div class="tc-top" style="background:<?php echo $m['bg']; ?>">
        <div class="tc-avatar"><?php echo $m['avatar']; ?></div>
        <div class="tc-id">ID: <?php echo $m['id']; ?></div>
      </div>
      <div class="tc-body">
        <h4 class="tc-name"><?php echo $m['name']; ?></h4>
        <p class="tc-role" style="color:<?php echo $m['color']; ?>"><?php echo $m['role']; ?></p>
        <p class="tc-desc"><?php echo substr($m['desc'],0,88); ?>...</p>
        <div class="tc-skills">
          <?php foreach(array_slice($m['skills'],0,2) as $sk): ?>
          <span class="skill-tag-sm" style="background:<?php echo $m['color']; ?>18;color:<?php echo $m['color']; ?>"><?php echo $sk; ?></span>
          <?php endforeach; ?>
        </div>
        <button class="tc-btn">View Profile <i class="fas fa-arrow-right"></i></button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- WHY US -->
<section style="background:#EDE9E3;padding:70px 40px;">
  <div class="section-header">
    <h2>Why Choose Us</h2>
    <div class="section-line"></div>
  </div>
  <div class="why-grid">
    <?php foreach([
      ['fas fa-gift','Unique Products','Carefully curated collection of gifts, cards, and accessories for every occasion.'],
      ['fas fa-truck','Home Delivery','We deliver right to your doorstep across Pakistan. Cash on delivery available.'],
      ['fas fa-undo-alt','7-Day Returns','Not satisfied? Return or exchange any product within 7 days of delivery.'],
      ['fas fa-shield-alt','Secure Payments','Pay by credit card, cheque, or cash on delivery. All transactions are safe.'],
      ['fas fa-star','Quality Guarantee','Every product is quality checked before dispatch. Warranty cards included.'],
      ['fas fa-headset','24/7 Support','Our support team is always ready to help you with orders and queries.'],
    ] as $i => $f): ?>
    <div class="why-card reveal-up" style="transition-delay:<?php echo $i*0.08; ?>s">
      <div class="why-icon"><i class="<?php echo $f[0]; ?>"></i></div>
      <h3><?php echo $f[1]; ?></h3>
      <p><?php echo $f[2]; ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- PROFILE MODAL -->
<div class="profile-overlay" id="profileOverlay" onclick="closeProfile(event)">
  <div class="profile-modal" id="profileModal">
    <button class="profile-close" onclick="closeProfile()"><i class="fas fa-times"></i></button>
    <div class="pm-header" id="pmHeader">
      <div class="pm-avatar" id="pmAvatar"></div>
      <div class="pm-header-info">
        <div class="pm-badge" id="pmBadge"></div>
        <h2 class="pm-name" id="pmName"></h2>
        <p  class="pm-role" id="pmRole"></p>
        <p  class="pm-id"   id="pmId"></p>
      </div>
    </div>
    <div class="pm-body">
      <div class="pm-section">
        <h4><i class="fas fa-user"></i> About</h4>
        <p id="pmDesc"></p>
      </div>
      <div class="pm-section">
        <h4><i class="fas fa-code"></i> Skills</h4>
        <div class="pm-skills" id="pmSkills"></div>
      </div>
      <div class="pm-section">
        <h4><i class="fas fa-tasks"></i> Contribution</h4>
        <p id="pmContrib"></p>
      </div>
    </div>
    <div class="pm-footer">
      <span><i class="fas fa-university"></i> Aptech — Semester 2 eProject</span>
      <span><i class="fas fa-calendar"></i> 2025–2026</span>
    </div>
  </div>
</div>

<style>
.about-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:30px;margin-top:80px;text-align:center}
.about-stat-card{border:1px solid #e0e0e0;padding:40px 20px;transition:transform .3s ease,box-shadow .3s ease,border-color .3s ease}
.about-stat-card:hover{transform:translateY(-5px);box-shadow:0 12px 30px rgba(123,94,167,.12);border-color:#7B5EA7}
.about-stat-num{font-family:'Playfair Display',serif;font-size:52px;font-weight:700;color:#7B5EA7;line-height:1}
.about-stat-card:hover .about-stat-num{color:#5a4080}
.about-stat-lbl{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:#888;margin-top:12px}
.reveal-left{opacity:0;transform:translateX(-40px);transition:opacity .7s ease,transform .7s ease}
.reveal-right{opacity:0;transform:translateX(40px);transition:opacity .7s ease,transform .7s ease}
.reveal-up{opacity:0;transform:translateY(30px);transition:opacity .6s ease,transform .6s ease}
.revealed{opacity:1!important;transform:none!important}

/* TEAM */
.team-section{padding:80px 40px;background:#fff}
.team-leader{display:flex;align-items:center;gap:40px;border:2px solid #7B5EA7;border-radius:16px;padding:40px;margin-bottom:50px;cursor:pointer;background:#fff;transition:transform .3s ease,box-shadow .3s ease;position:relative;overflow:hidden}
.team-leader::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(123,94,167,.04),transparent);pointer-events:none}
.team-leader:hover{transform:translateY(-4px);box-shadow:0 16px 48px rgba(123,94,167,.18)}
.tl-avatar{width:130px;height:130px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:40px;font-weight:700;color:#fff;position:relative;box-shadow:0 8px 32px rgba(123,94,167,.4)}
.tl-crown{position:absolute;top:-10px;right:-4px;background:#F5C842;color:#1a1a2e;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;box-shadow:0 3px 12px rgba(245,200,66,.5)}
.tl-badge{display:inline-flex;align-items:center;gap:6px;background:linear-gradient(135deg,#F5C842,#F0A500);color:#1a1a2e;font-size:10px;font-weight:700;letter-spacing:.16em;text-transform:uppercase;padding:5px 14px;border-radius:20px;margin-bottom:10px}
.tl-name{font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.tl-role{font-size:13px;color:#7B5EA7;font-weight:600;letter-spacing:.06em;margin-bottom:12px}
.tl-desc{font-size:13px;color:#666;line-height:1.7;margin-bottom:16px}
.tl-skills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:20px}
.skill-tag{font-size:10px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;padding:4px 12px;border:1.5px solid;border-radius:20px}
.tl-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 24px;color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:600;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:filter .25s ease,transform .25s ease}
.tl-btn:hover{filter:brightness(1.15);transform:translateY(-2px)}
.team-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:20px}
.team-card{border:1px solid #EBEBF0;border-radius:12px;overflow:hidden;cursor:pointer;background:#fff;transition:transform .3s ease,box-shadow .3s ease}
.team-card:hover{transform:translateY(-6px);box-shadow:0 16px 40px rgba(0,0,0,.12)}
.tc-top{padding:28px 20px 22px;text-align:center}
.tc-avatar{width:64px;height:64px;border-radius:50%;background:rgba(255,255,255,.2);border:2px solid rgba(255,255,255,.5);display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:#fff;margin:0 auto 8px}
.tc-id{font-size:9px;color:rgba(255,255,255,.6);letter-spacing:.1em}
.tc-body{padding:18px 16px 20px}
.tc-name{font-family:'Playfair Display',serif;font-size:14px;font-weight:700;color:#1a1a2e;margin-bottom:4px}
.tc-role{font-size:10px;font-weight:600;letter-spacing:.06em;margin-bottom:8px}
.tc-desc{font-size:11px;color:#888;line-height:1.6;margin-bottom:10px}
.tc-skills{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:12px}
.skill-tag-sm{font-size:9px;font-weight:600;padding:3px 8px;border-radius:20px}
.tc-btn{width:100%;padding:8px;background:#FAFAFC;border:1px solid #EBEBF0;border-radius:6px;font-size:10px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#7B5EA7;cursor:pointer;transition:background .2s ease;display:flex;align-items:center;justify-content:center;gap:6px}
.tc-btn:hover{background:#F0EAFF}
.tc-btn i{transition:transform .25s ease}
.team-card:hover .tc-btn i{transform:translateX(4px)}

/* MODAL */
.profile-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:99999;align-items:center;justify-content:center;padding:20px}
.profile-overlay.open{display:flex;animation:poFI .3s ease both}
@keyframes poFI{from{opacity:0}to{opacity:1}}
.profile-modal{background:#fff;border-radius:16px;width:100%;max-width:580px;max-height:90vh;overflow-y:auto;box-shadow:0 24px 80px rgba(0,0,0,.3);animation:pmSI .35s cubic-bezier(.34,1.56,.64,1) both;position:relative}
@keyframes pmSI{from{opacity:0;transform:scale(.88) translateY(20px)}to{opacity:1;transform:none}}
.profile-close{position:absolute;top:16px;right:16px;width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.2);border:none;color:#fff;font-size:14px;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s ease;z-index:2}
.profile-close:hover{background:rgba(255,255,255,.35)}
.pm-header{padding:36px 32px 28px;display:flex;align-items:center;gap:24px;position:relative}
.pm-avatar{width:80px;height:80px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-family:'Playfair Display',serif;font-size:28px;font-weight:700;color:#fff;border:3px solid rgba(255,255,255,.4);box-shadow:0 8px 24px rgba(0,0,0,.3)}
.pm-badge{display:inline-flex;align-items:center;gap:5px;font-size:9px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;padding:4px 12px;border-radius:20px;margin-bottom:8px;background:rgba(255,255,255,.2);color:#fff}
.pm-name{font-family:'Playfair Display',serif;font-size:22px;font-weight:700;color:#fff;margin-bottom:3px}
.pm-role{font-size:12px;color:rgba(255,255,255,.8);margin-bottom:4px}
.pm-id{font-size:10px;color:rgba(255,255,255,.5);letter-spacing:.1em}
.pm-body{padding:24px 32px}
.pm-section{margin-bottom:22px}
.pm-section h4{font-size:11px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:#7B5EA7;margin-bottom:10px;display:flex;align-items:center;gap:8px}
.pm-section p{font-size:13px;color:#555;line-height:1.8}
.pm-skills{display:flex;flex-wrap:wrap;gap:8px}
.pm-skill{font-size:11px;font-weight:600;padding:5px 14px;border-radius:20px;background:#F5F0FF;color:#7B5EA7;border:1px solid #C4B0E0}
.pm-footer{padding:16px 32px;background:#FAFAFC;border-top:1px solid #EBEBF0;border-radius:0 0 16px 16px;display:flex;align-items:center;justify-content:space-between;font-size:11px;color:#aaa;gap:10px;flex-wrap:wrap}
.pm-footer i{margin-right:5px;color:#7B5EA7}

/* WHY */
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;margin-top:50px}
.why-card{background:#fff;padding:40px 30px;text-align:center;border:1px solid #e0e0e0;transition:transform .3s ease,box-shadow .3s ease}
.why-card:hover{transform:translateY(-5px);box-shadow:0 10px 28px rgba(0,0,0,.08)}
.why-icon{font-size:32px;color:#7B5EA7;margin-bottom:18px;transition:transform .3s cubic-bezier(.34,1.56,.64,1)}
.why-card:hover .why-icon{transform:scale(1.18)}
.why-card h3{font-family:'Playfair Display',serif;font-size:20px;margin-bottom:12px}
.why-card p{font-size:13px;color:#888;line-height:1.8}

/* DARK MODE */
[data-theme="dark"] .team-section{background:var(--bg)!important}
[data-theme="dark"] .team-leader{background:var(--surface)!important;border-color:var(--purple)!important}
[data-theme="dark"] .tl-name,.team-card .tc-name{color:var(--text)!important}
[data-theme="dark"] .tl-desc{color:var(--text2)!important}
[data-theme="dark"] .team-card{background:var(--surface)!important;border-color:var(--border)!important}
[data-theme="dark"] .tc-name{color:var(--text)!important}
[data-theme="dark"] .tc-desc{color:var(--text2)!important}
[data-theme="dark"] .tc-btn{background:var(--bg3)!important;border-color:var(--border)!important}
[data-theme="dark"] .profile-modal{background:var(--surface)!important}
[data-theme="dark"] .pm-section p{color:var(--text2)!important}
[data-theme="dark"] .pm-footer{background:var(--bg2)!important;border-color:var(--border)!important;color:var(--text3)!important}
[data-theme="dark"] .why-card{background:var(--surface)!important;border-color:var(--border)!important}
[data-theme="dark"] .why-card h3{color:var(--text)!important}
[data-theme="dark"] .why-card p{color:var(--text2)!important}

/* RESPONSIVE */
@media(max-width:1100px){.team-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:768px){
  .team-section{padding:50px 16px}
  .team-leader{flex-direction:column;text-align:center;gap:22px;padding:26px 18px}
  .tl-skills{justify-content:center}
  .team-grid{grid-template-columns:repeat(2,1fr);gap:12px}
  .about-stats-grid{grid-template-columns:1fr 1fr;gap:16px;margin-top:50px}
  .about-stat-num{font-size:38px}
  .why-grid{grid-template-columns:1fr}
  .pm-header{flex-direction:column;text-align:center;padding:26px 18px 20px}
  .pm-body{padding:18px}
  .pm-footer{padding:14px 18px}
}
@media(max-width:480px){
  .team-grid{grid-template-columns:1fr}
  .about-stats-grid{grid-template-columns:1fr 1fr}
  .profile-modal{max-height:95vh}
  .tl-name{font-size:22px}
}
</style>

<script>
var teamData = <?php echo json_encode(array_map(function($m){
  return ['name'=>$m['name'],'role'=>$m['role'],'id'=>$m['id'],'avatar'=>$m['avatar'],
          'color'=>$m['color'],'bg'=>$m['bg'],'leader'=>$m['leader'],
          'desc'=>$m['desc'],'skills'=>$m['skills'],'contrib'=>$m['contrib']];
}, $team)); ?>;

function openProfile(index) {
  var m = teamData[index];
  document.getElementById('pmHeader').style.background = m.bg;
  document.getElementById('pmAvatar').textContent = m.avatar;
  document.getElementById('pmBadge').innerHTML = m.leader
    ? '<i class="fas fa-crown"></i> Team Leader'
    : '<i class="fas fa-user"></i> Team Member';
  document.getElementById('pmName').textContent    = m.name;
  document.getElementById('pmRole').textContent    = m.role;
  document.getElementById('pmId').textContent      = 'Student ID: ' + m.id;
  document.getElementById('pmDesc').textContent    = m.desc;
  document.getElementById('pmContrib').textContent = m.contrib;
  var html = '';
  m.skills.forEach(function(s){ html += '<span class="pm-skill">'+s+'</span>'; });
  document.getElementById('pmSkills').innerHTML = html;
  document.getElementById('profileOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeProfile(e) {
  if (e && e.target !== document.getElementById('profileOverlay')) return;
  document.getElementById('profileOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e){ if(e.key==='Escape') closeProfile(); });

/* COUNT UP */
function countUp(el) {
  var target = parseInt(el.getAttribute('data-target'),10);
  var suffix = el.getAttribute('data-suffix')||'';
  var start = null;
  function ease(t){ return 1-Math.pow(1-t,3); }
  function tick(ts) {
    if(!start) start=ts;
    var p = Math.min((ts-start)/2000,1);
    var v = Math.floor(ease(p)*target);
    var d = v>=1000?(v/1000).toFixed(v%1000===0?0:1)+'k':v.toString();
    el.textContent = d+suffix;
    if(p<1) requestAnimationFrame(tick);
    else {
      var f = target>=1000?(target/1000).toFixed(target%1000===0?0:1)+'k':target.toString();
      el.textContent = f+suffix;
    }
  }
  requestAnimationFrame(tick);
}

var observed = new Set();
var io = new IntersectionObserver(function(entries){
  entries.forEach(function(e){
    if(!e.isIntersecting) return;
    var el = e.target;
    if(el.classList.contains('reveal-left')||el.classList.contains('reveal-right')||el.classList.contains('reveal-up'))
      el.classList.add('revealed');
    if(el.classList.contains('about-stat-num')&&!observed.has(el)){
      observed.add(el); countUp(el);
    }
    io.unobserve(el);
  });
},{threshold:.15});
document.querySelectorAll('.reveal-left,.reveal-right,.reveal-up,.about-stat-num').forEach(function(el){io.observe(el);});
</script>

<?php include 'includes/footer.php'; ?>