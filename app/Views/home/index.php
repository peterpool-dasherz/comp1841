<div class="container-fluid">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <div>
            <h1 class="page-title fw-semibold fs-18 mb-0">Student Q&A</h1>
            <p class="text-muted mt-1">Ask questions, get help from fellow students</p>
        </div>
        <div class="ms-md-1 ms-0">
            <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary">
                <i class="ri-add-line"></i> Ask a Question
            </a>
        </div>
    </div>

    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success_message'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-body">
                    <?php if (empty($posts)): ?>
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="ri-question-answer-line fs-1 text-muted"></i>
                            </div>
                            <h5>No Questions Yet</h5>
                            <p class="text-muted">Be the first student to ask a question!</p>
                            <a href="<?= BASE_URL ?>/post/create" class="btn btn-primary">Ask a Question</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($posts as $post): ?>
                            <div class="card mb-3 border">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar avatar-md bg-primary-transparent rounded-circle d-flex align-items-center justify-content-center">
                                                <i class="ri-question-line fs-5"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <h5 class="mb-1">
                                                    <a href="<?= BASE_URL ?>/post/detail/<?= $post['id'] ?>" class="text-dark text-decoration-none">
                                                        <?= htmlspecialchars($post['title']) ?>
                                                    </a>
                                                </h5>
                                                <span class="badge bg-info"><?= htmlspecialchars($post['module_code']) ?></span>
                                            </div>
                                            <p class="text-muted mb-2">
                                                <?= substr(htmlspecialchars($post['content']), 0, 250) ?><?= strlen($post['content']) > 250 ? '...' : '' ?>
                                            </p>
                                            <div class="d-flex align-items-center gap-3">
                                                <small class="text-muted">
                                                    <i class="ri-user-line"></i> <?= htmlspecialchars($post['author_name']) ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="ri-time-line"></i> <?= date('d M Y', strtotime($post['created_at'])) ?>
                                                </small>
                                                <a href="<?= BASE_URL ?>/post/detail/<?= $post['id'] ?>" class="btn btn-sm btn-primary-light">
                                                    View & Reply
                                                </a>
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
