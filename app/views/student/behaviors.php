<!-- app/views/student/behaviors.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">تقييماتي السلوكية</h4>
    </div>

    <div class="row">
        <?php if(!empty($behaviors)): ?>
            <?php foreach($behaviors as $b): 
                $color = $b['type'] == 'excellent' ? 'success' : ($b['type'] == 'good' ? 'warning' : 'danger');
                $icon = $b['type'] == 'excellent' ? 'fa-smile' : ($b['type'] == 'good' ? 'fa-meh' : 'fa-frown');
                $label = $b['type'] == 'excellent' ? 'ممتاز' : ($b['type'] == 'good' ? 'جيد' : 'ضعيف');
            ?>
            <div class="col-md-4 mb-3">
                <div class="card-custom text-center">
                    <i class="fas <?= $icon ?> fa-3x text-<?= $color ?> mb-3"></i>
                    <h5 class="text-<?= $color ?>"><?= $label ?></h5>
                    <p class="text-muted"><?= $b['note'] ?></p>
                    <small class="text-muted"><?= date('Y-m-d', strtotime($b['created_at'])) ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card-custom text-center py-5">
                    <i class="fas fa-info-circle fa-3x text-muted mb-3"></i>
                    <p class="text-muted">لا توجد تقييمات سلوكية مسجلة</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>