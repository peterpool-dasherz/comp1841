<div class="container-fluid">
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">All Questions</h4>
                    <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary btn-sm">Ask a Question</a>
                </div>
                <div class="card-body">
                    <?php if (empty($posts)): ?>
                        <div class="text-center py-5">
                            <p class="text-muted">No questions yet. Be the first to ask!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="text-center">
                                                <div class="avatar avatar-sm bg-primary-transparent rounded-circle d-flex align-items-center justify-content-center mb-1">
                                                    <i class="ri-question-line fs-5"></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-1">
                                                <a href="<?= BASE_URL ?>/post/detail/<?= $post['id'] ?>" class="text-dark text-decoration-none">
                                                    <?= htmlspecialchars($post['title']) ?>
                                                </a>
                                            </h5>
                                            <p class="text-muted mb-2">
                                                <?= substr(htmlspecialchars($post['content']), 0, 200) ?><?= strlen($post['content']) > 200 ? '...' : '' ?>
                                            </p>
                                            <div class="d-flex align-items-center gap-3">
                                                <small class="text-muted">
                                                    <i class="ri-user-line"></i> <?= htmlspecialchars($post['author_name']) ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="ri-bookmark-line"></i> <?= htmlspecialchars($post['module_name']) ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="ri-time-line"></i> <?= date('d M Y', strtotime($post['created_at'])) ?>
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
