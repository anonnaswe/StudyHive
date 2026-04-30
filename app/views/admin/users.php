<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2 class="fw-bold">User Management</h2><table class="table table-bordered bg-white"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead><tbody><?php foreach($users as $u): ?><tr><td><?= $u['id'] ?></td><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['created_at']) ?></td></tr><?php endforeach; ?></tbody></table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
