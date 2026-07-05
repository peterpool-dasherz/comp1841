<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-6">
            <div class="card custom-card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Contact Admin</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Have an issue or suggestion? Send a message to the system administrator.</p>

                    <form action="<?= BASE_URL ?>/contact/send" method="POST">
                        <div class="row gy-3">
                            <div class="col-xl-12">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" name="name" class="form-control form-control-lg" id="name" placeholder="John Doe" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control form-control-lg" id="email" placeholder="john@example.com" required>
                            </div>
                            <div class="col-xl-12">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" name="subject" class="form-control form-control-lg" id="subject" placeholder="Issue with..." required>
                            </div>
                            <div class="col-xl-12">
                                <label for="message" class="form-label">Message</label>
                                <textarea name="message" class="form-control" id="message" rows="6" placeholder="Describe your issue or suggestion in detail..." required></textarea>
                            </div>
                            <div class="col-xl-12 d-grid mt-2">
                                <button type="submit" class="btn btn-lg btn-primary">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
