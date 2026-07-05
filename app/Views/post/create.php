<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card custom-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Ask a Question</h4>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/post/store" method="POST" enctype="multipart/form-data">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg" id="title" placeholder="e.g. How to center a div?" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="content" class="form-label">Question Details</label>
                                <textarea name="content" class="form-control" id="content" rows="6" placeholder="Describe your question in detail..." required></textarea>
                            </div>
                            <div class="col-xl-6">
                                <label for="user_id" class="form-label">Author</label>
                                <select name="user_id" class="form-select form-select-lg" required>
                                    <option value="">Select author...</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user['id'] ?>"><?= htmlspecialchars($user['full_name']) ?> (<?= htmlspecialchars($user['user_name']) ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-xl-6">
                                <label for="module_id" class="form-label">Module</label>
                                <select name="module_id" class="form-select form-select-lg" required>
                                    <option value="">Select module...</option>
                                    <?php foreach ($modules as $module): ?>
                                        <option value="<?= $module['id'] ?>"><?= htmlspecialchars($module['module_code']) ?> - <?= htmlspecialchars($module['module_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-xl-12">
                                <label for="image" class="form-label">Screenshot (optional)</label>
                                <input type="file" name="image" class="form-control" id="image" accept="image/*">
                                <small class="text-muted">Upload a screenshot related to your question</small>
                            </div>
                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Submit Question</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
