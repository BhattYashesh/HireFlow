<?php
require_once 'config.php'; require_login(); require_once 'partials.php';
$pdo = db(); $eid = current_employer_id();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'decision') {
    $employeeId = (int)($_POST['employee_id'] ?? 0); $decision = $_POST['decision'] ?? '';
    if ($employeeId > 0 && in_array($decision, ['right','left'], true)) {
        $stmt = $pdo->prepare('INSERT INTO employee_decisions (employer_id,employee_id,decision) VALUES (?,?,?) ON DUPLICATE KEY UPDATE decision=VALUES(decision),decided_at=CURRENT_TIMESTAMP');
        $stmt->execute([$eid,$employeeId,$decision]);
        if ($decision === 'right') {
            $n = $pdo->prepare('INSERT INTO notifications (employer_id,title,message,notification_type) VALUES (?,?,?,?)');
            $n->execute([$eid,'Candidate shortlisted','You liked a candidate. You can review their profile in your selections.','candidate']);
            $en = $pdo->prepare('INSERT INTO employee_notifications (employee_id,title,message,notification_type) VALUES (?,?,?,?)');
            $en->execute([$employeeId,'Company shortlisted you','A company has shortlisted your profile. Check your profile and keep your details updated.','shortlisted']);
        }
        header('Content-Type: application/json'); echo json_encode(['ok'=>true]); exit;
    }
    header('Content-Type: application/json'); echo json_encode(['ok'=>false]); exit;
}
$stmt = $pdo->prepare("SELECT ep.* FROM employee_profiles ep LEFT JOIN employee_decisions ed ON ed.employee_id=ep.id AND ed.employer_id=? WHERE ep.profile_status='active' AND ed.id IS NULL ORDER BY ep.created_at DESC, ep.id DESC");
$stmt->execute([$eid]); $employees = $stmt->fetchAll();
$stat = $pdo->prepare("SELECT COUNT(*) FROM employee_decisions WHERE employer_id=? AND decision='right'"); $stat->execute([$eid]); $liked = (int)$stat->fetchColumn();
$jobStat = $pdo->prepare("SELECT COUNT(*) FROM jobs WHERE employer_id=? AND status='published'"); $jobStat->execute([$eid]); $jobsCount=(int)$jobStat->fetchColumn();
page_header('Discover talent','home');
?>
<section class="welcome-row"><div><div class="eyebrow">TALENT DISCOVERY</div><h1>Meet your next <span>great hire.</span></h1><p class="muted">Discover professionals who could be a perfect fit for your team.</p></div><a href="post-job.php" class="btn primary">＋ Post a job</a></section>
<section class="stats-row"><div class="stat-card"><div class="stat-icon purple">◎</div><div><small>Profiles to explore</small><strong><?= count($employees) ?></strong><span>Ready to discover</span></div></div><div class="stat-card"><div class="stat-icon green">♥</div><div><small>Shortlisted</small><strong><?= $liked ?></strong><span>Your right swipes</span></div></div><div class="stat-card"><div class="stat-icon orange">▣</div><div><small>Live jobs</small><strong><?= $jobsCount ?></strong><span>Published openings</span></div></div></section>
<div class="section-heading"><div><h2>Recommended talent</h2><p class="muted">Swipe right to shortlist, left to pass.</p></div><a href="search.php" class="text-link">Search all talent ↗</a></div>
<div class="discovery-layout"><section class="swipe-column">
<?php if ($employees): ?>
<div class="employee-card-wrap" id="cardWrap">
<?php foreach ($employees as $i=>$emp): ?>
<article class="employee-card <?= $i===0?'current-card':'queued-card' ?>" data-id="<?= (int)$emp['id'] ?>" data-name="<?= e($emp['full_name']) ?>" style="<?= $i===0?'':'display:none' ?>">
<div class="employee-photo" style="background-image:linear-gradient(180deg,rgba(12,18,36,.02),rgba(12,18,36,.04)),url('<?= e($emp['profile_image'] ?: 'assets/avatar-placeholder.svg') ?>')"><span class="photo-tag">OPEN TO OPPORTUNITIES</span><button class="photo-detail" type="button" data-profile="<?= (int)$emp['id'] ?>" title="View profile">↗</button><div class="photo-gradient"></div><div class="photo-name"><span class="online-dot"></span> <?= e($emp['job_title'] ?: 'Professional') ?></div></div>
<div class="employee-info"><div class="employee-title-row"><div><h3><?= e($emp['full_name']) ?></h3><p class="muted"><?= e($emp['location'] ?: 'Location not added') ?></p></div><div class="salary-pill">₹<?= $emp['expected_salary_lpa'] !== null ? e(number_format((float)$emp['expected_salary_lpa'],1)) : '—' ?><small>LPA expected</small></div></div>
<div class="card-facts"><div><span class="fact-icon">◷</span><small>Experience</small><b><?= e(number_format((float)$emp['experience_years'],1)) ?> years</b></div><div><span class="fact-icon">◇</span><small>Industry</small><b><?= e($emp['industry'] ?: 'Not specified') ?></b></div></div>
<?php if ($emp['skills']): ?><div class="skill-row"><?php foreach (array_slice(array_map('trim',explode(',',(string)$emp['skills'])),0,3) as $skill): ?><span><?= e($skill) ?></span><?php endforeach; ?></div><?php endif; ?>
<div class="swipe-actions"><button class="swipe-btn pass-btn" data-decision="left" aria-label="Pass on employee" title="Pass">×</button><span class="swipe-hint">PASS <span>·</span> SHORTLIST</span><button class="swipe-btn like-btn" data-decision="right" aria-label="Shortlist employee" title="Shortlist">♥</button></div>
</div></article>
<?php endforeach; ?>
</div><div class="keyboard-hint"><span>←</span> Pass <span class="key-divider">|</span> Shortlist <span>→</span><small>Tip: you can also drag the card left or right</small></div>
<?php else: ?><div class="empty-state"><div class="empty-illustration">✓</div><h3>You're all caught up!</h3><p>You've reviewed every available demo profile. Use search to revisit candidates or add more employees in the database.</p><a class="btn primary" href="search.php">Search candidates</a></div><?php endif; ?>
</section>
<aside class="discovery-side"><div class="side-card"><div class="side-card-icon">✦</div><h3>A better way to discover talent</h3><p>Review profiles one by one. Shortlist people you’d like to connect with and keep your hiring process moving.</p><div class="mini-progress"><span style="width:<?= min(100, $liked*10) ?>%"></span></div><div class="progress-caption"><span><?= $liked ?> shortlisted</span><span>Keep exploring</span></div></div><div class="side-card compact-side"><div class="side-card-top"><span class="side-card-icon small">⌕</span><b>Find the right fit</b></div><p>Filter candidates by industry and city to focus on the skills you need.</p><a class="text-link" href="search.php">Open talent search →</a></div><div class="privacy-note">ⓘ <span>Candidate profiles shown here are demo records. Replace them with authorized employee data before production use.</span></div></aside></div>
<?php page_footer('home'); ?>
