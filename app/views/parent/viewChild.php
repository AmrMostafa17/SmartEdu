<!-- app/views/parent/viewChild.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">تفاصيل الطالب</h4>
        <a href="<?= URL ?>/parent/children" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>

    <div class="row">
        <!-- Grades -->
        <div class="col-md-8">
            <div class="card-custom mb-4">
                <h5 class="mb-3">الدرجات</h5>
                <?php if(!empty($grades)): ?>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>المادة</th>
                            <th>الدرجة</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($grades as $g): ?>
                        <tr>
                            <td><?= $g['subject'] ?></td>
                            <td><strong><?= $g['score'] ?></strong></td>
                            <td><?= date('Y-m-d', strtotime($g['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p class="text-muted">لا توجد درجات</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Behaviors -->
        <div class="col-md-4">
            <div class="card-custom">
                <h5 class="mb-3">التقييم السلوكي</h5>
                <?php if(!empty($behaviors)): ?>
                    <?php foreach($behaviors as $b): 
                        $color = $b['type'] == 'excellent' ? 'success' : ($b['type'] == 'good' ? 'warning' : 'danger');
                    ?>
                    <div class="alert alert-<?= $color ?> mb-2">
                        <strong><?= $b['type'] ?></strong>
                        <p class="mb-0"><?= $b['note'] ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">لا توجد تقييمات</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>