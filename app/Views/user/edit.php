<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Edit User</h4>
                </div>
                <div class="card-body">
                    <form action="<?= BASE_URL ?>/user/update/<?= $user->id ?>" method="POST" enctype="multipart/form-data">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <div style="display: flex; justify-content: center; align-items: center;">
                                    <img alt="User Image" id="img-profile-image" class="profile_image rounded-circle" src="<?php if ($user->profile_image): ?><?= BASE_URL ?>/<?= $user->profile_image ?><?php else: ?><?= PUBLIC_FOLDER ?>/assets/images/apps/profile-imagex500.jpg<?php endif; ?>" />
                                </div>
                                <input type="file" id="input-profile-image" name="profile_image" style="display: none;" accept="image/*" />
                            </div>
                            <div class="col-xl-12">
                                <label for="edit-fullname" class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control form-control-lg" id="edit-fullname" value="<?= htmlspecialchars($user->full_name) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="edit-username" class="form-label">User Name</label>
                                <input type="text" name="user_name" class="form-control form-control-lg" id="edit-username" value="<?= htmlspecialchars($user->user_name) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="edit-email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control form-control-lg" id="edit-email" value="<?= htmlspecialchars($user->email) ?>" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="edit-password" class="form-label">New Password (leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control form-control-lg" id="edit-password" placeholder="Leave blank to keep current password">
                            </div>
                            <div class="col-xl-12 d-flex gap-2 mt-2">
                                <button type="submit" class="btn btn-primary">Update User</button>
                                <a href="<?= BASE_URL ?>/user/index" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const inputProfileImage = document.getElementById('input-profile-image');
    if (inputProfileImage) {
        inputProfileImage.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('img-profile-image').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        const imgProfileImage = document.getElementById('img-profile-image');
        if (imgProfileImage) {
            imgProfileImage.addEventListener('click', function() {
                inputProfileImage.click();
            });
        }
    }
</script>
