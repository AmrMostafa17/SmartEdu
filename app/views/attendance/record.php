<!DOCTYPE html>
<html>
<head>
    <title>Record Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<h2>Record Attendance</h2>
<form method="POST">
    <div class="mb-3">
        <label>Student ID</label>
        <input type="number" name="student_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="present">Present</option>
            <option value="absent">Absent</option>
        </select>
    </div>
    <button class="btn btn-primary">Record</button>
</form>

</body>
</html>