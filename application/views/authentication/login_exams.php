<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Exams portal login (design: Eduproject "Cloud Edge Login"). Branding comes from config/exams.php.
$this->config->load('exams', true);
$school_name = $this->config->item('exams_school_name', 'exams');
$portal_name = $this->config->item('exams_portal_name', 'exams');
$support_url = $this->config->item('exams_support_url', 'exams');
$privacy_url = $this->config->item('exams_privacy_url', 'exams');
$terms_url   = $this->config->item('exams_terms_url', 'exams');
$link = function ($url) {
    return ($url === '#' || preg_match('#^(https?:|mailto:|tel:)#', $url)) ? $url : base_url($url);
};

$err_email = form_error('email', ' ', ' ');
$err_pass  = form_error('password', ' ', ' ');
$flash_error = set_alert('error');   // reads and clears the flash message
$flash_ok    = set_alert('success');
$asset = base_url('assets/exams/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo html_escape($portal_name); ?></title>
<link rel="shortcut icon" href="<?php echo base_url('assets/images/favicon.png'); ?>">
<link rel="preload" href="<?php echo $asset; ?>fonts/sora-latin-800-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo $asset; ?>fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo $asset; ?>css/fonts.css">
<link rel="stylesheet" href="<?php echo $asset; ?>css/login.css?v=4">
</head>
<body>
<div class="app">
<section class="left">
  <div class="wrap">
    <div class="brand">
      <div class="logo"><img src="<?php echo $asset; ?>img/school-logo.svg" alt="<?php echo html_escape($school_name); ?> logo"></div>
      <span class="brand-div" aria-hidden="true"></span>
      <div><div class="sn"><?php echo html_escape($school_name); ?></div><div class="ps"><?php echo html_escape($portal_name); ?></div></div>
    </div>

    <h2>Student Login</h2>

    <?php if ($flash_error): ?>
    <div class="alert" role="alert" tabindex="-1" id="alert">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>
      <div><strong><?php echo html_escape(strip_tags($flash_error)); ?></strong>Check your details and try again.</div>
    </div>
    <?php elseif ($flash_ok): ?>
    <div class="alert ok" role="status">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l3 3 5-6"/></svg>
      <div><strong><?php echo html_escape(strip_tags($flash_ok)); ?></strong></div>
    </div>
    <?php endif; ?>

    <?php echo form_open($this->uri->uri_string(), array('id' => 'form', 'novalidate' => 'novalidate')); ?>
      <div class="field<?php echo trim($err_email) ? ' invalid' : ''; ?>" id="f-user">
        <label class="sr" for="user">Student ID / Email</label>
        <div class="in">
          <svg class="l" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="12" cy="8" r="4.2"/><path d="M3.5 21c0-4.4 3.8-6.8 8.5-6.8s8.5 2.4 8.5 6.8z"/></svg>
          <input id="user" name="email" type="text" value="<?php echo html_escape(set_value('email')); ?>" autocomplete="username" placeholder="Student ID / Email" autocapitalize="none" spellcheck="false" aria-describedby="e-user" required>
        </div>
        <div class="msg" id="e-user"><?php echo trim($err_email) ? html_escape(trim(strip_tags($err_email))) : 'Enter your student ID or email.'; ?></div>
      </div>
      <div class="field<?php echo trim($err_pass) ? ' invalid' : ''; ?>" id="f-pass">
        <label class="sr" for="pass">Password</label>
        <div class="in">
          <svg class="l" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 10V8a5 5 0 0110 0v2h1a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2v-8a2 2 0 012-2zm2 0h6V8a3 3 0 00-6 0z"/></svg>
          <input id="pass" name="password" type="password" autocomplete="current-password" placeholder="Password" aria-describedby="e-pass caps" required>
          <button class="eye" id="eye" type="button" aria-label="Show password" aria-pressed="false"><svg id="eye-i" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg></button>
        </div>
        <div class="msg" id="e-pass">Enter your password.</div>
        <div class="caps" id="caps">Caps Lock is on.</div>
      </div>
      <div class="row">
        <label class="check"><input type="checkbox" id="remember" name="remember" value="1"> Remember me</label>
        <a href="<?php echo base_url('authentication/forgot'); ?>">Forgot Password?</a>
      </div>
      <button class="btn" id="btn" type="submit"><span class="spin" aria-hidden="true"></span><span id="btn-t">Start Examination Journey</span><svg id="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
    </form>

    <div class="new"><span>New Student? Contact your school administrator.</span></div>
    <?php if ($support_url !== ''): ?>
    <a class="help" href="<?php echo html_escape($link($support_url)); ?>"><svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="14" width="4" height="6" rx="1.5"/><rect x="17" y="14" width="4" height="6" rx="1.5"/><path d="M19 20c0 1.5-2 2-5 2"/></svg>Help &amp; Support</a>
    <?php endif; ?>
  </div>
  <nav class="legal" aria-label="Footer"><a href="<?php echo html_escape($link($privacy_url)); ?>">Privacy Policy</a><span class="sep" aria-hidden="true">|</span><a href="<?php echo html_escape($link($terms_url)); ?>">Terms of Use</a></nav>
</section>

<section class="right" aria-hidden="true">
  <canvas id="cv"></canvas>
  <div class="art">
    <div class="it orbit glowp"></div>
    <div class="it qm">?</div>
    <div class="it atom f"><svg viewBox="-30 -30 60 60"><g><ellipse rx="26" ry="10"/><ellipse rx="26" ry="10" transform="rotate(60)"/><ellipse rx="26" ry="10" transform="rotate(120)"/></g><circle r="3.5" fill="currentColor"/></svg></div>
    <div class="it flask f" style="animation-delay:-2s;--r:-4deg"><svg viewBox="0 0 48 56"><path d="M18 4h12M20 4v18L6 48c-2 4 0 6 4 6h28c4 0 6-2 4-6L28 22V4M12 40h24"/><circle cx="22" cy="46" r="2"/><circle cx="30" cy="44" r="1.5"/></svg></div>
    <div class="it bulb f" style="animation-delay:-1s"><svg viewBox="0 0 48 64"><path d="M24 4C12 4 5 13 5 22c0 7 4 11 7 16 2 3 2 6 2 8h20c0-2 0-5 2-8 3-5 7-9 7-16C43 13 36 4 24 4zM16 54h16M19 60h10M19 26l5 6 5-6"/></svg></div>
    <div class="it bulb2 f" style="animation-delay:-4s"><svg viewBox="0 0 48 64"><path d="M24 4C12 4 5 13 5 22c0 7 4 11 7 16 2 3 2 6 2 8h20c0-2 0-5 2-8 3-5 7-9 7-16C43 13 36 4 24 4zM16 54h16M19 26l5 6 5-6"/></svg></div>
    <div class="it rocket"><svg viewBox="0 0 80 170"><g stroke="none" fill="#fff" opacity=".85" style="filter:blur(2px)"><circle cx="40" cy="100" r="11"/><circle cx="32" cy="118" r="14" opacity=".7"/><circle cx="46" cy="136" r="16" opacity=".5"/><circle cx="36" cy="156" r="14" opacity=".3"/></g><path d="M32 76q8 34 16 0" stroke="#FB923C" fill="#FB923C" fill-opacity=".6" style="filter:drop-shadow(0 0 8px #F97316)"/><path d="M40 4c14 16 18 38 14 66H26C22 38 26 20 40 4zM26 54L10 80l16-4M54 54l16 26-16-4" fill="#0A2A7A"/><circle cx="40" cy="36" r="7"/></svg></div>
    <div class="it trophy f" style="animation-delay:-3s;--r:3deg"><svg viewBox="0 0 48 52"><path d="M12 4h24v16c0 8-5 12-12 12S12 28 12 20zM12 8H4c0 10 4 14 9 15M36 8h8c0 10-4 14-9 15M24 32v8M18 40h12v8H18M14 48h20"/></svg></div>
    <div class="it puzzle f" style="animation-delay:-5s;--r:-6deg"><svg viewBox="0 0 52 56"><path d="M8 14h14c0-6 8-6 8 0h14v14c-6 0-6 8 0 8v14H30c0-6-8-6-8 0H8V36c6 0 6-8 0-8z"/></svg></div>
    <div class="it book glowp"><svg viewBox="0 0 120 80"><path d="M60 20C45 10 20 10 6 16v48c14-6 39-6 54 4zM60 20c15-10 40-10 54-4v48c-14-6-39-6-54 4zM6 64c14 8 39 8 54 16 15-8 40-8 54-16M16 28c12-3 26-2 38 4M16 38c12-3 26-2 38 4M104 28c-12-3-26-2-38 4M104 38c-12-3-26-2-38 4"/></svg></div>
    <div class="it star" style="left:2%;top:80%"><svg viewBox="0 0 24 24"><path d="M12 2l3 7 7.5.6-5.7 4.9 1.8 7.4L12 17.8l-6.6 4.1 1.8-7.4L1.5 9.6 9 9z"/></svg></div>
    <div class="it star" style="left:70%;top:80%;animation-delay:-1.5s"><svg viewBox="0 0 24 24"><path d="M12 2l3 7 7.5.6-5.7 4.9 1.8 7.4L12 17.8l-6.6 4.1 1.8-7.4L1.5 9.6 9 9z"/></svg></div>
    <div class="it star" style="left:73%;top:22%;animation-delay:-2.2s;width:calc(var(--u)*3);height:calc(var(--u)*3)"><svg viewBox="0 0 24 24"><path d="M12 2l3 7 7.5.6-5.7 4.9 1.8 7.4L12 17.8l-6.6 4.1 1.8-7.4L1.5 9.6 9 9z"/></svg></div>
    <i class="dot" style="left:18%;top:18%"></i><i class="dot" style="left:60%;top:3%;animation-delay:-1s"></i><i class="dot" style="left:92%;top:26%;animation-delay:-2s"></i><i class="dot" style="left:48%;top:88%;animation-delay:-3s"></i><i class="dot" style="left:0;top:52%;animation-delay:-1.5s"></i>
  </div>
  <svg class="cloud-b" viewBox="0 0 900 120" preserveAspectRatio="none" aria-hidden="true">
    <defs><filter id="cg" x="-5%" y="-50%" width="110%" height="200%"><feGaussianBlur stdDeviation="3"/></filter></defs>
    <path d="M0 22A62 62 0 0 1 112 42A46 46 0 0 1 192 70A50 50 0 0 1 282 92A56 56 0 0 1 382 110A40 40 0 0 1 450 118A40 40 0 0 1 518 110A56 56 0 0 1 618 92A50 50 0 0 1 708 70A46 46 0 0 1 788 42A62 62 0 0 1 900 22" fill="none" stroke="#22D3EE" stroke-width="10" filter="url(#cg)" opacity=".9"/>
    <path d="M0 22A62 62 0 0 1 112 42A46 46 0 0 1 192 70A50 50 0 0 1 282 92A56 56 0 0 1 382 110A40 40 0 0 1 450 118A40 40 0 0 1 518 110A56 56 0 0 1 618 92A50 50 0 0 1 708 70A46 46 0 0 1 788 42A62 62 0 0 1 900 22V121H0Z" fill="#fff" stroke="#22D3EE" stroke-width="4"/>
  </svg>
</section>
</div>

<script>
(function(){
  var $=function(i){return document.getElementById(i)};
  var reduce=matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* particles */
  var cv=$('cv'),cx=cv.getContext('2d'),W,H,pts=[];
  function size(){var r=cv.parentNode.getBoundingClientRect(),d=Math.min(devicePixelRatio||1,2);W=r.width;H=r.height;cv.width=W*d;cv.height=H*d;cx.setTransform(d,0,0,d,0,0);
    pts=[];for(var i=0;i<Math.round(W*H/9000);i++)pts.push({x:Math.random()*W,y:Math.random()*H,r:Math.random()*1.5+.3,v:Math.random()*.18+.03,a:Math.random()*.7+.2})}
  function draw(){cx.clearRect(0,0,W,H);pts.forEach(function(p){if(!reduce){p.y-=p.v;if(p.y<-3){p.y=H+3;p.x=Math.random()*W}}cx.beginPath();cx.fillStyle='rgba(140,210,255,'+p.a+')';cx.arc(p.x,p.y,p.r,0,6.283);cx.fill()});if(!reduce)requestAnimationFrame(draw)}
  size();draw();addEventListener('resize',function(){size();if(reduce)draw()});

  /* login form */
  var form=$('form'),user=$('user'),pass=$('pass'),btn=$('btn');
  if($('alert'))$('alert').focus();
  $('eye').addEventListener('click',function(){
    var show=pass.type==='password';pass.type=show?'text':'password';
    this.setAttribute('aria-pressed',show);this.setAttribute('aria-label',show?'Hide password':'Show password');
    $('eye-i').innerHTML=show?'<path d="M17.9 17.9A10.1 10.1 0 0112 19c-6.5 0-10-7-10-7a18 18 0 014.1-5M9.9 5.2A9.5 9.5 0 0112 5c6.5 0 10 7 10 7a18 18 0 01-2.2 3.2M2 2l20 20"/>':'<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
  });
  pass.addEventListener('keyup',function(e){$('caps').classList.toggle('show',!!(e.getModifierState&&e.getModifierState('CapsLock')))});
  pass.addEventListener('blur',function(){$('caps').classList.remove('show')});
  function mark(id,inp,bad){$(id).classList.toggle('invalid',bad);inp.setAttribute('aria-invalid',bad?'true':'false')}
  user.addEventListener('input',function(){if(user.value.trim())mark('f-user',user,false)});
  pass.addEventListener('input',function(){if(pass.value)mark('f-pass',pass,false)});
  form.addEventListener('submit',function(e){
    var u=user.value.trim(),p=pass.value;
    if(!u){$('e-user').textContent='Enter your student ID or email.'}
    mark('f-user',user,!u);mark('f-pass',pass,!p);
    if(!u||!p){e.preventDefault();(!u?user:pass).focus();return}
    btn.disabled=true;btn.setAttribute('aria-busy','true');$('btn-t').textContent='Verifying…';$('arrow').style.display='none';
  });
})();
</script>
</body>
</html>
