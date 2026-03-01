<!-- app/views/teacher/addGrade.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">إضافة درجة</h4>
    </div>

    <div class="card-custom" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="<?= URL ?>/teacher/addGrade">
            <div class="mb-3">
                <label class="form-label">اختر الطالب</label>
                <select name="student_id" class="form-select" required>
                    <option value="">-- اختر --</option>
                    <?php foreach($students as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">المادة</label>
                <input type="text" name="subject" class="form-control" placeholder="الرياضيات" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">الدرجة (0-100)</label>
                <input type="number" name="score" class="form-control" min="0" max="100" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">حفظ الدرجة</button>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>