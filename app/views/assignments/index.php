<!DOCTYPE html>
<html>
<head>
    <title>Assignments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Assignments</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Due Date</th>
            <th>Teacher</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($assignments as $a): ?>
            <tr>
                <td><?= $a['title'] ?></td>
                <td><?= $a['description'] ?></td>
                <td><?= $a['due_date'] ?></td>
                <td><?= $a['teacher_name'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>