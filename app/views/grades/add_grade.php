<!DOCTYPE html>
<html>
<head>
    <title>Add Grade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Add Grade</h2>
<form method="POST">
    <div class="mb-3">
        <label>Student ID</label>
        <input type="number" name="student_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Subject</label>
        <input type="text" name="subject" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Grade</label>
        <input type="number" step="0.01" name="grade" class="form-control" required>
    </div>
    <button class="btn btn-primary">Add Grade</button>
</form>

</body>
</html>