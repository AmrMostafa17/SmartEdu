<!-- app/views/teacher/assignments.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">واجباتي</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAssignmentModal">
            <i class="fas fa-plus"></i> إضافة واجب
        </button>
    </div>

    <div class="row">
        <?php foreach($assignments as $a): ?>
        <div class="col-md-6 mb-3">
            <div class="card-custom">
                <div class="d-flex justify-content-between">
                    <h5><?= $a['title'] ?></h5>
                    <span class="badge bg-<?= strtotime($a['due_date']) < time() ? 'danger' : 'primary' ?>">
                        <?= $a['due_date'] ?>
                    </span>
                </div>
                <p class="text-muted mt-2"><?= $a['description'] ?></p>
                <small class="text-muted">تاريخ الإضافة: <?= date('Y-m-d', strtotime($a['created_at'])) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addAssignmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= URL ?>/teacher/createAssignment" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة واجب جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>عنوان الواجب</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>الوصف</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>تاريخ التسليم</label>
                    <input type="date" name="due_date" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>