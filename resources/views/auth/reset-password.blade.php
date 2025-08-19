<x-login.layout>
    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-xxl-3 col-lg-4 col-md-5">
            <div class="auth-full-page-content d-flex p-sm-10 p-10 bg-white rounded-4">
                <div class="w-100">
                    <div class="d-flex flex-column h-100">

                        <div class="auth-content my-auto">
                            <div class="card shadow rounded p-4">
                                <div class="text-center">
                                    <h5 class="mb-0">Reset Password</h5>
                                    <p class="text-muted mt-2">Reset Password with Minia.</p>
                                </div>
                                <div class="alert alert-success text-center my-4" role="alert">
                                    Enter your Email and instructions will be sent to you!
                                </div>
                                <form class="mt-4" action="{{ route('reset-password-proses') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="password" class="form-label">New Password</label>
                                        <div class="input-group" id="show_hide_password">
                                            <input type="password" name="password" id="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                placeholder="New Password"required>
                                            <a href="javascript:;" class="input-group-text bg-transparent "><i
                                                    class="bi bi-eye-slash-fill"></i></a>
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm
                                                Password</label>
                                            <div class="input-group" id="show_hide_password">
                                                <input type="password" name="password_confirmation"
                                                    id="password_confirmation"
                                                    class="form-control @error('password_confirmation') is-invalid @enderror"
                                                    placeholder="Confirm Password" required>
                                                <a href="javascript:;" class="input-group-text bg-transparent "><i
                                                        class="bi bi-eye-slash-fill"></i></a>
                                                @error('password_confirmation')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 mt-4">
                                        <button class="btn btn-primary w-100 waves-effect waves-light"
                                            style="background-color: #ff797a; border-color: #ff797a; color: #fff; type="submit">Send</button>
                                    </div>
                                </form>

                                <div class="mt-5 text-center">
                                    <p class="text-muted mb-0">Remember It ? <a href="{{ route('login') }}"
                                            class="text-primary fw-semibold"> Sign In </a> </p>
                                </div>
                            </div>
                            <div class="mt-4 mt-md-5 text-center">
                                <p class="mb-0">©
                                    <script>
                                        document.write(new Date().getFullYear())
                                    </script> Minia . Crafted with <i
                                        class="mdi mdi-heart text-danger"></i>
                                    by Themesbrand
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end auth full page content -->
        </div>
        <!-- end col -->

        <!-- end col -->
    </div>

</x-login.layout>
