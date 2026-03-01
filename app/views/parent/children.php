<!-- app/views/parent/children.php -->
<?php require 'app/views/layout/header.php'; ?>
<?php require 'app/views/layout/sidebar.php'; ?>

<div class="main-content">
    <div class="top-nav mb-4">
        <h4 class="m-0">أبنائي</h4>
    </div>

    <div class="row">
        <?php foreach($children as $child): ?>
        <div class="col-md-4 mb-4">
            <div class="card-custom text-center">
                <div class="avatar mx-auto mb-3" style="width: 100px; height: 100px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-graduate fa-3x text-white"></i>
                </div>
                <h5><?= $child['name'] ?></h5>
                <p class="text-muted"><?= $child['email'] ?></p>
                <a href="<?= URL ?>/parent/viewChild/<?= $child['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-eye"></i> عرض التفاصيل
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require 'app/views/layout/footer.php'; ?>