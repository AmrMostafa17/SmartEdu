<!-- app/views/teacher/grades.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">الدرجات</h4>
        <a href="<?= URL ?>/teacher/addGrade" class="btn btn-primary">
            <i class="fas fa-plus"></i> إضافة درجة
        </a>
    </div>

    <div class="card-custom">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>المادة</th>
                    <th>الدرجة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($grades as $g): ?>
                <tr>
                    <td><?= $g['student_name'] ?></td>
                    <td><?= $g['subject'] ?></td>
                    <td><?= $g['score'] ?></td>
                    <td><?= date('Y-m-d', strtotime($g['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>