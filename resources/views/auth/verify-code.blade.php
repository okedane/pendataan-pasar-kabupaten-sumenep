<x-login.layout>

    <div class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-xxl-3 col-lg-4 col-md-5">
            <div class="auth-full-page-content d-flex p-sm-10 p-10 bg-white rounded-4">
                <div class="w-100">
                    <div class="d-flex flex-column h-100">
                        <div class="mb-4 mb-md-5 text-center">

                        </div>
                        <div class="auth-content my-auto">
                            <div class="card shadow rounded p-4">`
                                <div class="text-center">
                                    <div>
                                        <h4>Verify your email</h4>
                                        <p class="mb-5">
                                            Please enter the 6 digit code sent to
                                        </p>

                                        @if (session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                        @endif
                                        @if (session('success'))
                                            <div class="alert alert-success">{{ session('success') }}</div>
                                        @endif

                                        <form action="{{ route('verify-code-proses') }}" method="POST" class="my-4">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="code" class="form-label">Verification Code</label>
                                                <input type="text" name="code" id="code"
                                                    class="form-control @error('code') is-invalid @enderror"
                                                    maxlength="6" placeholder="Enter Your Code" required autofocus>
                                                @error('code')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="mb-3">
                                                <button class="btn w-100 waves-effect waves-light" type="submit"
                                                    style="background-color: #ff797a; border-color: #ff797a; color: #fff;">
                                                    Submit
                                                </button>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid gap-2">
                                                    <button type="submit" class="btn btn-grd-voilet text-white"
                                                        style="background-color: #ff797a; border-color: #ff797a; color: #fff;>Verify
                                                    Code</button>
                                                <a href="{{ route('login') }}"
                                                        class="btn btn-light">Back to Login</a>
                                                </div>
                                            </div>

                                        </form>

                                        @push('scripts')
                                            <script>
                                                // Auto move to next input
                                                document.querySelectorAll('.two-step').forEach((input, idx, arr) => {
                                                    input.addEventListener('input', function() {
                                                        if (this.value.length === 1 && idx < arr.length - 1) {
                                                            arr[idx + 1].focus();
                                                        }
                                                    });
                                                });

                                                // On submit, join all code[] into code_full
                                                document.querySelector('form').addEventListener('submit', function(e) {
                                                    let code = '';
                                                    document.querySelectorAll('input[name="code[]"]').forEach(function(input) {
                                                        code += input.value;
                                                    });
                                                    document.getElementById('code_full').value = code;
                                                });
                                            </script>
                                        @endpush


                                    </div>
                                </div>

                            </div>

                            <div class="mt-5 text-center">
                                <p class="text-muted mb-0">Didn't receive an email ? <a href="#"
                                        class="text-primary fw-semibold"> Resend </a> </p>
                            </div>
                        </div>
                        <div class="mt-4 mt-md-5 text-center">
                            <p class="mb-0">©
                                <script>
                                    document.write(new Date().getFullYear())
                                </script> Minia . Crafted with <i class="mdi mdi-heart text-danger"></i>
                                by Themesbrand
                            </p>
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
