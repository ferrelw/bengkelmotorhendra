<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Layanan — Hendra Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Barlow',sans-serif; background:#111; color:#fff; display:flex; flex-direction:column; min-height:100vh; }

        .header {
            background:#0d0d0d; border-bottom:1px solid #222;
            padding:16px 28px; display:flex;
            align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:10;
        }
        .header h1 { font-size:16px; font-weight:700; }
        .header h1 span { color:#e87722; }
        .logout-btn {
            background:transparent; border:1px solid #333;
            color:#888; padding:7px 16px; border-radius:8px;
            font-size:13px; cursor:pointer; font-family:'Barlow',sans-serif;
        }
        .logout-btn:hover { border-color:#e87722; color:#e87722; }

        .layout { display:flex; flex:1; }

        .sidebar {
            width:220px; background:#0d0d0d; border-right:1px solid #222;
            padding:20px 0; flex-shrink:0;
        }
        .sidebar-label {
            font-size:10px; font-weight:700; letter-spacing:1px;
            color:#444; padding:0 20px; margin-bottom:8px; margin-top:16px;
        }
        .sidebar a {
            display:flex; align-items:center; gap:10px;
            padding:10px 20px; font-size:13px; color:#888;
            text-decoration:none; transition:all 0.2s;
        }
        .sidebar a:hover, .sidebar a.active {
            background:#1a1a1a; color:#fff; border-left:2px solid #e87722;
        }
        .sidebar a .icon { font-size:15px; }

        .content { flex:1; padding:28px; }

        .page-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:24px;
        }
        .page-title { font-size:20px; font-weight:700; }
        .btn-add {
            background:#e87722; color:#fff; border:none;
            padding:9px 20px; border-radius:8px; font-size:13px;
            font-weight:700; font-family:'Barlow',sans-serif;
            cursor:pointer; text-decoration:none; display:inline-block;
        }
        .btn-add:hover { background:#d06518; }

        .alert-success {
            background:#0a2a0a; border:1px solid #1a5a1a;
            color:#6fcf6f; border-radius:8px;
            padding:12px 16px; margin-bottom:20px; font-size:13px;
        }

        table { width:100%; border-collapse:collapse; }
        thead tr { background:#161616; }
        th { padding:10px 16px; text-align:left; color:#555; font-size:11px; font-weight:700; letter-spacing:.5px; }
        td { padding:12px 16px; border-top:1px solid #1f1f1f; font-size:13px; color:#ccc; vertical-align:middle; }

        .badge-aktif { background:#0a2a0a; color:#6fcf6f; font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; }
        .badge-nonaktif { background:#2a0a0a; color:#f87171; font-size:11px; font-weight:700; padding:3px 10px; border-radius:20px; }

        .action-btn {
            padding:5px 12px; border-radius:6px; font-size:12px;
            font-weight:600; font-family:'Barlow',sans-serif;
            cursor:pointer; text-decoration:none; display:inline-block; border:none;
        }
        .btn-edit { background:#1a3a5a; color:#7ab3e0; }
        .btn-edit:hover { background:#1e4570; }
        .btn-delete { background:#3a1a1a; color:#f87171; margin-left:6px; }
        .btn-delete:hover { background:#4a2020; }

        .icon-cell { font-size:20px; }
        .desc-cell { color:#888; font-size:12px; max-width:300px; }
        .empty { text-align:center; color:#555; padding:32px; }
    </style>
</head>
<body>

<header class="header">
    <h1>HENDRA <span>MOTOR</span> — Admin Panel</h1>
    <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</header>

<div class="layout">
    <aside class="sidebar">
        <div class="sidebar-label">MENU</div>
        <a href="<?php echo e(route('admin.dashboard')); ?>">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="<?php echo e(route('admin.layanan.index')); ?>" class="active">
            <span class="icon">🔧</span> Layanan
        </a>
    </aside>

    <main class="content">

        <?php if(session('success')): ?>
        <div class="alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="page-header">
            <div class="page-title">Manajemen Layanan</div>
            <a href="<?php echo e(route('admin.layanan.create')); ?>" class="btn-add">+ Tambah Layanan</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Icon</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Urutan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $layanans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($i + 1); ?></td>
                    <td class="icon-cell"><?php echo e($item->icon); ?></td>
                    <td><?php echo e($item->nama); ?></td>
                    <td class="desc-cell"><?php echo e(Str::limit($item->desc, 60)); ?></td>
                    <td><?php echo e($item->harga); ?></td>
                    <td><?php echo e($item->urutan); ?></td>
                    <td>
                        <?php if($item->status): ?>
                            <span class="badge-aktif">Aktif</span>
                        <?php else: ?>
                            <span class="badge-nonaktif">Nonaktif</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('admin.layanan.edit', $item)); ?>" class="action-btn btn-edit">Edit</a>
                        <form action="<?php echo e(route('admin.layanan.destroy', $item)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus layanan ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="action-btn btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="8" class="empty">Belum ada data layanan.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>

    </main>
</div>

</body>
</html>
<?php /**PATH /Users/macbook/Documents/hendra-motor/resources/views/admin/layanan/index.blade.php ENDPATH**/ ?>