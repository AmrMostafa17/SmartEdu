<!-- app/views/messages/send.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">إرسال رسالة</h4>
    </div>

    <div class="card-custom" style="max-width: 700px; margin: 0 auto;">
        <form method="POST" action="<?= URL ?>/message/send">
            <div class="mb-3">
                <label class="form-label">إلى</label>
                <select name="to_user_id" class="form-select" required>
                    <option value="">-- اختر المستلم --</option>
                    <?php foreach($users as $u): ?>
                        <?php if($u['id'] != $_SESSION['user_id']): ?>
                        <option value="<?= $u['id'] ?>">
                            <?= $u['name'] ?> (<?= $u['role'] ?>)
                        </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="mb-3">
                <label class="form-label">الموضوع</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">الرسالة</label>
                <textarea name="message" class="form-control" rows="6" required></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="fas fa-paper-plane"></i> إرسال
                </button>
                <a href="<?= URL ?>/message/inbox" class="btn btn-secondary">إلغاء</a>
            </div>
        </form>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>