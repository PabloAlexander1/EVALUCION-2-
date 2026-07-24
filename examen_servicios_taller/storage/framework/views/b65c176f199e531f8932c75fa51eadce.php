<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Servicios - Taller Automotriz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark" style="background:#1b1f27;">
    <div class="container">
        <span class="navbar-brand mb-0 h1">🔧 Taller Automotriz</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-white-50">
                Sesión: <strong class="text-white"><?php echo e(auth()->user()->name); ?></strong>
            </span>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Servicios registrados</h2>
        <a href="<?php echo e(route('servicios.create')); ?>" class="btn btn-danger">+ Registrar servicio</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Servicio</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Registrado por</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $servicios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $servicio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <div class="fw-semibold"><?php echo e($servicio->nombre); ?></div>
                                <?php if($servicio->descripcion): ?>
                                    <div class="text-muted small"><?php echo e($servicio->descripcion); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>Bs <?php echo e(number_format($servicio->precio, 2)); ?></td>
                            <td>
                                <span class="badge bg-secondary"><?php echo e($servicio->estado); ?></span>
                            </td>
                            <td><?php echo e($servicio->user->name); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Todavía no hay servicios registrados.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\examen_servicios_taller\examen_servicios_taller\resources\views/servicios/index.blade.php ENDPATH**/ ?>