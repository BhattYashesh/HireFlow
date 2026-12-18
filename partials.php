<?php
function page_header(string $title, string $active): void {
    $flash = take_flash();
    $pdo = db();
    $eid = current_employer_id();
    $unread = 0;
    try {
        $st = $pdo->prepare('SELECT COUNT(*) FROM notifications WHERE employer_id=? AND is_read=0');
        $st->execute([$eid]); $unread = (int)$st->fetchColumn();
    } catch (Throwable $e) {}
    ?>
    <!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · HireFlow</title><link rel="stylesheet" href="assets/style.css"></head><body>
    <aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">H</span><span>HireFlow<small>EMPLOYER SPACE</small></span></a><div class="side-label">WORKSPACE</div>
      <a class="side-link <?= $active==='home'?'active':'' ?>" href="index.php"><span class="nav-icon">⌂</span> Discover talent</a>
      <a class="side-link <?= $active==='jobs'?'active':'' ?>" href="post-job.php"><span class="nav-icon">▣</span> Post a job</a>
      <a class="side-link <?= $active==='interviews'?'active':'' ?>" href="interviews.php"><span class="nav-icon">◷</span> Interviews</a>
      <a class="side-link <?= $active==='profile'?'active':'' ?>" href="profile.php"><span class="nav-icon">◉</span> Company profile</a>
      <div class="sidebar-bottom"><div class="help-box"><div class="help-icon">✦</div><b>Build your dream team</b><p>Meet people who can move your business forward.</p></div><a class="side-link" href="logout.php"><span class="nav-icon">↪</span> Sign out</a></div>
    </aside>
    <main class="main-area"><header class="topbar"><div class="mobile-brand"><span class="brand-mark">H</span> HireFlow</div><div class="breadcrumb">Employer workspace <span>/</span> <?= e($title) ?></div><div class="top-actions"><button class="icon-btn" id="searchOpen" aria-label="Open search" title="Search employees">⌕</button><a class="icon-btn notification-btn" href="notifications.php" aria-label="Notifications" title="Notifications">♧<?php if ($unread): ?><i><?= $unread ?></i><?php endif; ?></a><a class="user-chip" href="profile.php"><span class="avatar-mini">E</span><span><b>Employer</b><small>Workspace</small></span></a></div></header>
    <div class="global-search" id="globalSearch"><form action="search.php" method="get"><label>Industry<select name="industry"><option value="">All industries</option><?php foreach (['Software & IT','Design','Marketing','Sales','Human Resources','Finance','Operations','Healthcare','Education'] as $v): ?><option><?= e($v) ?></option><?php endforeach; ?></select></label><label>Location<input name="location" placeholder="e.g. Rajkot, Ahmedabad"></label><button class="btn primary" type="submit">Find talent →</button><button class="icon-btn" type="button" id="searchClose" aria-label="Close search">×</button></form></div>
    <div class="content-wrap">
    <?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <?php
}
function page_footer(string $active): void { ?>
    </div><footer class="footer-note">HireFlow <span>·</span> Talent discovery made simpler</footer></main>
    <nav class="bottom-nav"><a class="<?= $active==='home'?'active':'' ?>" href="index.php"><span>⌂</span>Home</a><a class="<?= $active==='jobs'?'active':'' ?>" href="post-job.php"><span>▣</span>Post job</a><a class="<?= $active==='interviews'?'active':'' ?>" href="interviews.php"><span>◷</span>Interview</a><a class="<?= $active==='profile'?'active':'' ?>" href="profile.php"><span>◉</span>Profile</a></nav><script src="assets/app.js"></script></body></html><?php }
