<!DOCTYPE html>
<html>
<head>
    <title>Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Grades</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Student</th>
            <th>Subject</th>
            <th>Grade</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($grades as $g): ?>
            <tr>
                <td><?= $g['student_name'] ?? 'N/A' ?></td>
                <td><?= $g['subject'] ?></td>
                <td><?= $g['grade'] ?></td>
                <td><?= $g['date_recorded'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>