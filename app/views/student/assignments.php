<!-- app/views/student/assignments.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">الواجبات</h4>
    </div>

    <div class="row">
        <?php foreach($assignments as $a): ?>
        <div class="col-md-6 mb-3">
            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="m-0"><?= $a['title'] ?></h5>
                    <span class="badge bg-primary"><?= $a['due_date'] ?></span>
                </div>
                <p class="text-muted mb-2"><?= $a['description'] ?></p>
                <small class="text-muted">تاريخ النشر: <?= date('Y-m-d', strtotime($a['created_at'])) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>