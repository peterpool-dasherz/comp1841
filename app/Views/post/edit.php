<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/post/index">Questions</a></li>
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/post/detail/<?= $post->id ?>"><?= htmlspecialchars($post->title) ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit</li>
                </ol>
            </nav>

            <div class="card custom-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit Question</h4>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/post/update/<?= $post->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" class="form-control form-control-lg" id="title" value="<?= htmlspecialchars($post->title) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="content" class="form-label">Question Details</label>
                                <textarea name="content" class="form-control" id="content" rows="6" required><?= htmlspecialchars($post->content) ?></textarea>
                            </div>
                            <div class="col-xl-6">
                                <label for="user_id" class="form-label">Author</label>
                                <select name="user_id" class="form-select form-select-lg" required>
                                    <option value="">Select author...</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user['id'] ?>" <?= $user['id'] == $post->user_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($user['full_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-xl-6">
                                <label for="module_id" class="form-label">Module</label>
                                <select name="module_id" class="form-select form-select-lg" required>
                                    <option value="">Select module...</option>
                                    <?php foreach ($modules as $module): ?>
                                        <option value="<?= $module['id'] ?>" <?= $module['id'] == $post->module_id ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($module['module_code']) ?> - <?= htmlspecialchars($module['module_name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <?php if ($post->image_path): ?>
                                <div class="col-xl-12">
                                    <label class="form-label">Current Image</label>
                                    <div>
                                        <img src="<?= BASE_URL ?>/<?= $post->image_path ?>" alt="Current image" class="img-thumbnail" style="max-height: 150px;">
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-xl-12">
                                <label for="image" class="form-label"><?= $post->image_path ? 'Replace Image (optional)' : 'Screenshot (optional)' ?></label>
                                <input type="file" name="image" class="form-control" id="image" accept="image/*">
                            </div>
                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Update Question</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
