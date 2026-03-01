<!-- app/views/messages/inbox.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">صندوق الرسائل</h4>
        <a href="<?= URL ?>/message/send" class="btn btn-primary">
            <i class="fas fa-plus"></i> رسالة جديدة
        </a>
    </div>

    <div class="card-custom">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>المرسل</th>
                    <th>الموضوع</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($messages as $m): ?>
                <tr class="<?= $m['is_read'] ? '' : 'table-light' ?>">
                    <td><?= $m['from_name'] ?></td>
                    <td>
                        <a href="<?= URL ?>/message/read/<?= $m['id'] ?>">
                            <?= $m['subject'] ?>
                        </a>
                    </td>
                    <td><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></td>
                    <td>
                        <?php if($m['is_read'] == 0): ?>
                            <span class="badge bg-primary">جديد</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">مقروء</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if(empty($messages)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>لا توجد رسائل</p>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>