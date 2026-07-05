<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Manage Modules</h4>
                    <a href="<?= BASE_URL ?>/module/create" class="btn btn-primary btn-sm">Add Module</a>
                </div>
                <div class="card-body">
                    <?php if (empty($modules)): ?>
                        <div class="text-center py-5">
                            <p class="text-muted">No modules yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Code</th>
                                        <th>Module Name</th>
                                        <th>Description</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($modules as $module): ?>
                                        <tr>
                                            <td><span class="badge bg-primary"><?= htmlspecialchars($module['module_code']) ?></span></td>
                                            <td><?= htmlspecialchars($module['module_name']) ?></td>
                                            <td><?= htmlspecialchars($module['description'] ?? '') ?></td>
                                            <td>
                                                <a href="<?= BASE_URL ?>/module/edit/<?= $module['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="ri-edit-line"></i>
                                                </a>
                                                <form action="<?= BASE_URL ?>/module/delete/<?= $module['id'] ?>" method="POST" class="d-inline" onsubmit="return confirm('Delete this module?');">
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        <i class="ri-delete-bin-line"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
