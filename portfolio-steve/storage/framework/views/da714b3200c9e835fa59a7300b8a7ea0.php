<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> | Steve Bopé</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('style.css')); ?>">
</head>
<body>

    <header>
        <div class="logo"><span>S</span>TEVE BOPÉ</div>
        <nav>
            <ul>
                <li><a href="<?php echo e(url('/')); ?>">Accueil</a></li>
                <li><a href="<?php echo e(url('/a-propos')); ?>">À propos</a></li>
                <li><a href="<?php echo e(url('/parcours')); ?>">Parcours</a></li>
                <li><a href="<?php echo e(url('/projets')); ?>">Projets</a></li>
            </ul>
        </nav>
        <a href="<?php echo e(url('/contact')); ?>" class="btn-hire-top">ENGAGEZ-MOI</a>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?> </main>

    <footer>
        <p>© 2026 Steve Bope - Université Protestante de Lubumbashi</p>
    </footer>

</body>
</html><?php /**PATH C:\Users\Administrator\Documents\portfolio-steve\resources\views/app.blade.php ENDPATH**/ ?>