<!-- app/views/admin/behaviors.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">التقييمات السلوكية</h4>
    </div>

    <div class="card-custom">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>الطالب</th>
                    <th>التقييم</th>
                    <th>الملاحظة</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($behaviors as $b): 
                    $color = $b['type'] == 'excellent' ? 'success' : ($b['type'] == 'good' ? 'warning' : 'danger');
                    $label = $b['type'] == 'excellent' ? 'ممتاز' : ($b['type'] == 'good' ? 'جيد' : 'ضعيف');
                ?>
                <tr>
                    <td><?= $b['student_name'] ?></td>
                    <td><span class="badge bg-<?= $color ?>"><?= $label ?></span></td>
                    <td><?= $b['note'] ?></td>
                    <td><?= date('Y-m-d', strtotime($b['created_at'])) ?></td>
                    <td>
                        <?php if($b['type'] == 'poor'): ?>
                            <span class="badge bg-danger">تنبيه</span>
                        <?php else: ?>
                            <span class="badge bg-success">طبيعي</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>