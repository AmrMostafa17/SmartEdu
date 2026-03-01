<?php if($_SESSION['role'] == 'admin'): ?>
    <a href="<?= URL ?>/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
    <a href="<?= URL ?>/admin/students"><i class="fas fa-users"></i> الطلاب</a>
    <a href="<?= URL ?>/admin/teachers"><i class="fas fa-chalkboard-teacher"></i> المدرسين</a>
    <a href="<?= URL ?>/admin/grades"><i class="fas fa-star"></i> الدرجات</a>
    <a href="<?= URL ?>/admin/behaviors"><i class="fas fa-user-check"></i> السلوك</a>
    <a href="<?= URL ?>/message/inbox"><i class="fas fa-envelope"></i> الرسائل</a>
    
<?php elseif($_SESSION['role'] == 'teacher'): ?>
    <a href="<?= URL ?>/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
    <a href="<?= URL ?>/teacher/assignments"><i class="fas fa-file-alt"></i> الواجبات</a>
    <a href="<?= URL ?>/teacher/grades"><i class="fas fa-star"></i> الدرجات</a>
    <a href="<?= URL ?>/teacher/behaviors"><i class="fas fa-user-check"></i> السلوك</a>
    <a href="<?= URL ?>/message/inbox"><i class="fas fa-envelope"></i> الرسائل</a>
    
<?php elseif($_SESSION['role'] == 'student'): ?>
    <a href="<?= URL ?>/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
    <a href="<?= URL ?>/student/assignments"><i class="fas fa-file-alt"></i> الواجبات</a>
    <a href="<?= URL ?>/student/grades"><i class="fas fa-star"></i> درجاتي</a>
    <a href="<?= URL ?>/student/behaviors"><i class="fas fa-user-check"></i> سلوكي</a>
    <a href="<?= URL ?>/message/inbox"><i class="fas fa-envelope"></i> الرسائل</a>
    
<?php elseif($_SESSION['role'] == 'parent'): ?>
    <a href="<?= URL ?>/dashboard"><i class="fas fa-home"></i> الرئيسية</a>
    <a href="<?= URL ?>/parent/children"><i class="fas fa-child"></i> أبنائي</a>
    <a href="<?= URL ?>/parent/grades"><i class="fas fa-star"></i> الدرجات</a>
    <a href="<?= URL ?>/message/inbox"><i class="fas fa-envelope"></i> الرسائل</a>
<?php endif; ?>

<a href="<?= URL ?>/auth/logout" class="text-danger mt-4"><i class="fas fa-sign-out-alt"></i> تسجيل خروج</a>