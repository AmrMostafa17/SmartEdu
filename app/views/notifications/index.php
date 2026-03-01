<!DOCTYPE html>
<html>
<head>
    <title>Notifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Notifications</h2>

<ul class="list-group">
<?php foreach($notifications as $n): ?>
    <li class="list-group-item"><?= $n['message'] ?> <small class="text-muted">(<?= $n['created_at'] ?>)</small></li>
<?php endforeach; ?>
</ul>

</body>
</html>