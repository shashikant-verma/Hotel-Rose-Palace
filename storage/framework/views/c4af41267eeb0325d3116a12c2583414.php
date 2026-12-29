<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h1 class="h3 mb-4 text-center">Verify Your Email</h1>
                    <p class="text-muted text-center mb-4">
                        We'll send you a verification code to confirm your email address
                    </p>

                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger" role="alert">
                            <h4 class="alert-heading">Error</h4>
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

                    <form action="<?php echo e(route('otp.send')); ?>" method="POST" id="otpSendForm">
                        <?php echo csrf_field(); ?>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control form-control-lg <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                placeholder="your.email@example.com"
                                value="<?php echo e(old('email')); ?>"
                                required
                                autocomplete="email"
                            >
                            <?php $__errorArgs = ['email'];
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
                                Enter the email address you'll use for booking
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="purpose" class="form-label fw-semibold">I want to:</label>
                            <select name="purpose" id="purpose" class="form-select form-select-lg <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">Select an option</option>
                                <option value="booking" <?php if(old('purpose', request('purpose')) === 'booking'): echo 'selected'; endif; ?>>
                                    Book a room
                                </option>
                                <option value="manage_bookings" <?php if(old('purpose', request('purpose')) === 'manage_bookings'): echo 'selected'; endif; ?>>
                                    Manage my bookings
                                </option>
                            </select>
                            <?php $__errorArgs = ['purpose'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-semibold">
                            Send Verification Code
                        </button>
                    </form>

                    <hr class="my-4">

                    <p class="text-center text-muted small">
                        By continuing, you agree to our
                        <a href="<?php echo e(route('terms')); ?>" class="text-decoration-none">Terms of Service</a> and
                        <a href="<?php echo e(route('privacy')); ?>" class="text-decoration-none">Privacy Policy</a>
                    </p>
                </div>
            </div>

            <div class="mt-3 text-center">
                <small class="text-muted">
                    Already have a code?
                    <a href="<?php echo e(route('otp.verify.form')); ?>" class="text-decoration-none">Enter code</a>
                </small>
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

    .form-control-lg, .form-select-lg {
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 16px;
        border: 1px solid #dee2e6;
    }

    .form-control-lg:focus, .form-select-lg:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    .btn-lg {
        border-radius: 8px;
        padding: 12px 24px;
        font-size: 16px;
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/otp/send-request.blade.php ENDPATH**/ ?>