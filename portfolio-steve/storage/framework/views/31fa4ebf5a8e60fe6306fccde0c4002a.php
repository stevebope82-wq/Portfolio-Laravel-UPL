

<?php $__env->startSection('title', 'À Propos'); ?>

<?php $__env->startSection('content'); ?>
    <section class="about-section">
        <div class="about-container">
            <div class="about-image">
                <div class="image-wrapper">
                    <img src="<?php echo e(asset('images/manasse.jpeg')); ?>" alt="Steve Bopé">
                    <div class="experience-badge">
                        <span class="number">02</span>
                        <span class="text">ANS DE<br>PASSION</span>
                    </div>
                </div>
            </div>

            <div class="about-text">
                <span class="badge">QUI SUIS-JE ?</span>
                <h2>Steve Bopé, futur Ingénieur en <span>Génie Logiciel</span></h2>
                <p class="main-p">
                    Étudiant passionné en Bac 2 à l'Université Protestante de Lubumbashi (UPL), 
                    je ne me contente pas de coder : je conçois des solutions.
                </p>
                <p>
                    Mon aventure dans le monde du numérique a commencé par une curiosité sans limites 
                    pour la manière dont les applications transforment notre quotidien à Lubumbashi. 
                    Aujourd'hui, je me spécialise dans la création d'architectures logicielles 
                    propres, performantes et centrées sur l'utilisateur.
                </p>

                <div class="values-grid">
                    <div class="value-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <h4>Rigueur</h4>
                            <p>Un code propre est la base de tout système durable.</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-lightbulb"></i>
                        <div>
                            <h4>Innovation</h4>
                            <p>Chercher toujours la solution la plus moderne.</p>
                        </div>
                    </div>
                </div>

                <a href="<?php echo e(url('/parcours')); ?>" class="btn-main">DÉCOUVRIR MON PARCOURS</a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\portfolio-steve\resources\views/a-propos.blade.php ENDPATH**/ ?>