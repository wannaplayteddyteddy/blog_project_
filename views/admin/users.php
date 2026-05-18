<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/auth.php'); 
    exit;
}

require_once __DIR__ . '/../../models/UserModel.php';
$users = (new UserModel())->getAllUsers();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Manage Users</title>
  <link rel="stylesheet" href="../../public/css/style.css">
</head>
<body>
<div style="max-width:900px; margin:40px auto; padding:20px; font-family: sans-serif;">
  <h2>All System Users</h2>
  <table border="1" cellpadding="10" style="width:100%; border-collapse:collapse; border-color:#cbd5e1;">
    <thead>
      <tr style="background:#f1f5f9;">
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr id="user-row-<?= $u['id'] ?>">
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><span class="badge" id="badge-<?= $u['id'] ?>" style="background:#e2e8f0; padding:3px 8px; border-radius:4px; font-weight:bold; font-size:12px;"><?= htmlspecialchars($u['role']) ?></span></td>
        <td>
          <?php if ($u['role'] !== 'admin' && $u['role'] !== 'author'): ?>
            <button onclick="promoteUser(<?= $u['id'] ?>)" style="padding:5px 10px; cursor:pointer; background-color:#2563eb; color:white; border:none; border-radius:4px;">Promote to Author</button>
          <?php else: ?>
            <span style="color:#94a3b8; font-size:13px;">PROMOTED SUCCESSFULLY</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <br>
  <a href="../profile/edit.php" style="color:#2563eb; text-decoration:none;">← Back to Profile Dashboard</a>
</div>

<script src="../../public/js/admin.js"></script>
</body>
</html>