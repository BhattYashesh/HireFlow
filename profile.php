<?php
require_once 'config.php'; require_login(); require_once 'partials.php';
$pdo=db();$eid=current_employer_id();
$st=$pdo->prepare('SELECT * FROM employer_profiles WHERE id=?');$st->execute([$eid]);$profile=$st->fetch();
if (!$profile) {
    unset($_SESSION['employer_id']);
    flash('Your employer account could not be found. Please sign in again.', 'error');
    redirect('login.php');
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $image=$profile['profile_image'];
    if(isset($_FILES['profile_image'])&&$_FILES['profile_image']['error']!==UPLOAD_ERR_NO_FILE){
        $f=$_FILES['profile_image'];
        if($f['error']!==UPLOAD_ERR_OK){flash('Image upload failed.','error');redirect('profile.php');}
        elseif($f['size']>4*1024*1024){flash('Please choose an image smaller than 4 MB.','error');redirect('profile.php');}
        else {
            $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
            if(!$ext){flash('Use a JPG, PNG or WEBP image.','error');redirect('profile.php');}
            else {if(!is_dir('uploads'))mkdir('uploads',0755,true);$filename='employer_'.$eid.'_'.bin2hex(random_bytes(5)).'.'.$ext;if(move_uploaded_file($f['tmp_name'],'uploads/'.$filename))$image='uploads/'.$filename;}
        }
    }
    $name=trim($_POST['name']??'');$company=trim($_POST['company_name']??'');
    if($name===''){flash('Name is required.','error');redirect('profile.php');}
    $onboarding=json_encode(['website'=>trim($_POST['website']??''),'team_size'=>trim($_POST['team_size']??''),'about'=>trim($_POST['about']??'')],JSON_UNESCAPED_UNICODE);
    $st=$pdo->prepare('UPDATE employer_profiles SET name=?,company_name=?,email=?,phone=?,age=?,location=?,nationality=?,industry=?,designation=?,address=?,profile_image=?,onboarding_details=? WHERE id=?');
    $age=($_POST['age']??'')!==''?(int)$_POST['age']:null;
    $st->execute([$name,$company,trim($_POST['email']??'')?:null,trim($_POST['phone']??'')?:null,$age,trim($_POST['location']??'')?:null,trim($_POST['nationality']??'')?:null,trim($_POST['industry']??'')?:null,trim($_POST['designation']??'')?:null,trim($_POST['address']??'')?:null,$image,$onboarding,$eid]);
    flash('Your profile has been updated.');redirect('profile.php');
}
$details=json_decode($profile['onboarding_details']??'{}',true)?:[];
page_header('Company profile','profile');
?>
<div class="page-intro"><div><div class="eyebrow">YOUR EMPLOYER PROFILE</div><h1>Make it <span>personal.</span></h1><p class="muted">Keep your company and contact information up to date.</p></div><span class="profile-edit-tag">✎ Editable profile</span></div>
<form method="post" enctype="multipart/form-data" class="profile-layout"><section class="panel profile-main-panel"><div class="profile-cover"><div class="cover-orb orb-one"></div><div class="cover-orb orb-two"></div><span>EMPLOYER PROFILE</span></div><div class="profile-photo-row"><div class="profile-photo-wrap"><img id="profilePreview" src="<?= e($profile['profile_image'] ?: 'assets/avatar-placeholder.svg') ?>" alt="Profile image"><label for="profileImage" class="camera-badge" title="Choose or capture photo">⌁</label></div><div><h2><?= e($profile['name']) ?></h2><p class="muted"><?= e($profile['designation'] ?: 'Hiring Manager') ?><?= $profile['company_name']?' · '.e($profile['company_name']):'' ?></p><div class="photo-controls"><label class="btn secondary small-btn" for="profileImage">Change photo</label><button class="btn secondary small-btn" type="button" id="openCamera">Use camera</button></div><input type="file" name="profile_image" id="profileImage" accept="image/png,image/jpeg,image/webp" hidden></div></div>
<div class="profile-form-section"><div class="section-heading"><div><h2>Basic information</h2><p class="muted">These details help candidates know who is hiring.</p></div></div><div class="form-grid"><label>Full name *<input name="name" required value="<?= e($profile['name']) ?>"></label><label>Company name<input name="company_name" value="<?= e($profile['company_name']) ?>" placeholder="Your company"></label><label>Email address<input type="email" name="email" value="<?= e($profile['email']) ?>"></label><label>Phone number<input name="phone" value="<?= e($profile['phone']) ?>"></label><label>Age<input type="number" min="18" max="100" name="age" value="<?= e((string)$profile['age']) ?>" placeholder="Age"></label><label>Nationality<input name="nationality" value="<?= e($profile['nationality']) ?>" placeholder="e.g. Indian"></label><label>Location<input name="location" value="<?= e($profile['location']) ?>" placeholder="City, state"></label><label>Industry<select name="industry"><option value="">Select industry</option><?php foreach(['Software & IT','Design','Marketing','Sales','Human Resources','Finance','Operations','Healthcare','Education','Other'] as $v): ?><option <?= $profile['industry']===$v?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></label><label class="span-2">Designation<input name="designation" value="<?= e($profile['designation']) ?>" placeholder="e.g. Talent Acquisition Manager"></label><label class="span-2">Office address<textarea name="address" rows="2" placeholder="Office address"><?= e($profile['address']) ?></textarea></label></div></div>
<div class="profile-form-section"><div class="section-heading"><div><h2>Company onboarding details</h2><p class="muted">Optional information for a more complete profile.</p></div></div><div class="form-grid"><label>Company website<input type="url" name="website" value="<?= e($details['website']??'') ?>" placeholder="https://example.com"></label><label>Team size<select name="team_size"><option value="">Select team size</option><?php foreach(['1–10','11–50','51–200','201–500','501–1000','1000+'] as $v): ?><option <?= ($details['team_size']??'')===$v?'selected':'' ?>><?= e($v) ?></option><?php endforeach; ?></select></label><label class="span-2">About your company<textarea name="about" rows="4" placeholder="Tell candidates about your team, culture and mission..."><?= e($details['about']??'') ?></textarea></label></div></div>
<div class="form-actions profile-save"><span class="muted tiny">Your changes are saved to the student database.</span><button class="btn primary" type="submit">Save changes <span>→</span></button></div></section>
<aside class="profile-aside"><div class="side-card profile-completion"><div class="completion-top"><div><small>PROFILE STATUS</small><h3>Build trust with talent</h3></div><span class="completion-icon">✦</span></div><p class="muted">A complete employer profile makes your company feel more approachable.</p><div class="completion-check"><span>✓</span> Basic information</div><div class="completion-check"><span><?= $profile['profile_image']?'✓':'○' ?></span> Profile photo</div><div class="completion-check"><span><?= $profile['company_name']?'✓':'○' ?></span> Company details</div><div class="completion-check"><span><?= !empty($details['about'])?'✓':'○' ?></span> Company introduction</div></div><div class="side-card"><h3>Photo tips</h3><p class="muted">Use a clear image with good lighting. JPG, PNG and WEBP files up to 4 MB are supported.</p></div></aside></form>
<div class="modal-backdrop" id="cameraModal" hidden><div class="modal-card camera-modal"><button class="modal-close" type="button" data-close-camera>×</button><h2>Take a profile photo</h2><p class="muted">Allow camera access, then capture a photo.</p><video id="cameraVideo" autoplay playsinline></video><canvas id="cameraCanvas" hidden></canvas><div class="form-actions"><button type="button" class="btn secondary" data-close-camera>Cancel</button><button type="button" class="btn primary" id="capturePhoto">Capture photo</button></div><p class="tiny muted">Camera access requires HTTPS or localhost. The captured image will be selected for upload when you save changes.</p></div></div>
<?php page_footer('profile'); ?>
