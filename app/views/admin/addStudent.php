<!-- app/views/admin/addStudent.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">إضافة طالب جديد</h4>
    </div>

    <div class="card-custom" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="<?= URL ?>/admin/addStudent">
            <div class="mb-3">
                <label class="form-label">اسم الطالب</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">كلمة المرور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ربط بولي أمر (اختياري)</label>
                <select name="parent_id" class="form-select">
                    <option value="">-- اختر --</option>
                    <?php if(isset($parents)): ?>
                        <?php foreach($parents as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= $p['name'] ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">حفظ</button>
                <a href="<?= URL ?>/admin/students" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>