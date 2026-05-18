<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php'); exit;
}
require_once __DIR__ . '/../../models/UserModel.php';
$user = (new UserModel())->findById($_SESSION['user_id']);
$social = json_decode($user['social_links'] ?? '{}', true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Profile</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body style="background: #f4f6f9; font-family: system-ui, sans-serif; display: flex; justify-content: center; padding: 40px 20px; margin: 0;">

<div style="display: flex; gap: 25px; align-items: start; max-width: 550px; width: 100%;">

  <div style="background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); flex: 1; box-sizing: border-box;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
      <h2 style="margin: 0; color: #1e293b; font-size: 24px;">Edit Profile</h2>
      <a href="../../controllers/AuthController.php?action=logout" style="background: #ef4444; color: white; padding: 5px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; font-weight: bold;">Logout</a>
    </div>
    
    <div style="margin-bottom: 20px; font-size: 12px; color: #64748b; font-weight: 600;">
      Account Type: <span style="background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 12px; text-transform: uppercase;"><?= htmlspecialchars($user['role']) ?></span>
    </div>

    <div style="text-align: center; margin-bottom: 20px;">
      <?php if (!empty($user['profile_pic_path'])): ?>
        <img src="../../<?= htmlspecialchars($user['profile_pic_path']) ?>" style="width:100px; height:100px; border-radius:50%; object-fit:cover; border: 2px solid #cbd5e1;">
      <?php else: ?>
        <div style="width:100px; height:100px; background:#f1f5f9; border-radius:50%; display:inline-block; line-height:100px; color:#94a3b8; font-size:13px; border:1px dashed #cbd5e1;">No Avatar</div>
      <?php endif; ?>
    </div>

    <div style="margin-bottom: 15px;">
      <label style="display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 13px;">Upload New Avatar (JPEG/PNG ≤ 1MB)</label>
      <input type="file" id="avatar" accept="image/jpeg,image/png" onchange="validateAvatar(this)" style="width: 100%;">
      <span id="upload-error" style="color: #ef4444; font-size: 12px; display: block; margin-top: 4px;"></span>
    </div>

    <div style="margin-bottom: 15px;">
      <label style="display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 13px;">Bio Description</label>
      <textarea id="bio" rows="4" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box; resize: vertical; font-family: inherit;"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
    </div>

    <div style="margin-bottom: 15px;">
      <label style="display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 13px;">Twitter URL</label>
      <input type="text" id="twitter" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;" value="<?= htmlspecialchars($social['twitter'] ?? '') ?>">
    </div>

    <div style="margin-bottom: 20px;">
      <label style="display: block; margin-bottom: 5px; color: #475569; font-weight: 600; font-size: 13px;">GitHub URL</label>
      <input type="text" id="github" style="width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 4px; box-sizing: border-box;" value="<?= htmlspecialchars($social['github'] ?? '') ?>">
    </div>

    <button onclick="saveProfile()" style="width: 100%; background: #2563eb; color: white; padding: 10px; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; margin-bottom: 15px;">Save Profile Changes</button>

    <div style="border-top: 1px solid #e2e8f0; padding-top: 12px; display: flex; justify-content: space-between; align-items: center; font-size: 13px;">
      <a href="public.php" target="_blank" style="color: #2563eb; text-decoration: none; font-weight: 600;">View Public Profile</a>
      
      <?php if ($user['role'] === 'admin'): ?>
        <a href="../admin/users.php" style="color: #16a34a; text-decoration: none; font-weight: 600;">Manage Roles & Users →</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
function validateAvatar(input) {
  const file = input.files[0];
  const err = document.getElementById('upload-error');
  if(!file) return;
  if(!['image/jpeg', 'image/png'].includes(file.type)) {
    err.textContent = 'Only JPG or PNG images are allowed.'; input.value = ''; return;
  }
  if(file.size > 1024 * 1024) {
    err.textContent = 'File is too large (Max 1MB).'; input.value = ''; return;
  }
  err.textContent = '';
}

function saveProfile() {
  const fd = new FormData();
  fd.append('bio', document.getElementById('bio').value);
  fd.append('twitter', document.getElementById('twitter').value);
  fd.append('github', document.getElementById('github').value);
  const fileInput = document.getElementById('avatar').files[0];
  if(fileInput) fd.append('avatar', fileInput);

  fetch('../../controllers/ProfileController.php', { method: 'POST', body: fd })
    .then(() => { alert('Profile updated successfully!'); window.location.reload(); });
}
</script>
</body>
</html>