

<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>
    <div class="social-sidebar">
        <p class="follow-us">SUIVEZ-MOI</p>
        <div class="line"></div>
        <a href="https://instagram.com/stevebope" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://facebook.com/stevebope" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://linkedin.com/in/steve-bope" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://github.com/stevebope" target="_blank"><i class="fab fa-github"></i></a>
    </div>

    <div class="contact-sidebar">
        <a href="mailto:contact@stevebope.cd">contact@stevebope.cd</a>
        <div class="line"></div>
        <p>+243 843 142 301</p>
    </div>

    <section class="hero" id="home">
        <div class="hero-content">
            <div class="hero-text">
                <span class="badge">DISPONIBLE POUR PROJETS</span>
                <h1>Bienvenue sur mon Portfolio Laravel - Ingénierie logicielle pour <span>nouvelles générations</span></h1>
                <p>Étudiant en Bac 2 à l'Université Protestante de Lubumbashi. Je transforme des idées complexes en solutions numériques fluides et sécurisées.</p>
                <div class="hero-btns">
                    <a href="<?php echo e(url('/contact')); ?>" class="btn-main">ME CONTACTER</a>
                    <a href="<?php echo e(url('/projets')); ?>" class="btn-outline">VOIR SHOWCASE</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="shape-bg"></div>
                <img src="<?php echo e(asset('images/manasse.jpeg')); ?>" alt="Steve Bopé">
            </div>
        </div>
    </section>

    <section id="projects" class="showcase">
        <div class="section-title">
            <span class="badge-light">MES DOMAINES D'EXPERTISE</span>
            <h2>Ce que je peux faire <span>pour vous</span></h2>
        </div>
        
        <div class="projects-grid">
            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?q=80&w=400" alt="Web Development">
                    <div class="overlay"><span>En savoir plus</span></div>
                </div>
                <h4>Développement Web</h4>
                <p>Sites interactifs (HTML, CSS, PHP, Python Django)</p>
            </div>

            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=400" alt="Mobile Apps">
                    <div class="overlay"><span>En savoir plus</span></div>
                </div>
                <h4>Applications Mobiles</h4>
                <p>Solutions Android & iOS (Gestion, Quiz, Jeux)</p>
            </div>

            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1518433278988-c96aa4207901?q=80&w=400" alt="Automation">
                    <div class="overlay"><span>En savoir plus</span></div>
                </div>
                <h4>Automatisation de tâches</h4>
                <p>Scripts Python, Traitement Excel & Web Scraping</p>
            </div>

            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?q=80&w=400" alt="Maintenance">
                    <div class="overlay"><span>En savoir plus</span></div>
                </div>
                <h4>Maintenance Logicielle</h4>
                <p>Correction de bugs et amélioration de systèmes</p>
            </div>

            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?q=80&w=400" alt="Databases">
                    <div class="overlay"><span>En savoir plus</span></div>
                </div>
                <h4>Gestion de Bases de Données</h4>
                <p>Systèmes MySQL, PostgreSQL & MongoDB</p>
            </div>

            <div class="project-card">
                <div class="project-img">
                    <img src="https://images.unsplash.com/photo-1545127398-14699f92334b?q=80&w=400" alt="Traffic Management">
                    <div class="overlay"><span>PROJET PHARE</span></div>
                </div>
                <h4>SmartTraffic</h4>
                <p>Gestion intelligente des circulations routières</p>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\portfolio-steve\resources\views/index.blade.php ENDPATH**/ ?>