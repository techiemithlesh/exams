<?php
defined('BASEPATH') or exit('No direct script access allowed');
// Exams build: student dashboard (design: Eduproject "dashboard"). Data comes from Dashboard::home().

// Online exams: what the student can take now or later
$onlineLive = array_values(array_filter($online, function ($e) { return $e['state'] === 'live'; }));
$onlineNext = array_values(array_filter($online, function ($e) { return $e['state'] === 'upcoming'; }));
$liveNow    = array_values(array_filter($live, function ($e) { return $e['state'] === 'live'; }));
$liveNext   = array_values(array_filter($live, function ($e) { return $e['state'] === 'upcoming'; }));

$onlineOpen = count($onlineLive) + count($onlineNext);
$avg = $results_all ? round(array_sum(array_column($results_all, 'percent')) / count($results_all)) : null;

// Banner: first exam that can be joined right now
$banner = null;
if ($liveNow) {
    $banner = array('title' => $liveNow[0]['title'], 'note' => 'Your teacher has started the session. Join now.', 'url' => base_url('liveexam_student/join/' . $liveNow[0]['session_code']));
} elseif ($onlineLive) {
    $e = $onlineLive[0];
    $banner = array('title' => $e['title'], 'note' => 'Closes at ' . date('g:i A', strtotime($e['exam_end'])) . (date('Y-m-d', strtotime($e['exam_end'])) !== date('Y-m-d') ? ' on ' . date('j M', strtotime($e['exam_end'])) : '') . '. Join before the window ends.', 'url' => base_url('userrole/onlineexam_take/' . $e['id']));
}

// Upcoming examinations: live ones first, then by start time
$upcoming = array();
foreach ($onlineLive as $e) {
    // An exam open for days shows when it closes; one that starts today shows its start time.
    $st = strtotime($e['exam_start']);
    $when = date('Y-m-d', $st) === date('Y-m-d') ? exams_when($st) : 'Open till ' . exams_when(strtotime($e['exam_end']));
    $upcoming[] = array('t' => $e['title'], 'ts' => $st, 'when' => $when, 'live' => true, 'url' => base_url('userrole/onlineexam_take/' . $e['id']));
}
foreach ($liveNow as $e)    { $upcoming[] = array('t' => $e['title'], 'ts' => strtotime($e['exam_start']), 'live' => true, 'url' => base_url('liveexam_student/join/' . $e['session_code'])); }
foreach ($onlineNext as $e) { $upcoming[] = array('t' => $e['title'], 'ts' => strtotime($e['exam_start']), 'live' => false, 'url' => base_url('userrole/online_exam')); }
foreach ($liveNext as $e)   { $upcoming[] = array('t' => $e['title'], 'ts' => strtotime($e['exam_start']), 'live' => false, 'url' => base_url('Liveexam_student')); }
foreach ($offline as $e)    { $upcoming[] = array('t' => trim($e['exam_name'] . ($e['subject_name'] ? ': ' . $e['subject_name'] : '')), 'ts' => $e['ts'], 'live' => false, 'url' => base_url('userrole/exam_schedule')); }
usort($upcoming, function ($a, $b) {
    if ($a['live'] !== $b['live']) { return $a['live'] ? -1 : 1; }
    return $a['ts'] - $b['ts'];
});
$upcoming = array_slice($upcoming, 0, 4);

$pills = array_filter(array(
    $profile['register_no'] ? 'ID: ' . $profile['register_no'] : '',
    $profile['class_name'],
    $profile['section_name'] ? 'Section ' . $profile['section_name'] : '',
    exams_session_label($profile['school_year']),
));
?>
<section class="xp-hero" aria-label="Student">
  <div class="av"><?php echo $photo_url ? '<img src="' . $photo_url . '" alt="">' : html_escape($initial); ?></div>
  <div>
    <h1>Hello, <?php echo html_escape($profile['first_name']); ?></h1>
    <div class="xp-pills"><?php foreach ($pills as $p): ?><span><?php echo html_escape($p); ?></span><?php endforeach; ?></div>
  </div>
  <a class="xp-ghost" href="<?php echo base_url('userrole/my_progress'); ?>">View progress</a>
</section>

