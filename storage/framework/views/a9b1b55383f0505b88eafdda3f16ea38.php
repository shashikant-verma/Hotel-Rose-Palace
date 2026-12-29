<?php $__env->startSection('title', 'House Rules & Information — Hotel Rose Palace Surat'); ?>
<?php $__env->startSection('meta_description', 'Review the house rules, guest eligibility requirements, food arrangements, accessibility, and property policies for Hotel Rose Palace Surat.'); ?>

<?php $__env->startSection('content'); ?>


<div style="background-color: var(--hrp-tint); border-bottom: 1px solid var(--hrp-border); padding: 14px 0;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb m-0" style="font-size: 13px;">
                <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--hrp-burgundy); font-weight: 600;">House Rules & Information</li>
            </ol>
        </nav>
    </div>
</div>


<section style="background-color: var(--hrp-canvas); padding: 50px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                
                <?php if (isset($component)) { $__componentOriginal52208d69eed6d4bf2a2c82ea73900b9f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal52208d69eed6d4bf2a2c82ea73900b9f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.house-rules','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('house-rules'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal52208d69eed6d4bf2a2c82ea73900b9f)): ?>
<?php $attributes = $__attributesOriginal52208d69eed6d4bf2a2c82ea73900b9f; ?>
<?php unset($__attributesOriginal52208d69eed6d4bf2a2c82ea73900b9f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal52208d69eed6d4bf2a2c82ea73900b9f)): ?>
<?php $component = $__componentOriginal52208d69eed6d4bf2a2c82ea73900b9f; ?>
<?php unset($__componentOriginal52208d69eed6d4bf2a2c82ea73900b9f); ?>
<?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/pages/house-rules.blade.php ENDPATH**/ ?>