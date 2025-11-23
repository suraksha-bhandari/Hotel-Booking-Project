<!-- ================= Login Modal ================= -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Login Form -->
            <form action="login.php" method="POST">

                <!-- Modal Header -->
                <div class="modal-header">
                    <i class="bi bi-person-circle fs-3 me-2"></i>
                    <h5 class="modal-title h-font">User Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">

                    <!-- Username -->
                    <div class="mb-3">
                        <label class="form-label">Email / Username</label>
                        <input type="text" name="username" class="form-control shadow-none" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control shadow-none" required>
                    </div>

                    <!-- Forgot Password -->
                    <div class="text-end">
                        <a href="#" class="text-decoration-none">Forgot Password?</a>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary shadow-none">Login</button>
                </div>

            </form>

        </div>
    </div>
</div>
<!-- ================= End Login Modal ================= -->
