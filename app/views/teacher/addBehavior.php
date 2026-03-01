<!-- app/views/teacher/addBehavior.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">تقييم سلوك طالب</h4>
    </div>

    <div class="card-custom" style="max-width: 600px; margin: 0 auto;">
        <form method="POST" action="<?= URL ?>/teacher/addBehavior">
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
                <label class="form-label">التقييم</label>
                <select name="type" class="form-select" required>
                    <option value="excellent">ممتاز</option>
                    <option value="good">جيد</option>
                    <option value="poor">ضعيف</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ملاحظة</label>
                <textarea name="note" class="form-control" rows="3" placeholder="اكتب ملاحظة حول سلوك الطالب..."></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">حفظ التقييم</button>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>