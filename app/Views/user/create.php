<div class="row justify-content-center align-items-center authentication authentication-basic h-100">
    <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
        <div class="my-5 d-flex justify-content-center">
            <a href="index.html">
                <img src="../assets/images/brand-logos/desktop-logo.png" alt="logo" class="desktop-logo">
                <img src="../assets/images/brand-logos/desktop-dark.png" alt="logo" class="desktop-dark">
            </a>
        </div>
        <div class="card custom-card">
            <div class="card-body p-5">
                <p class="h5 fw-semibold mb-2 text-center">Sign Up</p>
                <p class="mb-4 text-muted op-7 fw-normal text-center">Welcome & Join us by creating a free account !</p>

                <form action="<?= BASE_URL ?>/user/createAccount" method="POST" enctype="multipart/form-data">
                    <!-- <form action="/user/createAccount" method="POST"> -->
                    <div class="row gy-3">
                        <div class="col-xl-12">
                            <div style="display: flex; justify-content: center; align-items: center; background-color: yellow;">
                                <img alt="User Image" id="img-profile-image" class="profile_image" src="<?= PUBLIC_FOLDER ?>/assets/images/apps/profile-imagex500.jpg" />
                            </div>
                            <input type="file" id="input-profile-image" name="profile_image" style="display: none;" accept="image/*" />
                        </div>
                        <div class="col-xl-12">
                            <label for="signup-firstname" class="form-label text-default">Full Name</label>
                            <input type="text" name="full_name" class="form-control form-control-lg" id="signup-firstname" placeholder="full name">
                        </div>
                        <div class="col-xl-12">
                            <label for="signup-lastname" class="form-label text-default">User Name</label>
                            <input type="text" name="user_name" class="form-control form-control-lg" id="signup-lastname" placeholder="user name">
                        </div>
                        <div class="col-xl-12">
                            <label for="signup-email" class="form-label text-default">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" id="signup-email" placeholder="email">
                        </div>
                        <div class="col-xl-12">
                            <label for="signup-password" class="form-label text-default">Password</label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control form-control-lg" id="signup-password" placeholder="password">
                                <button class="btn btn-light" onclick="createpassword('signup-password',this)" type="button" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                            </div>
                        </div>
                        <div class="col-xl-12 mb-2">
                            <label for="signup-confirmpassword" class="form-label text-default">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" name="confirm_password" class="form-control form-control-lg" id="signup-confirmpassword" placeholder="confirm password">
                                <button class="btn btn-light" onclick="createpassword('signup-confirmpassword',this)" type="button" id="button-addon21"><i class="ri-eye-off-line align-middle"></i></button>
                            </div>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" value="" id="defaultCheck1">
                                <label class="form-check-label text-muted fw-normal" for="defaultCheck1">
                                    By creating a account you agree to our <a href="terms_conditions.html" class="text-success"><u>Terms & Conditions</u></a> and <a class="text-success"><u>Privacy Policy</u></a>
                                </label>
                            </div>
                        </div>
                        <div class="col-xl-12 d-grid mt-2">
                            <button type="submit" class="btn btn-lg btn-primary">Create Account</button>
                        </div>
                    </div>
                </form>


                <div class="text-center">
                    <p class="fs-12 text-muted mt-3">Already have an account? <a href="sign-in-basic.html" class="text-primary">Sign In</a></p>
                </div>
                <div class="text-center my-3 authentication-barrier">
                    <span>OR</span>
                </div>
                <div class="btn-list text-center">
                    <button class="btn btn-icon btn-light">
                        <i class="ri-facebook-line fw-bold text-dark op-7"></i>
                    </button>
                    <button class="btn btn-icon btn-light">
                        <i class="ri-google-line fw-bold text-dark op-7"></i>
                    </button>
                    <button class="btn btn-icon btn-light">
                        <i class="ri-twitter-x-line fw-bold text-dark op-7"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Lắng nghe sự kiện thay đổi của input file
    const inputProfileImage = document.getElementById('input-profile-image');
    if (inputProfileImage) {
        inputProfileImage.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cập nhật src của thẻ img để hiển thị ảnh đã chọn
                    document.getElementById('img-profile-image').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Khi người dùng click vào ảnh, kích hoạt input file
        const imgProfileImage = document.getElementById('img-profile-image');
        if (imgProfileImage) {
            imgProfileImage.addEventListener('click', function() {
                inputProfileImage.click();
            });
        }
    }
</script>