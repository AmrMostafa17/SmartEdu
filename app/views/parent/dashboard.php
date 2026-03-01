
---

## 40. Views - Parent Dashboard (مكتمل)

```php
<!-- app/views/parent/dashboard.php -->
<?php 
$pageTitle = 'لوحة ولي الأمر';
require 'app/views/layout/header.php'; 
require 'app/views/layout/sidebar.php'; 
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

    <!-- Children Cards -->
    <div class="row mb-4">
        <?php if(isset($children) && count($children) > 0): ?>
            <?php foreach($children as $child): ?>
            <div class="col-md-4">
                <div class="card-custom text-center">
                    <div class="avatar-circle mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-child fa-3x text-white"></i>
                    </div>
                    <h5><?= $child['name'] ?></h5>
                    <p class="text-muted"><?= $child['email'] ?></p>
                    <a href="<?= URL ?>/parent/viewChild/<?= $child['id'] ?>" class="btn btn-sm btn-outline-primary">
                        عرض التفاصيل
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card-custom text-center py-5">
                    <i class="fas fa-child fa-3x text-muted mb-3"></i>
                    <p class="text-muted">لا يوجد أبناء مسجلين</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Performance Report -->
    <div class="card-custom">
        <h5 class="mb-3"><i class="fas fa-chart-line text-info"></i> تقرير أداء الأبناء</h5>
        
        <?php if(isset($children_grades) && count($children_grades) > 0): ?>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>المادة</th>
                    <th>الدرجة</th>
                    <th>التاريخ</th>
                    <th>التقييم</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($children_grades as $g): 
                    $color = $g['score'] >= 90 ? 'success' : ($g['score'] >= 70 ? 'info' : ($g['score'] >= 50 ? 'warning' : 'danger'));
                    $label = $g['score'] >= 90 ? 'ممتاز' : ($g['score'] >= 70 ? 'جيد جداً' : ($g['score'] >= 50 ? 'مقبول' : 'ضعيف'));
                ?>
                <tr>
                    <td><?= $g['subject'] ?></td>
                    <td><strong class="text-<?= $color ?>"><?= $g['score'] ?></strong></td>
                    <td><?= date('Y-m-d', strtotime($g['created_at'])) ?></td>
                    <td><span class="badge bg-<?= $color ?>"><?= $label ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="fas fa-folder-open fa-3x mb-3"></i>
                <p>لا توجد درجات مسجلة</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Behavior Alerts -->
    <?php if(isset($children_behaviors) && count($children_behaviors) > 0): ?>
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card-custom">
                <h5 class="mb-3"><i class="fas fa-exclamation-triangle text-warning"></i> التنبيهات السلوكية</h5>
                <?php foreach($children_behaviors as $b): 
                    if($b['type'] == 'poor'):
                ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>تنبيه:</strong> <?= $b['note'] ?>
                    <small class="d-block text-muted mt-1"><?= date('Y-m-d', strtotime($b['created_at'])) ?></small>
                </div>
                <?php 
                    endif;
                endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php require 'app/views/layout/footer.php'; ?>