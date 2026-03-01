<!-- app/views/student/dashboard.php -->
<?php 
$pageTitle = 'لوحة الطالب';
require_once 'app/views/layout/header.php'; 
require_once 'app/views/layout/sidebar.php'; 
?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">مرحباً، <?= $_SESSION['name'] ?></h4>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= URL ?>/message/inbox"><i class="fas fa-envelope fa-lg text-muted"></i></a>
            <div class="notification-bell">
                <i class="fas fa-bell fa-lg text-muted"></i>
                <?php if(isset($unread_count) && $unread_count > 0): ?>
                    <span class="badge-count"><?= $unread_count ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Performance Card -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card-custom text-center py-4">
                <h6 class="text-muted mb-3">معدل الأداء</h6>
                <div class="display-1 fw-bold text-<?= $performance['color'] ?? 'primary' ?>">
                    <?= $average ?? 0 ?>%
                </div>
                <span class="badge bg-<?= $performance['color'] ?? 'primary' ?> fs-6">
                    <?= $performance['label'] ?? 'غير معروف' ?>
                </span>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card-custom mb-3">
                <h5 class="mb-3"><i class="fas fa-star text-warning"></i> آخر الدرجات</h5>
                <div class="row">
                    <?php if(isset($grades) && count($grades) > 0): ?>
                        <?php foreach(array_slice($grades, 0, 4) as $g): 
                            $color = $g['score'] >= 90 ? 'success' : ($g['score'] >= 70 ? 'info' : ($g['score'] >= 50 ? 'warning' : 'danger'));
                        ?>
                        <div class="col-md-6 mb-2">
                            <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                                <span><?= $g['subject'] ?></span>
                                <span class="badge bg-<?= $color ?>"><?= $g['score'] ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">لا توجد درجات بعد</p>
                    <?php endif; ?>
                </div>
                <a href="<?= URL ?>/student/grades" class="btn btn-sm btn-outline-primary mt-2">عرض الكل</a>
            </div>
        </div>
    </div>

    <!-- Assignments & Behavior -->
    <div class="row">
        <div class="col-md-6">
            <div class="card-custom mb-3">
                <h5 class="mb-3"><i class="fas fa-file-alt text-primary"></i> الواجبات</h5>
                <?php if(isset($assignments) && count($assignments) > 0): ?>
                    <?php foreach(array_slice($assignments, 0, 3) as $a): ?>
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <strong><?= $a['title'] ?></strong>
                            <small class="text-muted"><?= $a['due_date'] ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">لا توجد واجبات</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card-custom mb-3">
                <h5 class="mb-3"><i class="fas fa-user-check text-success"></i> التقييم السلوكي</h5>
                <?php if(isset($behaviors) && count($behaviors) > 0): ?>
                    <?php foreach(array_slice($behaviors, 0, 1) as $b): 
                        $color = $b['type'] == 'excellent' ? 'success' : ($b['type'] == 'good' ? 'warning' : 'danger');
                        $label = $b['type'] == 'excellent' ? 'ممتاز' : ($b['type'] == 'good' ? 'جيد' : 'ضعيف');
                    ?>
                    <div class="text-center py-3">
                        <i class="fas fa-<?= $b['type'] == 'excellent' ? 'smile' : ($b['type'] == 'good' ? 'meh' : 'frown') ?> fa-3x text-<?= $color ?>"></i>
                        <h4 class="mt-2 text-<?= $color ?>"><?= $label ?></h4>
                        <p class="text-muted"><?= $b['note'] ?? '' ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted">لا يوجد تقييم</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>