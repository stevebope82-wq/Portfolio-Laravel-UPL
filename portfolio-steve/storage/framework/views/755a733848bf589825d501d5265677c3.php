

<?php $__env->startSection('title', 'Administration'); ?>

<?php $__env->startSection('content'); ?>
<div class="admin-dashboard" style="padding: 100px 20px; max-width: 1200px; margin: 0 auto; font-family: 'Poppins', sans-serif;">
    <h2 style="margin-bottom: 30px;">Tableau de <span>Bord</span></h2>

    <?php if(session('success')): ?>
        <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #28a745;">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 350px; gap: 40px; align-items: start;">
        
        <div>
            <section style="margin-bottom: 50px;">
                <h3 style="margin-bottom: 15px;"><i class="fas fa-envelope"></i> Messages des visiteurs</h3>
                <div style="overflow-x: auto; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #333; color: #fff; text-align: left;">
                                <th style="padding: 15px;">Nom</th>
                                <th style="padding: 15px;">Message</th>
                                <th style="padding: 15px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px;"><strong><?php echo e($msg->name); ?></strong><br><small><?php echo e($msg->email); ?></small></td>
                                <td style="padding: 15px;"><?php echo e($msg->message); ?></td>
                                <td style="padding: 15px;">
                                    <form action="<?php echo e(url('/admin/messages/'.$msg->id)); ?>" method="POST" onsubmit="return confirm('Supprimer ce message ?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" style="background: #ff4d4d; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="3" style="padding: 20px; text-align: center; color: #999;">Aucun message reçu.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <h3 style="margin-bottom: 15px;"><i class="fas fa-tasks"></i> Liste des Projets</h3>
                <div style="overflow-x: auto; background: #fff; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: #333; color: #fff; text-align: left;">
                                <th style="padding: 15px;">Titre</th>
                                <th style="padding: 15px;">Technologies</th>
                                <th style="padding: 15px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 15px;"><?php echo e($project->title); ?></td>
                                <td style="padding: 15px;"><span style="background: #eee; padding: 2px 8px; border-radius: 10px; font-size: 0.8rem;"><?php echo e($project->technologies); ?></span></td>
                                <td style="padding: 15px;">
                                    <form action="<?php echo e(url('/admin/projects/'.$project->id)); ?>" method="POST" onsubmit="return confirm('Supprimer ce projet ?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" style="background: #ff4d4d; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>

        <aside style="background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); position: sticky; top: 110px;">
            <h4 style="margin-bottom: 20px; color: #333; border-bottom: 2px solid #eee; padding-bottom: 10px;">Ajouter un Projet</h4>
            <form action="<?php echo e(url('/admin/projects/add')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 0.9rem; margin-bottom: 5px;">Titre</label>
                    <input type="text" name="title" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 0.9rem; margin-bottom: 5px;">Technologies</label>
                    <input type="text" name="technologies" placeholder="PHP, Laravel, MySQL" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 0.9rem; margin-bottom: 5px;">Description</label>
                    <textarea name="description" rows="3" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                </div>
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size: 0.9rem; margin-bottom: 5px;">Icône (ex: fa-code)</label>
                    <input type="text" name="icon" placeholder="fa-laptop-code" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                </div>
                <button type="submit" style="width: 100%; background: #333; color: white; padding: 10px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">AJOUTER LE PROJET</button>
            </form>
        </aside>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Administrator\Documents\portfolio-steve\resources\views/admin/index.blade.php ENDPATH**/ ?>