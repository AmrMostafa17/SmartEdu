<!-- app/views/admin/teachers.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">إدارة المدرسين</h4>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeacherModal">
            <i class="fas fa-plus"></i> إضافة معلم
        </button>
    </div>

    <div class="card-custom">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم</th>
                    <th>البريد الإلكتروني</th>
                    <th>تاريخ التسجيل</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($teachers as $index => $teacher): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= $teacher['name'] ?></td>
                    <td><?= $teacher['email'] ?></td>
                    <td><?= date('Y-m-d', strtotime($teacher['created_at'])) ?></td>
                    <td>
                        <a href="<?= URL ?>/admin/editUser/<?= $teacher['id'] ?>" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= URL ?>/admin/deleteUser/<?= $teacher['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد؟')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Add Teacher Modal -->
<div class="modal fade" id="addTeacherModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="<?= URL ?>/admin/addTeacher" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة معلم جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label>اسم المعلم</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>