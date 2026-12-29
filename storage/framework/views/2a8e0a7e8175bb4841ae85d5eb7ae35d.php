<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h1 class="h3 mb-2 text-center">Enter Verification Code</h1>
                    <p class="text-muted text-center mb-1">
                        We sent a code to <strong id="emailMasked"><?php echo e($email ?? ''); ?></strong>
                    </p>
                    <p class="text-muted text-center mb-4 small">
                        The code expires in <span id="expiryTimer">5:00</span>
                    </p>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div><?php echo e($error); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('otp.verify')); ?>" method="POST" id="otpVerifyForm">
                        <?php echo csrf_field(); ?>

                        <input type="hidden" name="email" value="<?php echo e($email); ?>">
                        <input type="hidden" name="purpose" value="<?php echo e($purpose); ?>">

                        <div class="mb-4">
                            <label for="otp" class="form-label fw-semibold">6-Digit Code</label>
                            <input
                                type="text"
                                name="otp"
                                id="otp"
                                class="form-control form-control-lg text-center <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="000000"
                                value="<?php echo e(old('otp')); ?>"
                                required
                                inputmode="numeric"
                                maxlength="6"
                                pattern="[0-9]{6}"
                                title="Enter 6 digits"
                                autocomplete="one-time-code"
                            >
                            <?php $__errorArgs = ['otp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted d-block mt-2">
                                Enter the 6-digit code sent to your email
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                            Verify Code
                        </button>
                    </form>

                    <hr class="my-4">

                    <div class="text-center">
                        <p class="mb-3 small text-muted">Didn't receive the code? Check your spam folder or</p>

                        <button
                            type="button"
                            class="btn btn-outline-secondary btn-sm w-100"
                            id="resendBtn"
                            onclick="resendOtp()"
                        >
                            <span id="resendText">Resend Code</span>
                            <span id="resendTimer" style="display: none;"></span>
                        </button>

                        <p class="mt-3 small text-muted">
                            <a href="<?php echo e(route('otp.send.form')); ?>" class="text-decoration-none">
                                Use a different email
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    #otp {
        font-size: 32px;
        letter-spacing: 12px;
        font-weight: bold;
        border-radius: 8px;
        border: 2px solid #dee2e6;
    }

    #otp:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .form-control-lg {
        padding: 12px 16px;
        font-size: 16px;
    }

    .btn-lg {
        border-radius: 8px;
        padding: 12px 24px;
        font-size: 16px;
    }

    #resendBtn:disabled {
        cursor: not-allowed;
        opacity: 0.6;
    }

    #expiryTimer {
        font-weight: bold;
        color: #dc3545;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const otpInput = document.getElementById('otp');
        if (otpInput) {
            otpInput.focus();
        }

        startExpiryTimer();

        otpInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    });

    function startExpiryTimer() {
        let timeLeft = 300;
        const timerElement = document.getElementById('expiryTimer');

        const interval = setInterval(() => {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;

            if (timeLeft <= 0) {
                clearInterval(interval);
                document.getElementById('otpVerifyForm').innerHTML = `
                    <div class="alert alert-danger">
                        <h5>Code Expired</h5>
                        <p>The verification code has expired. Please request a new code.</p>
                        <a href="<?php echo e(route('otp.send.form')); ?>" class="btn btn-primary btn-sm">Request New Code</a>
                    </div>
                `;
            }
            timeLeft--;
        }, 1000);
    }

    let resendCountdown = 0;

    function resendOtp() {
        if (resendCountdown > 0) {
            return;
        }

        const email = document.querySelector('input[name="email"]').value;
        const purpose = document.querySelector('input[name="purpose"]').value;
        const resendBtn = document.getElementById('resendBtn');
        const resendText = document.getElementById('resendText');
        const resendTimer = document.getElementById('resendTimer');

        resendBtn.disabled = true;
        resendText.textContent = 'Sending...';

        fetch('<?php echo e(route("otp.resend")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({
                email: email,
                purpose: purpose
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const alertEl = document.createElement('div');
                alertEl.className = 'alert alert-success alert-dismissible fade show mt-3';
                alertEl.role = 'alert';
                alertEl.innerHTML = `
                    ${data.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.querySelector('.card-body').insertBefore(alertEl, document.querySelector('form').nextSibling);

                resendCountdown = 60;
                resendTimer.style.display = 'inline';
                resendText.style.display = 'none';
                updateResendTimer();
            } else {
                alert('Error: ' + (data.message || 'Failed to resend OTP'));
                resendBtn.disabled = false;
                resendText.textContent = 'Resend Code';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
            resendBtn.disabled = false;
            resendText.textContent = 'Resend Code';
        });
    }

    function updateResendTimer() {
        const resendBtn = document.getElementById('resendBtn');
        const resendText = document.getElementById('resendText');
        const resendTimer = document.getElementById('resendTimer');

        if (resendCountdown > 0) {
            resendTimer.textContent = `Try again in ${resendCountdown}s`;
            resendCountdown--;
            setTimeout(updateResendTimer, 1000);
        } else {
            resendBtn.disabled = false;
            resendTimer.style.display = 'none';
            resendText.style.display = 'inline';
            resendText.textContent = 'Resend Code';
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/otp/verify.blade.php ENDPATH**/ ?>