<?php
defined('BASEPATH') or exit('No direct script access allowed');
/*
| Exams build: student/parent topbar. Shared by the redesigned pages (exams/layout) and by the old
| pages when the new student design is on (layout/index). Styles: assets/exams/css/topbar.css.
| Set $xp_theme_toggle = true to show the light/dark switch (only redesigned pages support dark mode).
*/
$this->load->helper('exams_portal');
$xpUserID = get_loggedin_user_id();
$xpRole = (int) $this->session->userdata('loggedin_role_id');
$xpBrand = get_type_name_by_id('branch', get_loggedin_branch_id());
if (!$xpBrand) {
    $xpBrand = get_global_setting('institute_name');
}
$xpName = trim((string) $this->session->userdata('name'));
$xpInitial = strtoupper(mb_substr($xpName !== '' ? $xpName : 'S', 0, 1));
$xpPhotoFile = (string) $this->session->userdata('logger_photo');
$xpFolder = $xpRole === 6 ? 'parent' : 'student';
$xpPhoto = ($xpPhotoFile !== '' && $xpPhotoFile !== 'default.png' && is_file(FCPATH . 'uploads/images/' . $xpFolder . '/' . $xpPhotoFile))
    ? base_url('uploads/images/' . $xpFolder . '/' . $xpPhotoFile) : '';

if (!isset($notes)) {
    $xpWhere = array('to_user_id' => $xpUserID, 'to_user_type' => $xpRole);
    $notes = array(
        'rows' => $this->db->where($xpWhere)->order_by('id', 'DESC')->limit(5)->get('notifications')->result_array(),
        'unread' => $this->db->where($xpWhere)->where('is_read', 0)->count_all_results('notifications'),
    );
}
$xpNav = isset($nav) ? $nav : '';
$xpThemeToggle = !empty($xp_theme_toggle);
?>
<header class="xp-top">
  <a class="xp-brand" href="<?php echo base_url('dashboard'); ?>">
    <span class="xp-mark"><?php echo html_escape(strtoupper(mb_substr(trim($xpBrand), 0, 1))); ?></span>
    <span class="xp-bt"><span class="xp-bn"><?php echo html_escape($xpBrand); ?></span><span class="xp-bs">Student Examination Portal</span></span>
  </a>
  <nav class="xp-nav" aria-label="Main">
    <a class="xp-ib" href="<?php echo base_url('dashboard'); ?>" title="Home" aria-label="Home"<?php echo $xpNav === 'home' ? ' aria-current="page"' : ''; ?>><?php echo exams_icon('home'); ?></a>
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
    <a class="xp-ib" href="<?php echo base_url('userrole/exam_schedule'); ?>" title="Exam schedule" aria-label="Exam schedule"<?php echo $xpNav === 'schedule' ? ' aria-current="page"' : ''; ?>><?php echo exams_icon('calendar'); ?></a>
    <?php if ($xpThemeToggle): ?>
    <button class="xp-ib" id="xp-theme" type="button" title="Switch theme" aria-label="Switch to dark theme"><?php echo exams_icon('sun'); ?></button>
    <?php endif; ?>
    <a class="xp-av" href="<?php echo base_url('profile'); ?>" title="My profile" aria-label="My profile"><?php echo $xpPhoto ? '<img src="' . $xpPhoto . '" alt="">' : html_escape($xpInitial); ?></a>
    <a class="xp-ib" href="<?php echo base_url('authentication/logout'); ?>" title="Log out" aria-label="Log out"><?php echo exams_icon('power'); ?></a>
  </nav>
</header>
<script>
(function(){
  var bell=document.getElementById('xp-bell'),menu=document.getElementById('xp-notes');
  function setOpen(o){menu.classList.toggle('open',o);bell.setAttribute('aria-expanded',o)}
  bell.addEventListener('click',function(e){e.stopPropagation();setOpen(!menu.classList.contains('open'))});
  document.addEventListener('click',function(e){if(!menu.contains(e.target))setOpen(false)});
  document.addEventListener('keydown',function(e){if((e.key==='Escape'||e.key==='Esc')&&menu.classList.contains('open')){setOpen(false);bell.focus()}});

  var tb=document.getElementById('xp-theme'),root=document.documentElement;
  if(!tb)return;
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
