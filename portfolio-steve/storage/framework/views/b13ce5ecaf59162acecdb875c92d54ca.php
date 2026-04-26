

<?php $__env->startSection('title', 'Mes Projets'); ?>

<?php $__env->startSection('content'); ?>
    <section class="projets-page">
        <div class="section-title-centered">
            <span class="badge">PORTFOLIO</span>
            <h2>Mes Réalisations <span>Logicielles</span></h2>
            <p>Explorez les solutions que j'ai développées.</p>
        </div>

        <div class="projects-grid-full">
            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="project-item <?php echo e($project->is_special ? 'special' : ''); ?>">
                    <div class="project-icon">
                        <i class="fas <?php echo e($project->icon); ?>"></i>
                    </div>
                    <div class="project-info">
                        <h3><?php echo e($project->title); ?></h3>
                        <span class="tag"><?php echo e($project->technologies); ?></span>
                        <p><?php echo e($project->description); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\portfolio-steve\resources\views/projets.blade.php ENDPATH**/ ?>