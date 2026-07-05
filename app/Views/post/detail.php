<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/post/index">Questions</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($post->title) ?></li>
                </ol>
            </nav>

            <div class="card custom-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar avatar-md bg-primary-transparent rounded-circle d-flex align-items-center justify-content-center">
                            <i class="ri-question-line fs-4"></i>
                        </div>
                        <div>
                            <h4 class="mb-1"><?= htmlspecialchars($post->title) ?></h4>
                            <div class="d-flex align-items-center gap-3">
                                <small class="text-muted">
                                    <i class="ri-user-line"></i> <?= htmlspecialchars($author['full_name']) ?>
                                </small>
                                <small class="text-muted">
                                    <i class="ri-bookmark-line"></i> <?= htmlspecialchars($module['module_code']) ?> - <?= htmlspecialchars($module['module_name']) ?>
                                </small>
                                <small class="text-muted">
                                    <i class="ri-time-line"></i> <?= date('d M Y H:i', strtotime($post->created_at)) ?>
                                </small>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <p style="white-space: pre-wrap; line-height: 1.8;"><?= htmlspecialchars($post->content) ?></p>
                    </div>

                    <?php if ($post->image_path): ?>
                        <div class="mb-4">
                            <h6>Screenshot:</h6>
                            <img src="<?= BASE_URL ?>/<?= $post->image_path ?>" alt="Post image" class="img-fluid rounded border" style="max-height: 500px;">
                        </div>
                    <?php endif; ?>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="<?= BASE_URL ?>/post/edit/<?= $post->id ?>" class="btn btn-warning btn-sm">
                            <i class="ri-edit-line"></i> Edit
                        </a>
                        <form action="<?= BASE_URL ?>/post/delete/<?= $post->id ?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this question?');">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="ri-delete-bin-line"></i> Delete
                            </button>
                        </form>
                        <a href="<?= BASE_URL ?>/post/index" class="btn btn-light btn-sm">
                            <i class="ri-arrow-left-line"></i> Back to Questions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
