<!-- app/views/admin/grades.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">إدارة الدرجات</h4>
    </div>

    <div class="card-custom">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>المادة</th>
                    <th>الدرجة</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($grades as $g): 
                    $color = $g['score'] >= 90 ? 'success' : ($g['score'] >= 70 ? 'info' : ($g['score'] >= 50 ? 'warning' : 'danger'));
                ?>
                <tr>
                    <td><?= $g['student_name'] ?></td>
                    <td><?= $g['subject'] ?></td>
                    <td><strong><?= $g['score'] ?></strong></td>
                    <td><?= date('Y-m-d', strtotime($g['created_at'])) ?></td>
                    <td><span class="badge bg-<?= $color ?>"><?= $g['score'] >= 50 ? 'ناجح' : 'راسب' ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>