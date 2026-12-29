<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Booking Progress -->
            <div class="mb-4">
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar" style="width: 66%;" role="progressbar"></div>
                </div>
                <small class="text-muted d-block mt-2">Step 2 of 3: Enter Booking Details</small>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">Booking Summary</h5>
                    
                    <div class="row text-sm mb-3">
                        <div class="col-6">
                            <small class="text-muted">Check-in</small>
                            <p class="mb-0"><strong><?php echo e($checkIn->format('D, M d, Y')); ?></strong></p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Check-out</small>
                            <p class="mb-0"><strong><?php echo e($checkOut->format('D, M d, Y')); ?></strong></p>
                        </div>
                    </div>

                    <div class="row text-sm mb-3">
                        <div class="col-6">
                            <small class="text-muted">Room Category</small>
                            <p class="mb-0"><strong><?php echo e($roomType->name); ?></strong></p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Quantity</small>
                            <p class="mb-0"><strong><?php echo e($quantity); ?> Room(s)</strong></p>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="row text-sm">
                        <div class="col-6">
                            <small class="text-muted">Nights</small>
                            <p class="mb-0"><strong><?php echo e($nights); ?></strong></p>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Max Guests/Room</small>
                            <p class="mb-0"><strong><?php echo e($roomType->max_occupancy); ?></strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Guest Information</h5>

                    <?php if(isset($errors) && $errors->any()): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6 class="alert-heading">Please correct the errors:</h6>
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('booking.store')); ?>" method="POST" class="needs-validation">
                        <?php echo csrf_field(); ?>

                        <!-- Hidden fields for booking details -->
                        <input type="hidden" name="check_in" value="<?php echo e($checkIn->format('Y-m-d')); ?>">
                        <input type="hidden" name="check_out" value="<?php echo e($checkOut->format('Y-m-d')); ?>">
                        <input type="hidden" name="room_type_id" value="<?php echo e($roomType->id); ?>">
                        <input type="hidden" name="quantity" value="<?php echo e($quantity); ?>">

                        <div class="mb-4">
                            <label for="customer_name" class="form-label fw-semibold">Guest Name *</label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                id="customer_name"
                                name="customer_name"
                                value="<?php echo e(old('customer_name')); ?>"
                                placeholder="Full name of primary guest"
                                required
                            >
                            <?php $__errorArgs = ['customer_name'];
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

                        <div class="mb-4">
                            <label for="customer_email_display" class="form-label fw-semibold">Email Address</label>
                            <input
                                type="email"
                                class="form-control form-control-lg"
                                id="customer_email_display"
                                value="<?php echo e($customerEmail ?? 'Not verified'); ?>"
                                disabled
                            >
                            <small class="form-text text-muted">Verified for this booking — confirmation will be sent here</small>
                        </div>

                        <div class="mb-4">
                            <label for="customer_mobile" class="form-label fw-semibold">Mobile Number *</label>
                            <input
                                type="tel"
                                class="form-control form-control-lg <?php $__errorArgs = ['customer_mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                id="customer_mobile"
                                name="customer_mobile"
                                value="<?php echo e(old('customer_mobile')); ?>"
                                placeholder="+91 9876543210"
                                required
                            >
                            <?php $__errorArgs = ['customer_mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted">Contact number for hotel communication</small>
                        </div>

                        <div class="mb-4">
                            <label for="total_guests" class="form-label fw-semibold">Total Number of Guests *</label>
                            <input 
                                type="number" 
                                class="form-control form-control-lg <?php $__errorArgs = ['total_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                id="total_guests"
                                name="total_guests"
                                value="<?php echo e(old('total_guests', 1)); ?>"
                                min="1"
                                max="<?php echo e($roomType->max_occupancy * $quantity); ?>"
                                placeholder="1"
                                required
                            >
                            <?php $__errorArgs = ['total_guests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted">
                                Maximum <?php echo e($roomType->max_occupancy * $quantity); ?> guests for <?php echo e($quantity); ?> room(s)
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="special_requests" class="form-label fw-semibold">Special Requests (Optional)</label>
                            <textarea 
                                class="form-control <?php $__errorArgs = ['special_requests'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                id="special_requests"
                                name="special_requests"
                                rows="3"
                                placeholder="Any special requirements? (e.g., ground floor, high floor, late checkout)"
                            ><?php echo e(old('special_requests')); ?></textarea>
                            <?php $__errorArgs = ['special_requests'];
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

                        <div class="mb-4">
                            <label for="expected_arrival_time" class="form-label fw-semibold">Expected Arrival Time (Optional)</label>
                            <select 
                                class="form-select form-control-lg <?php $__errorArgs = ['expected_arrival_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                id="expected_arrival_time"
                                name="expected_arrival_time"
                            >
                                <option value="">-- Select arrival window (Optional) --</option>
                                <option value="10 AM – 11 AM" <?php echo e(old('expected_arrival_time') === '10 AM – 11 AM' ? 'selected' : ''); ?>>10 AM – 11 AM (Early arrival - subject to availability)</option>
                                <option value="11 AM – 12 PM" <?php echo e(old('expected_arrival_time') === '11 AM – 12 PM' ? 'selected' : ''); ?>>11 AM – 12 PM</option>
                                <option value="12 PM – 2 PM" <?php echo e(old('expected_arrival_time') === '12 PM – 2 PM' ? 'selected' : ''); ?>>12 PM – 2 PM (Standard check-in starts at 12 PM)</option>
                                <option value="2 PM – 4 PM" <?php echo e(old('expected_arrival_time') === '2 PM – 4 PM' ? 'selected' : ''); ?>>2 PM – 4 PM</option>
                                <option value="4 PM – 6 PM" <?php echo e(old('expected_arrival_time') === '4 PM – 6 PM' ? 'selected' : ''); ?>>4 PM – 6 PM</option>
                                <option value="6 PM – 9 PM" <?php echo e(old('expected_arrival_time') === '6 PM – 9 PM' ? 'selected' : ''); ?>>6 PM – 9 PM</option>
                                <option value="9 PM onwards" <?php echo e(old('expected_arrival_time') === '9 PM onwards' ? 'selected' : ''); ?>>9 PM onwards (Late arrival)</option>
                                <option value="Not sure yet" <?php echo e(old('expected_arrival_time') === 'Not sure yet' ? 'selected' : ''); ?>>Not sure yet</option>
                            </select>
                            <?php $__errorArgs = ['expected_arrival_time'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted">
                                Standard check-in is 12:00 PM. Informing your expected arrival time helps our front desk prepare your room. Note: Selecting an arrival time does not guarantee early check-in.
                            </small>
                        </div>

                        <hr class="my-4">

                        <!-- Price Summary -->
                        <div class="bg-light p-3 rounded mb-4">
                            <h6 class="mb-2">Price Breakdown</h6>
                            <div class="row text-sm mb-2">
                                <div class="col-6">
                                    ₹<?php echo e(number_format($pricePerNight, 0)); ?>/night × <?php echo e($nights); ?> night<?php echo e($nights > 1 ? 's' : ''); ?> × <?php echo e($quantity); ?> room<?php echo e($quantity > 1 ? 's' : ''); ?>

                                </div>
                                <div class="col-6 text-end">₹<?php echo e(number_format($subtotal, 2)); ?></div>
                            </div>
                            <div class="row text-sm mb-2">
                                <div class="col-6">GST (12%)</div>
                                <div class="col-6 text-end">₹<?php echo e(number_format($tax, 2)); ?></div>
                            </div>
                            <div class="row fw-bold text-lg pt-2 border-top">
                                <div class="col-6">Total Amount</div>
                                <div class="col-6 text-end text-primary">₹<?php echo e(number_format($grandTotal, 2)); ?></div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input 
                                class="form-check-input" 
                                type="checkbox" 
                                id="termsCheck"
                                required
                            >
                            <label class="form-check-label" for="termsCheck">
                                I agree to the 
                                <a href="<?php echo e(route('terms')); ?>" target="_blank" class="text-decoration-none">Terms & Conditions</a> and 
                                <a href="<?php echo e(route('cancellation')); ?>" target="_blank" class="text-decoration-none">Cancellation Policy</a>
                            </label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                                <i class="fas fa-arrow-right"></i> Continue to Payment
                            </button>
                            <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-outline-secondary">
                                Back to Search
                            </a>
                        </div>
                    </form>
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
    
    .form-control-lg {
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 16px;
        border: 1px solid #dee2e6;
    }
    
    .form-control-lg:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .btn-lg {
        border-radius: 8px;
        padding: 12px 24px;
        font-size: 16px;
    }

    .text-sm {
        font-size: 0.875rem;
    }

    .text-lg {
        font-size: 1.1rem;
    }
</style>

<script>
function number_format(number, decimals = 0) {
    return Number(number).toLocaleString('en-IN', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/booking/form.blade.php ENDPATH**/ ?>