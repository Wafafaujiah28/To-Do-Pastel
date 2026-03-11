<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pastel To-Do List ✨</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fefcf3; /* Kuning Pastel Sangat Muda */
            color: #555;
            padding-top: 50px;
        }

        .main-card {
            background-color: #fff;
            border-radius: 25px;
            border: 2px solid #f9d9ca;
            box-shadow: 0 10px 30px rgba(249, 217, 202, 0.4);
            padding: 35px;
        }

        h1 {
            color: #ff9fb2; /* Pink Pastel */
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(255, 159, 178, 0.2);
            margin-bottom: 30px;
        }

        /* Input Form */
        .form-control {
            border-radius: 15px;
            border: 2px solid #ffe4b5;
            padding: 12px 20px;
            background-color: #fffaf0;
        }
        .form-control:focus {
            border-color: #ff9fb2;
            box-shadow: 0 0 0 0.25rem rgba(255, 159, 178, 0.15);
            background-color: #fff;
        }

        /* Tombol Tambah */
        .btn-add {
            background-color: #ff9fb2;
            color: white;
            border-radius: 15px;
            padding: 12px 25px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-add:hover {
            background-color: #ff8ca0;
            color: white;
            transform: translateY(-2px);
        }

        /* Daftar Tugas */
        .task-item {
            background-color: #fffaf0;
            border-radius: 18px;
            margin-bottom: 15px;
            padding: 15px 20px;
            border: 1px solid #ffe4b5;
            transition: all 0.3s ease;
        }
        .task-item:hover {
            background-color: #fff;
            box-shadow: 0 5px 15px rgba(255, 228, 181, 0.4);
        }

        .completed-task {
            text-decoration: line-through;
            color: #bbb;
            opacity: 0.7;
        }

        /* Tombol Ceklis */
        .btn-check-custom {
            color: #f8c291;
            border: 2px solid #f8c291;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-check-custom:hover {
            background-color: #f8c291;
            color: white;
        }
        .btn-check-active {
            background-color: #ff9fb2;
            color: white;
            border-color: #ff9fb2;
        }

        /* Ikon Aksi */
        .action-icon {
            background: none;
            border: none;
            font-size: 1.1rem;
            margin-left: 10px;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-edit-icon { color: #f8c291; }
        .btn-edit-icon:hover { color: #e67e22; transform: scale(1.2); }
        .btn-delete-icon { color: #ff9fb2; font-size: 1.4rem; }
        .btn-delete-icon:hover { color: #ff6b81; transform: scale(1.2); }

        /* Modal Style */
        .modal-content {
            border-radius: 25px;
            border: 3px solid #ffe4b5;
        }
        .modal-header { border-bottom: none; }
        .modal-footer { border-top: none; }

        .alert-pastel {
            background-color: #e6fffa;
            border: 1px solid #b2f5ea;
            color: #319795;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <div class="main-card">
                <h1 class="text-center">My Lovely Tasks 🌸</h1>
                
                <?php if(session('success')): ?>
                    <div class="alert alert-pastel alert-dismissible fade show text-center" role="alert">
                        <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('tasks.store')); ?>" method="POST" class="mb-4">
                    <?php echo csrf_field(); ?>
                    <div class="input-group">
                        <input type="text" name="title" class="form-control" placeholder="Tulis rencana hebatmu... ✨" required>
                        <button type="submit" class="btn btn-add">Tambah!</button>
                    </div>
                </form>
                
                <hr style="border-color: #f9d9ca; opacity: 0.4;">

                <div class="task-list mt-4">
                    <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="task-item d-flex justify-content-between align-items-center">
                            
                            <div class="d-flex align-items-center">
                                <form action="<?php echo e(route('tasks.update', $task->id)); ?>" method="POST" class="me-3">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn-check-custom <?php echo e($task->is_completed ? 'btn-check-active' : ''); ?>">
                                        <?php echo e($task->is_completed ? '✓' : ''); ?>

                                    </button>
                                </form>
                                
                                <span class="<?php echo e($task->is_completed ? 'completed-task' : ''); ?>">
                                    <?php echo e($task->title); ?>

                                </span>
                            </div>

                            <div class="d-flex align-items-center">
                                <button class="action-icon btn-edit-icon" data-bs-toggle="modal" data-bs-target="#editModal<?php echo e($task->id); ?>">
                                    ✏️
                                </button>

                                <form action="<?php echo e(route('tasks.destroy', $task->id)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="action-icon btn-delete-icon" onclick="return confirm('Hapus tugas ini? 🥺')">
                                        &times;
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="modal fade" id="editModal<?php echo e($task->id); ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" style="color: #ff9fb2;">Edit Tugas ✨</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="<?php echo e(route('tasks.update', $task->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <div class="modal-body">
                                            <label class="mb-2 text-muted">Ganti judul tugasmu:</label>
                                            <input type="text" name="title" class="form-control" value="<?php echo e($task->title); ?>" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 12px;">Batal</button>
                                            <button type="submit" class="btn btn-add">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center text-muted mt-5">
                            <p style="font-size: 3.5rem;">🌸</p>
                            <p>Wah, belum ada tugas nih.<br>Yuk, buat hari ini lebih bermakna!</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
            
            <p class="text-center text-muted mt-4" style="font-size: 0.8rem; opacity: 0.6;">
                My Aesthetic To-Do List &bull; 2026
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html><?php /**PATH C:\laragon\www\crud-mahasiswa\resources\views/tasks.blade.php ENDPATH**/ ?>