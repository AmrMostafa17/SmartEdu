<!-- app/views/admin/dashboard.php -->
<?php 
$pageTitle = 'لوحة المدير';
require 'app/views/layout/header.php'; 
require 'app/views/layout/sidebar.php'; 
?>

<div class="main-content">
    <!-- Top Navbar -->
    <div class="top-nav mb-4">
        <h4 class="m-0">لوحة تحكم المدير</h4>
        <div class="d-flex align-items-center gap-3">
            <!-- Messages -->
            <a href="<?= URL ?>/message/inbox" class="position-relative">
                <i class="fas fa-envelope fa-lg text-muted"></i>
            </a>
            
            <!-- Notifications -->
            <div class="notification-bell" onclick="toggleNotifications()">
                <i class="fas fa-bell fa-lg text-muted"></i>
                <?php if(isset($unread_count) && $unread_count > 0): ?>
                    <span class="badge-count"><?= $unread_count ?></span>
                <?php endif; ?>
            </div>
            
            <span class="fw-bold"><?= $_SESSION['name'] ?></span>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card-custom stat-card">
                <span>إجمالي الطلاب</span>
                <h3 class="text-primary"><?= $total_students ?? 0 ?></h3>
                <i class="fas fa-users fa-2x text-primary opacity-25 position-absolute" style="top: 20px; left: 20px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom stat-card">
                <span>المدرسين</span>
                <h3 class="text-success"><?= $total_teachers ?? 0 ?></h3>
                <i class="fas fa-chalkboard-teacher fa-2x text-success opacity-25 position-absolute" style="top: 20px; left: 20px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom stat-card">
                <span>أولياء الأمور</span>
                <h3 class="text-info"><?= $total_parents ?? 0 ?></h3>
                <i class="fas fa-user-friends fa-2x text-info opacity-25 position-absolute" style="top: 20px; left: 20px;"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-custom stat-card">
                <span>باقة الاشتراك</span>
                <h3 class="text-<?= $plan['color'] ?? 'primary' ?>"><?= $plan['name'] ?? 'Basic' ?></h3>
                <small class="text-muted"><?= $plan['price'] ?? '$99/mo' ?></small>
            </div>
        </div>
    </div>

    <!-- Charts & Tables -->
    <div class="row">
        <div class="col-md-8">
            <div class="card-custom mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>آخر الطلاب المسجلين</h5>
                    <a href="<?= URL ?>/admin/students" class="btn btn-sm btn-outline-primary">عرض الكل</a>
                </div>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>البريد الإلكتروني</th>
                            <th>تاريخ التسجيل</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(isset($recent_students)): ?>
                            <?php foreach($recent_students as $student): ?>
                            <tr>
                                <td><?= $student['name'] ?></td>
                                <td><?= $student['email'] ?></td>
                                <td><?= date('Y-m-d', strtotime($student['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-muted">لا يوجد طلاب</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card-custom">
                <h5 class="mb-3">نظرة عامة</h5>
                <canvas id="overviewChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('overviewChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['طلاب', 'مدرسين', 'أولياء الأمور'],
            datasets: [{
                data: [<?= $total_students ?? 0 ?>, <?= $total_teachers ?? 0 ?>, <?= $total_parents ?? 0 ?>],
                backgroundColor: ['#4f46e5', '#10b981', '#3b82f6']
            }]
        },
        options: {
            responsive: true
        }
    });
</script>

<?php require 'app/views/layout/footer.php'; ?>