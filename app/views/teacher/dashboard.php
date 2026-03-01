<!-- app/views/teacher/dashboard.php -->
<?php 
$pageTitle = 'لوحة المعلم';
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

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-4">
            <button class="card-custom text-center w-100 border-0" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                <i class="fas fa-plus-circle fa-2x text-primary mb-2"></i>
                <h6>إضافة واجب</h6>
            </button>
        </div>
        <div class="col-md-4">
            <button class="card-custom text-center w-100 border-0" onclick="location.href='<?= URL ?>/teacher/addGrade'">
                <i class="fas fa-star fa-2x text-warning mb-2"></i>
                <h6>إضافة درجة</h6>
            </button>
        </div>
        <div class="col-md-4">
            <button class="card-custom text-center w-100 border-0" onclick="location.href='<?= URL ?>/teacher/addBehavior'">
                <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                <h6>تقييم سلوك</h6>
            </button>
        </div>
    </div>

    <!-- My Assignments -->
    <div class="row">
        <div class="col-md-8">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>واجباتي</h5>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
                        <i class="fas fa-plus"></i> جديد
                    </button>
                </div>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>العنوان</th>
                            <th>تاريخ التسليم</th>
                            <th>تاريخ الإضافة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($my_assignments) && count($my_assignments) > 0): ?>
                            <?php foreach($my_assignments as $a): ?>
                            <tr>
                                <td><?= $a['title'] ?></td>
                                <td><?= $a['due_date'] ?></td>
                                <td><?= date('Y-m-d', strtotime($a['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-muted">لا توجد واجبات</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card-custom">
                <h5 class="mb-3">إحصائيات سريعة</h5>
               <!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-4">
        <button class="card-custom text-center w-100 border-0" data-bs-toggle="modal" data-bs-target="#addAssignmentModal" style="cursor: pointer;">
            <i class="fas fa-plus-circle fa-2x text-primary mb-2"></i>
            <h6>إضافة واجب</h6>
        </button>
    </div>
    <div class="col-md-4">
        <button class="card-custom text-center w-100 border-0" onclick="location.href='<?= URL ?>/teacher/addGrade'" style="cursor: pointer;">
            <i class="fas fa-star fa-2x text-warning mb-2"></i>
            <h6>إضافة درجة</h6>
        </button>
    </div>
    <div class="col-md-4">
        <button class="card-custom text-center w-100 border-0" onclick="location.href='<?= URL ?>/teacher/addBehavior'" style="cursor: pointer;">
            <i class="fas fa-user-check fa-2x text-success mb-2"></i>
            <h6>تقييم سلوك</h6>
        </button>
    </div>
</div>

<!-- My Assignments -->
<div class="row">
    <div class="col-md-8">
        <div class="card-custom">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5><i class="fas fa-file-alt text-primary"></i> واجباتي</h5>
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>العنوان</th>
                        <th>تاريخ التسليم</th>
                        <th>تاريخ الإضافة</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($my_assignments) && count($my_assignments) > 0): ?>
                        <?php foreach($my_assignments as $a): ?>
                        <tr>
                            <td><?= $a['title'] ?></td>
                            <td><?= $a['due_date'] ?></td>
                            <td><?= date('Y-m-d', strtotime($a['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-center text-muted">لا توجد واجبات</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card-custom">
            <h5 class="mb-3"><i class="fas fa-chart-bar text-info"></i> إحصائيات</h5>
            <div class="text-center py-3">
                <h2 class="text-primary"><?= isset($my_assignments) ? count($my_assignments) : 0 ?></h2>
                <p class="text-muted">إجمالي الواجبات</p>
            </div>
            <hr>
            <div class="text-center py-3">
                <h2 class="text-success"><?= $students_count ?? 0 ?></h2>
                <p class="text-muted">عدد الطلاب</p>
            </div>
        </div>
    </div>
</div>