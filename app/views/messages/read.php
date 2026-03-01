<!-- app/views/messages/read.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">قراءة رسالة</h4>
        <a href="<?= URL ?>/message/inbox" class="btn btn-secondary">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </div>

    <div class="card-custom">
        <div class="border-bottom pb-3 mb-3">
            <h5><?= $message['subject'] ?></h5>
            <small class="text-muted">
                من: <?= $message['from_name'] ?> | 
                <?= date('Y-m-d H:i', strtotime($message['created_at'])) ?>
            </small>
        </div>
        
        <div class="py-4">
            <?= nl2br($message['message']) ?>
        </div>
        
        <div class="mt-4">
            <a href="<?= URL ?>/message/send?reply_to=<?= $message['from_user_id'] ?>" class="btn btn-primary">
                <i class="fas fa-reply"></i> رد
            </a>
        </div>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>