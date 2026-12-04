<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Exams build: layout for the redesigned student screens (shared topbar + page). Expects $sub_page and $title.
$asset = base_url('assets/exams/');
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
<link rel="stylesheet" href="<?php echo $asset; ?>css/topbar.css?v=1">
<link rel="stylesheet" href="<?php echo $asset; ?>css/app.css?v=7">
</head>
<body>
<?php $xp_theme_toggle = true; $this->load->view('exams/topbar', array('xp_theme_toggle' => true)); ?>

<?php
// Flash messages set by controllers (set_alert). Reading them here also clears them.
$xpAlerts = array();
foreach (array('error', 'success', 'info') as $xpType) {
    if ($xpMsg = set_alert($xpType)) {
        $xpAlerts[] = array($xpType, strip_tags($xpMsg));
    }
}
?>
<?php if ($xpAlerts): ?>
<div class="xp-toasts" role="status" aria-live="polite">
  <?php foreach ($xpAlerts as $a): ?><div class="xp-toast <?php echo $a[0]; ?>"><?php echo html_escape($a[1]); ?><button type="button" aria-label="Close" onclick="this.parentNode.remove()">&times;</button></div><?php endforeach; ?>
</div>
<script>setTimeout(function(){var t=document.querySelector('.xp-toasts');if(t)t.remove()},5000)</script>
<?php endif; ?>
<main class="xp-main">
<?php $this->load->view($sub_page); ?>
</main>


</body>
</html>
