<?php
require_once 'config.php'; require_login(); require_once 'partials.php';
$pdo=db();$eid=current_employer_id();
if(isset($_GET['read'])){$st=$pdo->prepare('UPDATE notifications SET is_read=1 WHERE id=? AND employer_id=?');$st->execute([(int)$_GET['read'],$eid]);redirect('notifications.php');}
if(isset($_GET['read_all'])){$st=$pdo->prepare('UPDATE notifications SET is_read=1 WHERE employer_id=?');$st->execute([$eid]);flash('All notifications marked as read.');redirect('notifications.php');}
$st=$pdo->prepare('SELECT * FROM notifications WHERE employer_id=? ORDER BY created_at DESC LIMIT 100');$st->execute([$eid]);$rows=$st->fetchAll();
page_header('Notifications',''); ?>
<div class="page-intro"><div><div class="eyebrow">STAY IN THE LOOP</div><h1>Your <span>notifications.</span></h1><p class="muted">Updates about your hiring workspace.</p></div><a class="btn secondary" href="?read_all=1">Mark all read</a></div>
<div class="notification-list"><?php foreach($rows as $n): ?><a class="notification-row <?= !$n['is_read']?'unread':'' ?>" href="?read=<?= (int)$n['id'] ?>"><span class="notification-symbol"><?= $n['notification_type']==='interview'?'◷':($n['notification_type']==='job'?'▣':'♥') ?></span><span class="notification-copy"><b><?= e($n['title']) ?></b><span><?= e($n['message']) ?></span><small><?= date('d M Y, h:i A',strtotime($n['created_at'])) ?></small></span><?php if(!$n['is_read']): ?><i class="unread-dot"></i><?php endif; ?></a><?php endforeach; ?><?php if(!$rows): ?><div class="empty-state"><div class="empty-illustration">♧</div><h3>You're all caught up</h3><p>New hiring updates will show here.</p></div><?php endif; ?></div>
<?php page_footer(''); ?>
