<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Exams build: layout for the redesigned student screens (topbar + page). Expects $sub_page, $title, $profile, $notes.
$asset = base_url('assets/exams/');
$initial = strtoupper(mb_substr($profile['first_name'] ?: $profile['name'], 0, 1));
$brand = $profile['branch_name'] ?: get_global_setting('institute_name');
$photo = (!empty($profile['photo']) && $profile['photo'] !== 'default.png' && is_file(FCPATH . 'uploads/images/student/' . $profile['photo']))
    ? base_url('uploads/images/student/' . $profile['photo']) : '';
$nav = isset($nav) ? $nav : 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo html_escape($title); ?></title>
<link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.png'); ?>">
<script>try{if(localStorage.getItem('xp-theme')==='dark')document.documentElement.setAttribute('data-theme','dark')}catch(e){}</script>
<link rel="preload" href="<?php echo $asset; ?>fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo $asset; ?>fonts/inter-latin-600-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo $asset; ?>css/fonts.css">
<link rel="stylesheet" href="<?php echo $asset; ?>css/app.css?v=5">
</head>
<body>
<header class="xp-top">
  <a class="xp-brand" href="<?php echo base_url('dashboard'); ?>">
    <span class="xp-mark"><?php echo html_escape(strtoupper(mb_substr(trim($brand), 0, 1))); ?></span>
    <span class="xp-bt"><span class="xp-bn"><?php echo html_escape($brand); ?></span><span class="xp-bs">Student Examination Portal</span></span>
  </a>
  <nav class="xp-nav" aria-label="Main">
    <a class="xp-ib" href="<?php echo base_url('dashboard'); ?>" title="Home" aria-label="Home"<?php echo $nav === 'home' ? ' aria-current="page"' : ''; ?>><?php echo exams_icon('home'); ?></a>
    <div class="xp-pop">
      <button class="xp-ib" id="xp-bell" type="button" aria-label="Notifications" aria-haspopup="true" aria-expanded="false" aria-controls="xp-notes"><?php echo exams_icon('bell'); ?><?php if ($notes['unread']): ?><span class="dot"></span><?php endif; ?></button>
      <div class="xp-menu" id="xp-notes" role="menu">
        <h3>Notifications</h3>
        <?php if (empty($notes['rows'])): ?>
          <div class="empty">You're all caught up.</div>
        <?php else: foreach (array_slice($notes['rows'], 0, 5) as $n): ?>
          <a role="menuitem" href="<?php echo base_url('dashboard'); ?>" title="<?php echo html_escape($n['description']); ?>"><?php if (!$n['is_read']): ?><span class="ud"></span><?php endif; ?><span><?php echo html_escape($n['title']); ?></span></a>
        <?php endforeach; endif; ?>
      </div>
    </div>
    <a class="xp-ib" href="<?php echo base_url('userrole/exam_schedule'); ?>" title="Exam schedule" aria-label="Exam schedule"><?php echo exams_icon('calendar'); ?></a>
    <button class="xp-ib" id="xp-theme" type="button" title="Switch theme" aria-label="Switch to dark theme"><?php echo exams_icon('sun'); ?></button>
    <a class="xp-av" href="<?php echo base_url('profile'); ?>" title="My profile" aria-label="My profile"><?php echo $photo ? '<img src="' . $photo . '" alt="">' : html_escape($initial); ?></a>
    <a class="xp-ib" href="<?php echo base_url('authentication/logout'); ?>" title="Log out" aria-label="Log out"><?php echo exams_icon('power'); ?></a>
  </nav>
</header>

<main class="xp-main">
<?php $this->load->view($sub_page); ?>
</main>

<script>
(function(){
  var bell=document.getElementById('xp-bell'),menu=document.getElementById('xp-notes');
  function setOpen(o){menu.classList.toggle('open',o);bell.setAttribute('aria-expanded',o)}
  bell.addEventListener('click',function(e){e.stopPropagation();setOpen(!menu.classList.contains('open'))});
  document.addEventListener('click',function(e){if(!menu.contains(e.target))setOpen(false)});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'){setOpen(false);bell.focus()}});

  var tb=document.getElementById('xp-theme'),root=document.documentElement;
  function label(){var d=root.getAttribute('data-theme')==='dark';tb.setAttribute('aria-label',d?'Switch to light theme':'Switch to dark theme')}
  label();
  tb.addEventListener('click',function(){
    var d=root.getAttribute('data-theme')!=='dark';
    if(d)root.setAttribute('data-theme','dark');else root.removeAttribute('data-theme');
    try{localStorage.setItem('xp-theme',d?'dark':'light')}catch(e){}
    label();
  });
})();
</script>
</body>
</html>