<?php if ($banner): ?>
<section class="xp-live" role="status">
  <span class="ld" aria-hidden="true"></span>
  <div><b><?php echo html_escape($banner['title']); ?> is live now</b><p><?php echo html_escape($banner['note']); ?></p></div>
  <a class="xp-btn-o" href="<?php echo $banner['url']; ?>">Join exam</a>
</section>
<?php endif; ?>

<section class="xp-cards" aria-label="Exams">
  <a class="xp-card" href="<?php echo base_url('userrole/online_exam'); ?>">
    <span class="xp-ic blue"><?php echo exams_icon('monitor'); ?></span>
    <?php if ($onlineOpen): ?><span class="xp-chip blue"><?php echo $onlineOpen . ($onlineOpen == 1 ? ' exam' : ' exams'); ?></span><?php endif; ?>
    <h2>Online Exam</h2>
    <p>Take computer-based tests. <?php echo count($onlineLive); ?> available, <?php echo count($onlineNext); ?> upcoming.</p>
  </a>
  <a class="xp-card" href="<?php echo base_url('Liveexam_student'); ?>">
    <span class="xp-ic orange"><?php echo exams_icon('radio'); ?></span>
    <?php if ($liveNow): ?><span class="xp-chip orange">Live now</span><?php elseif ($liveNext): ?><span class="xp-chip grey"><?php echo count($liveNext); ?> scheduled</span><?php endif; ?>
    <h2>Live Exam</h2>
    <p>Join scheduled live sessions with your class.</p>
  </a>
  <a class="xp-card" href="<?php echo base_url('userrole/exam_schedule'); ?>">
    <span class="xp-ic blue"><?php echo exams_icon('upload'); ?></span>
    <?php if ($offline): ?><span class="xp-chip grey"><?php echo count($offline); ?> scheduled</span><?php endif; ?>
    <h2>Offline Exam</h2>
    <p>See paper exam dates, instructions and downloads.</p>
  </a>
  <a class="xp-card" href="<?php echo base_url('userrole/my_progress'); ?>">
    <span class="xp-ic cyan"><?php echo exams_icon('chart'); ?></span>
    <?php if ($avg !== null): ?><span class="xp-chip cyan">Avg <?php echo $avg; ?>%</span><?php endif; ?>
    <h2>My Progress</h2>
    <p>Scores, subject trends and badges.</p>
  </a>
</section>

<section class="xp-panels">
  <div class="xp-panel">
    <h2>Upcoming examinations</h2>
    <?php if (!$upcoming): ?><p class="xp-empty">No exams scheduled right now.</p><?php else: ?>
    <ul class="xp-list xp-up">
      <?php foreach ($upcoming as $u): ?>
      <li><a href="<?php echo $u['url']; ?>"><div class="t"><?php echo html_escape($u['t']); ?></div><div class="s"><?php echo isset($u['when']) ? $u['when'] : exams_when($u['ts']); ?></div></a>
        <?php echo $u['live'] ? '<span class="xp-chip orange"><span class="cd"></span>Live now</span>' : '<span class="xp-chip blue">Upcoming</span>'; ?></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
  <div class="xp-panel">
    <h2>Recent results</h2>
    <?php if (!$results): ?><p class="xp-empty">Results will show here once they are published.</p><?php else: ?>
    <ul class="xp-list xp-res">
      <?php foreach ($results as $r): ?>
      <li><span class="t" title="<?php echo html_escape($r['title']); ?>"><?php echo html_escape($r['title']); ?></span><span class="xp-bar" role="img" aria-label="<?php echo $r['percent']; ?> percent"><i style="width:<?php echo min(100, $r['percent']); ?>%"></i></span><span class="sc"><?php echo (float) $r['obtained'] . '/' . (float) $r['total']; ?></span></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
  <div class="xp-panel">
    <h2>Notifications</h2>
    <?php if (!$notes['rows']): ?><p class="xp-empty">No notifications yet.</p><?php else: ?>
    <ul class="xp-list xp-not">
      <?php foreach (array_slice($notes['rows'], 0, 5) as $n): ?>
      <li title="<?php echo html_escape($n['description']); ?>"><?php echo $n['is_read'] ? '<span class="xp-chip grey">Info</span>' : '<span class="xp-chip orange">Alert</span>'; ?><span class="t"><?php echo html_escape($n['title']); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</section>
