<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Module</h4>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/module/update/<?= $module->id ?>" method="POST">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="module_code" class="form-label">Module Code</label>
                                <input type="text" name="module_code" class="form-control form-control-lg" id="module_code" value="<?= htmlspecialchars($module->module_code) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="module_name" class="form-label">Module Name</label>
                                <input type="text" name="module_name" class="form-control form-control-lg" id="module_name" value="<?= htmlspecialchars($module->module_name) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control" id="description" rows="4"><?= htmlspecialchars($module->description ?? '') ?></textarea>
                            </div>
                            <div class="col-xl-12 d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary">Update Module</button>
                                <a href="<?= BASE_URL ?>/module/index" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
