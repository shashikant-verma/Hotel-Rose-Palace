

<?php $__env->startSection('title', 'Gallery Management'); ?>
<?php $__env->startSection('page-title', 'Gallery Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="table-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <h5 class="mb-0"><i class="fas fa-images me-2"></i> Gallery Images</h5>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- Category Button (on the left side of Upload Images) -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" id="categoryFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border: 1px solid var(--color-border-subtle); background: var(--color-champagne); color: var(--color-charcoal-deep); font-weight: 500;">
                    <i class="fas fa-tags" style="color: var(--color-burgundy-rose);"></i>
                    <span>Category: <strong><?php echo e(request('category') && request('category') !== 'all' ? ucfirst(request('category')) : 'All'); ?></strong></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="categoryFilterDropdown" style="min-width: 210px; border: 1px solid var(--color-border-subtle); background: var(--color-champagne);">
                    <li>
                        <h6 class="dropdown-header text-uppercase" style="font-size: 11px; letter-spacing: 0.5px; color: var(--color-burgundy-rose); font-weight: 700;">Filter by Category</h6>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex justify-content-between align-items-center py-2 <?php echo e(!request('category') || request('category') === 'all' ? 'active' : ''); ?>" href="<?php echo e(route('admin.gallery.index')); ?>">
                            <span><i class="fas fa-th-large me-2 text-muted"></i> All Categories</span>
                            <span class="badge rounded-pill <?php echo e(!request('category') || request('category') === 'all' ? 'bg-light text-dark' : 'bg-secondary'); ?>"><?php echo e($totalCount ?? $images->total()); ?></span>
                        </a>
                    </li>
                    <li><hr class="dropdown-divider my-1" style="border-color: var(--color-border-subtle);"></li>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a class="dropdown-item d-flex justify-content-between align-items-center py-2 <?php echo e(request('category') === $cat ? 'active' : ''); ?>" href="<?php echo e(route('admin.gallery.index', ['category' => $cat])); ?>">
                                <span><i class="fas fa-tag me-2 text-muted"></i> <?php echo e(ucfirst($cat)); ?></span>
                                <?php if(isset($counts[$cat])): ?>
                                    <span class="badge rounded-pill <?php echo e(request('category') === $cat ? 'bg-light text-dark' : 'bg-light text-dark border'); ?>"><?php echo e($counts[$cat]); ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>

            <!-- Upload Images Button -->
            <a href="<?php echo e(route('admin.gallery.create')); ?>" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="fas fa-upload"></i>
                <span>Upload Images</span>
            </a>
        </div>
    </div>

    <!-- Category Quick Filter Pills -->
    <div class="d-flex align-items-center gap-2 flex-wrap pt-3 mt-3 border-top" style="border-color: var(--color-border-subtle) !important;">
        <span class="text-muted small fw-semibold me-1"><i class="fas fa-filter me-1"></i> Filter:</span>
        <a href="<?php echo e(route('admin.gallery.index')); ?>" class="btn btn-sm <?php echo e(!request('category') || request('category') === 'all' ? 'btn-primary' : 'btn-outline-secondary'); ?>" style="border-radius: 20px; padding: 4px 14px; font-size: 13px;">
            All <span class="badge <?php echo e(!request('category') || request('category') === 'all' ? 'bg-white text-dark' : 'bg-secondary'); ?> ms-1" style="font-size: 10px;"><?php echo e($totalCount ?? $images->total()); ?></span>
        </a>
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin.gallery.index', ['category' => $cat])); ?>" class="btn btn-sm <?php echo e(request('category') === $cat ? 'btn-primary' : 'btn-outline-secondary'); ?>" style="border-radius: 20px; padding: 4px 14px; font-size: 13px;">
                <?php echo e(ucfirst($cat)); ?> 
                <?php if(isset($counts[$cat])): ?>
                    <span class="badge <?php echo e(request('category') === $cat ? 'bg-white text-dark' : 'bg-secondary'); ?> ms-1" style="font-size: 10px;"><?php echo e($counts[$cat]); ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<?php if($images->count() > 0): ?>
    <!-- Bulk Actions Form -->
    <form method="POST" id="bulk-form">
        <?php echo csrf_field(); ?>
        <div class="table-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <input type="checkbox" id="select-all" class="form-check-input me-2">
                    <label for="select-all">Select All</label>
                </div>
                <button type="button" class="btn btn-danger btn-sm" onclick="bulkDelete()">
                    <i class="fas fa-trash me-2"></i> Delete Selected
                </button>
            </div>

            <!-- Image Grid -->
            <div class="row g-3">
                <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-3 col-sm-4 col-6">
                        <div class="card image-card">
                            <div class="image-wrapper">
                                <img src="<?php echo e($image->image_url ? asset(ltrim($image->image_url, '/')) : Storage::url($image->image_path)); ?>" class="card-img-top" alt="<?php echo e($image->alt_text); ?>" style="height: 160px; object-fit: cover;">
                                <div class="image-overlay">
                                    <input 
                                        type="checkbox" 
                                        class="form-check-input image-checkbox" 
                                        name="image_ids[]" 
                                        value="<?php echo e($image->id); ?>"
                                    >
                                </div>
                            </div>
                            <div class="card-body p-2">
                                <?php if($image->title): ?>
                                    <h6 class="card-title mb-1" style="font-size: 14px;"><?php echo e(Str::limit($image->title, 20)); ?></h6>
                                <?php endif; ?>
                                <?php if($image->category): ?>
                                    <span class="badge bg-info badge-sm"><?php echo e($image->category); ?></span>
                                <?php endif; ?>
                                <span class="badge bg-<?php echo e($image->is_active ? 'success' : 'secondary'); ?> badge-sm">
                                    <?php echo e($image->is_active ? 'Active' : 'Inactive'); ?>

                                </span>
                                <div class="mt-2 d-flex gap-1">
                                    <a href="<?php echo e(route('admin.gallery.edit', $image)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('admin.gallery.toggle-status', $image)); ?>" method="POST" style="display: inline;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PATCH'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-<?php echo e($image->is_active ? 'warning' : 'success'); ?>">
                                            <i class="fas fa-<?php echo e($image->is_active ? 'eye-slash' : 'eye'); ?>"></i>
                                        </button>
                                    </form>
                                    <form action="<?php echo e(route('admin.gallery.destroy', $image)); ?>" method="POST" style="display: inline;" onsubmit="return confirm('Delete this image?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </form>

    <!-- Pagination -->
    <div class="mt-4">
        <?php echo e($images->links()); ?>

    </div>
<?php else: ?>
    <div class="table-card">
        <div class="text-center py-5 text-muted">
            <i class="fas fa-images fa-3x mb-3" style="color: var(--color-border-subtle);"></i>
            <?php if(request('category')): ?>
                <h5 class="text-dark">No images found in "<?php echo e(ucfirst(request('category'))); ?>"</h5>
                <p class="text-muted">There are no photos assigned to this category yet.</p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="<?php echo e(route('admin.gallery.index')); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> View All Categories
                    </a>
                    <a href="<?php echo e(route('admin.gallery.create', ['category' => request('category')])); ?>" class="btn btn-primary">
                        <i class="fas fa-upload me-2"></i> Upload to <?php echo e(ucfirst(request('category'))); ?>

                    </a>
                </div>
            <?php else: ?>
                <p>No images in gallery yet</p>
                <a href="<?php echo e(route('admin.gallery.create')); ?>" class="btn btn-primary mt-3">
                    <i class="fas fa-upload me-2"></i> Upload First Images
                </a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<style>
.image-card {
    transition: transform 0.2s;
}

.image-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.image-wrapper {
    position: relative;
    padding-top: 75%; /* 4:3 aspect ratio */
    overflow: hidden;
}

.image-wrapper img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.image-overlay {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.image-overlay .form-check-input {
    width: 20px;
    height: 20px;
    cursor: pointer;
}

.badge-sm {
    font-size: 10px;
    padding: 3px 6px;
}
</style>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Select all checkboxes
document.getElementById('select-all')?.addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.image-checkbox');
    checkboxes.forEach(cb => cb.checked = this.checked);
});

// Bulk delete
function bulkDelete() {
    const checkboxes = document.querySelectorAll('.image-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Please select at least one image');
        return false;
    }

    if (confirm(`Are you sure you want to delete ${checkboxes.length} image(s)? This cannot be undone.`)) {
        const form = document.getElementById('bulk-form');
        form.action = '<?php echo e(route("admin.gallery.bulk-delete")); ?>';
        form.submit();
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/admin/gallery/index.blade.php ENDPATH**/ ?>