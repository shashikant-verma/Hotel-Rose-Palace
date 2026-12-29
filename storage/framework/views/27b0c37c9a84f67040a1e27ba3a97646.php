<?php $__env->startSection('title', 'Rooms & Suites — Hotel Rose Palace | Luxury Accommodation Surat'); ?>
<?php $__env->startSection('meta_description', 'Explore luxury rooms and suites at Hotel Rose Palace Surat. Deluxe rooms, twin executive rooms, and royal suites with pure comfort, free high-speed Wi-Fi, and 24/7 service.'); ?>

<?php $__env->startSection('content'); ?>


<section class="text-center" style="background: linear-gradient(180deg, rgba(110,44,58,0.4) 0%, rgba(46,31,34,0.85) 100%), url('<?php echo e(asset('images/hotel/hero-hd-2.jpg')); ?>') center/cover no-repeat; padding: 100px 20px 80px; position: relative;">
    <div class="container position-relative" style="z-index: 2;">
        <span style="color: var(--hrp-gold-light); font-family: var(--font-ui); font-size: 13px; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; display: block; margin-bottom: 12px;">
            ✦ Bespoke Living Spaces ✦
        </span>
        <h1 style="color: var(--hrp-surface); font-size: 46px; margin-bottom: 16px;">Rooms & Royal Suites</h1>
        <p style="color: var(--hrp-tint); font-size: 18px; max-width: 680px; margin: 0 auto 24px; line-height: 1.6;">
            A sanctuary of tranquility and refined taste in Vesu, Surat. Designed for restful nights, productive business days, and family comforts.
        </p>
        <div class="d-inline-flex align-items-center gap-2" style="background: rgba(247,241,232,0.15); backdrop-filter: blur(10px); padding: 6px 16px; border-radius: 30px; border: 1px solid rgba(247,241,232,0.3); font-size: 13px; color: var(--hrp-surface);">
            <a href="<?php echo e(route('home')); ?>" style="color: var(--hrp-surface);">Home</a>
            <i class="fas fa-chevron-right" style="font-size: 10px; color: var(--hrp-gold);"></i>
            <span>Accommodations</span>
        </div>
    </div>
</section>


<div style="background: var(--hrp-tint); border-bottom: 1px solid var(--hrp-border); padding: 16px 0; position: sticky; top: 72px; z-index: 100;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            
            
            <div class="d-flex flex-wrap align-items-center gap-2" id="roomCategoryFilters">
                <button class="hrp-menu-tab-btn active" data-filter="all" onclick="filterRoomCards('all', this)">All Accommodations</button>
                <?php $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="hrp-menu-tab-btn" data-filter="<?php echo e($filterType->slug); ?>" onclick="filterRoomCards('<?php echo e($filterType->slug); ?>', this)">
                        <?php echo e($filterType->name); ?>

                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="button" class="btn btn-outline-secondary btn-sm ms-md-2" onclick="clearAllRoomFilters()">
                    <i class="fas fa-rotate-left me-1"></i> Clear Filters
                </button>
            </div>

            
            <div class="d-flex align-items-center gap-2">
                <label for="priceSortSelect" style="font-size: 13px; font-weight: 600; color: var(--hrp-plum); white-space: nowrap;">Sort by:</label>
                <select id="priceSortSelect" class="hrp-field-input" style="padding: 6px 12px; font-size: 13px; width: auto; cursor: pointer;" onchange="sortRoomCards(this.value)">
                    <option value="recommended">Featured / Recommended</option>
                    <option value="low-to-high">Price: Low to High</option>
                    <option value="high-to-low">Price: High to Low</option>
                </select>
                <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary btn-sm d-none d-md-inline-flex" style="padding: 7px 16px; text-decoration: none;">
                    <i class="fas fa-calculator"></i> Check Rates
                </a>
            </div>

        </div>
    </div>
</div>


<section style="background-color: var(--hrp-canvas); padding: 50px 0;">
    <div class="container">

        <div class="row g-4" id="roomsContainer">
            <?php $__empty_1 = true; $__currentLoopData = $roomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $photos = $roomType->getGalleryPhotos();
                $photoCount = count($photos);
                $basePrice = (float) $roomType->base_price;
                $gst12 = round($basePrice * 0.12, 2);
                $totalIndicative = $basePrice + $gst12;
                $physicalCount = $roomType->rooms ? $roomType->rooms->count() : 0;
            ?>
            <div class="col-lg-6 room-card-item" data-category="<?php echo e($roomType->slug); ?>" data-price="<?php echo e($basePrice); ?>">
                <div class="card p-0 overflow-hidden shadow-sm h-100" style="border: 1px solid var(--hrp-border); border-radius: 12px; background: #fff; display: flex; flex-direction: column;">
                    
                    
                    <div class="hrp-room-gallery-wrap position-relative overflow-hidden" id="gallery-wrap-<?php echo e($roomType->id); ?>" data-room-id="<?php echo e($roomType->id); ?>" data-total-slides="<?php echo e($photoCount); ?>">
                        
                        
                        <div class="position-relative overflow-hidden" style="aspect-ratio: 16 / 10; background: #2E1F22;">
                            <?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIdx => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="hrp-room-slide position-absolute inset-0 w-100 h-100 <?php echo e($pIdx === 0 ? 'active' : ''); ?>" 
                                     id="slide-<?php echo e($roomType->id); ?>-<?php echo e($pIdx); ?>"
                                     data-index="<?php echo e($pIdx); ?>"
                                     style="opacity: <?php echo e($pIdx === 0 ? '1' : '0'); ?>; transition: opacity 0.35s ease; z-index: <?php echo e($pIdx === 0 ? '2' : '1'); ?>;">
                                    <img src="<?php echo e($photo['url']); ?>" 
                                         alt="<?php echo e($photo['title']); ?>" 
                                         class="w-100 h-100 hrp-room-img hrp-gallery-img-<?php echo e($roomType->id); ?>" 
                                         data-full="<?php echo e($photo['url']); ?>"
                                         style="object-fit: cover; object-position: center; cursor: pointer;" 
                                         loading="<?php echo e($pIdx === 0 ? 'eager' : 'lazy'); ?>"
                                         onclick="openLightbox('<?php echo e($photo['url']); ?>', '.hrp-gallery-img-<?php echo e($roomType->id); ?>')">
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            
                            <div class="position-absolute top-0 start-0 m-3 d-flex gap-2" style="z-index: 5; pointer-events: none;">
                                <span class="badge shadow-sm" style="background: rgba(110,44,58,0.92); color: #F7F1E8; padding: 6px 12px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <?php echo e($roomType->name); ?>

                                </span>
                            </div>
                            <div class="position-absolute top-0 end-0 m-3" style="z-index: 5; pointer-events: none;">
                                <span class="badge shadow-sm" style="background: rgba(46,31,34,0.85); color: #F7F1E8; border: 1px solid rgba(184,138,68,0.4); padding: 5px 11px; font-size: 11px;">
                                    <i class="fas fa-camera text-gold me-1"></i> <span id="counter-<?php echo e($roomType->id); ?>">1</span> / <?php echo e($photoCount); ?>

                                </span>
                            </div>

                            
                            <?php if($photoCount > 1): ?>
                                <button type="button" 
                                        class="hrp-carousel-arrow hrp-carousel-prev" 
                                        onclick="prevRoomSlide(<?php echo e($roomType->id); ?>, <?php echo e($photoCount); ?>)" 
                                        aria-label="Previous Photo" 
                                        title="Previous Photo">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <button type="button" 
                                        class="hrp-carousel-arrow hrp-carousel-next" 
                                        onclick="nextRoomSlide(<?php echo e($roomType->id); ?>, <?php echo e($photoCount); ?>)" 
                                        aria-label="Next Photo" 
                                        title="Next Photo">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            <?php endif; ?>

                            
                            <button type="button" 
                                    class="hrp-fullscreen-btn" 
                                    onclick="openActiveSlideLightbox(<?php echo e($roomType->id); ?>)" 
                                    aria-label="View Fullscreen" 
                                    title="View Fullscreen">
                                <i class="fas fa-expand"></i>
                            </button>

                            
                            <div class="position-absolute bottom-0 end-0 m-3 shadow-sm" style="background: rgba(46,31,34,0.92); backdrop-filter: blur(8px); padding: 8px 16px; border-radius: 8px; border: 1px solid var(--hrp-gold); text-align: right; z-index: 5;">
                                <span style="font-size: 10px; color: var(--hrp-tint); text-transform: uppercase; display: block; letter-spacing: 0.5px;">Starting From</span>
                                <span style="font-size: 22px; font-weight: 700; color: var(--hrp-gold-light); line-height: 1;">₹<?php echo e(number_format($basePrice, 0)); ?></span>
                                <span style="font-size: 11px; color: var(--hrp-surface);">/ night</span>
                            </div>
                        </div>

                        
                        <div class="hrp-thumbnails-strip p-2 d-flex gap-2 overflow-auto" id="thumbs-<?php echo e($roomType->id); ?>" style="background: var(--hrp-tint); border-top: 1px solid var(--hrp-border);">
                            <?php $__currentLoopData = $photos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIdx => $photo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="<?php echo e($photo['url']); ?>" 
                                     alt="Thumbnail <?php echo e($pIdx + 1); ?>" 
                                     class="hrp-card-thumb <?php echo e($pIdx === 0 ? 'active' : ''); ?>" 
                                     id="thumb-<?php echo e($roomType->id); ?>-<?php echo e($pIdx); ?>"
                                     onclick="setRoomSlide(<?php echo e($roomType->id); ?>, <?php echo e($pIdx); ?>, <?php echo e($photoCount); ?>)"
                                     title="<?php echo e($photo['title']); ?>"
                                     style="width: 58px; height: 42px; object-fit: cover; border-radius: 4px; cursor: pointer; flex-shrink: 0; border: 2px solid <?php echo e($pIdx === 0 ? 'var(--hrp-gold)' : 'transparent'); ?>; opacity: <?php echo e($pIdx === 0 ? '1' : '0.65'); ?>; transition: all 0.2s ease;"
                                     loading="lazy">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h3 style="font-size: 22px; color: var(--hrp-plum); margin: 0;">
                                <a href="<?php echo e(route('room-detail', $roomType->slug)); ?>" style="color: inherit; text-decoration: none;">
                                    <?php echo e($roomType->name); ?>

                                </a>
                            </h3>
                        </div>

                        
                        <div class="d-flex flex-wrap gap-2 mb-3 pb-2" style="border-bottom: 1px solid var(--hrp-border); font-size: 12px; color: var(--hrp-mauve);">
                            <span class="badge bg-light text-dark border"><i class="fas fa-user-friends text-gold me-1"></i> Up to <?php echo e($roomType->max_occupancy); ?> Guests</span>
                            <?php if(!empty($roomType->bed_type)): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-bed text-gold me-1"></i> <?php echo e($roomType->bed_type); ?></span>
                            <?php endif; ?>
                            <?php if($roomType->size_sqft > 0): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-vector-square text-gold me-1"></i> <?php echo e($roomType->size_sqft); ?> sq.ft</span>
                            <?php endif; ?>
                            <?php if(!empty($roomType->view_type)): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-eye text-gold me-1"></i> <?php echo e($roomType->view_type); ?></span>
                            <?php endif; ?>
                            <?php if($roomType->bedroom_count > 0): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-door-open text-gold me-1"></i> <?php echo e($roomType->bedroom_count); ?> <?php echo e(Str::plural('Bed', $roomType->bedroom_count)); ?></span>
                            <?php endif; ?>
                            <?php if($roomType->bathroom_count > 0): ?>
                                <span class="badge bg-light text-dark border"><i class="fas fa-bath text-gold me-1"></i> <?php echo e($roomType->bathroom_count); ?> <?php echo e(Str::plural('Bath', $roomType->bathroom_count)); ?></span>
                            <?php endif; ?>
                        </div>

                        
                        <p style="font-size: 14px; color: var(--hrp-mauve); line-height: 1.7; margin-bottom: 16px; flex-grow: 1;">
                            <?php echo e($roomType->description); ?>

                        </p>

                        
                        <?php if($roomType->amenities && $roomType->amenities->count() > 0): ?>
                        <div class="row g-2 mb-3" style="font-size: 12px; color: var(--hrp-plum);">
                            <?php $__currentLoopData = $roomType->amenities->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-6 d-flex align-items-center gap-2">
                                <i class="fas fa-check-circle text-gold" style="font-size: 11px;"></i>
                                <span><?php echo e($amenity->name); ?></span>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>

                        
                        <div class="p-2 mb-3 rounded text-start" style="background-color: var(--hrp-tint); border: 1px solid var(--hrp-border); font-size: 11.5px;">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Base Tariff:</span>
                                <span class="fw-semibold">₹<?php echo e(number_format($basePrice, 2)); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">GST (12%):</span>
                                <span class="fw-semibold">₹<?php echo e(number_format($gst12, 2)); ?></span>
                            </div>
                            <div class="d-flex justify-content-between pt-1 border-top" style="border-color: var(--hrp-border) !important;">
                                <span class="fw-bold" style="color: var(--hrp-plum);">Total Indicative:</span>
                                <span class="fw-bold text-gold">₹<?php echo e(number_format($totalIndicative, 2)); ?></span>
                            </div>
                            <div class="text-muted text-center mt-1" style="font-size: 10px;">
                                Per room, per night. Instant confirmation via Razorpay.
                            </div>
                        </div>

                        
                        <div class="d-flex align-items-center justify-content-between p-2 mb-3 rounded" style="background: rgba(110,44,58,0.05); border: 1px dashed var(--hrp-border);">
                            <span style="font-size: 12px; color: var(--hrp-burgundy); font-weight: 600;">
                                <i class="fas fa-door-open me-1"></i> <?php echo e($physicalCount); ?> Physical Rooms in Inventory
                            </span>
                            <span class="badge" style="background: var(--hrp-burgundy); color: #fff; font-size: 11px;">
                                <?php echo e($roomType->slug === 'deluxe-family-room' ? 'Rooms 101–105' : 'Rooms 106–115'); ?>

                            </span>
                        </div>

                        
                        <div class="d-flex gap-2 flex-wrap pt-3 mt-auto" style="border-top: 1px solid var(--hrp-border);">
                            <button type="button" 
                                    class="btn flex-grow-1 text-white" 
                                    style="background-color: var(--hrp-burgundy); border: none;"
                                    onclick="focusPhysicalRooms('<?php echo e($roomType->slug); ?>')"
                                    title="View Individual Physical Rooms">
                                <i class="fas fa-th-large me-1"></i> View Rooms (<?php echo e($physicalCount); ?>)
                            </button>
                            <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary" style="text-decoration: none;">
                                <i class="fas fa-calendar-check me-1"></i> Book Now
                            </a>
                            <a href="<?php echo e(route('room-detail', $roomType->slug)); ?>" class="btn btn-secondary" style="text-decoration: none;">
                                <i class="fas fa-info-circle me-1"></i> Details
                            </a>
                            <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', config('hotel.contact.whatsapp_number', '918799129929'))); ?>?text=<?php echo e(urlencode('Hello Hotel Rose Palace! I would like to inquire about booking the ' . $roomType->name)); ?>" target="_blank" class="btn btn-whatsapp" aria-label="Ask on WhatsApp" title="Ask on WhatsApp">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>

                    </div>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <p class="text-muted">No rooms currently available in the catalogue.</p>
            </div>
            <?php endif; ?>
        </div>

    </div>
</section>


<section id="physical-rooms-section" style="background-color: var(--hrp-surface); padding: 60px 0; border-top: 1px solid var(--hrp-border);">
    <div class="container">
        
        
        <div class="text-center mb-4">
            <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-size: 12px; font-weight: 700; letter-spacing: 2.5px; text-transform: uppercase;">
                ✦ Verified Physical Inventory ✦
            </span>
            <h2 style="color: var(--hrp-plum); font-size: 34px; margin-top: 6px; margin-bottom: 10px;">
                Individual Physical Rooms (15 Rooms)
            </h2>
            <p style="color: var(--hrp-mauve); font-size: 15px; max-width: 720px; margin: 0 auto 24px; line-height: 1.6;">
                Hotel Rose Palace operates 15 physical rooms across two distinguished categories. Browse authentic photography for each room below.
            </p>

            
            <div class="d-inline-flex flex-wrap justify-content-center gap-2 p-1 rounded-pill" style="background: var(--hrp-tint); border: 1px solid var(--hrp-border);" id="physicalRoomFilterGroup">
                <button type="button" class="btn btn-sm rounded-pill px-3 hrp-phys-tab active" data-filter="all" onclick="filterPhysicalRooms('all', this)" style="font-weight: 600; font-size: 13px;">
                    All Rooms (15)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 hrp-phys-tab" data-filter="deluxe-family-room" onclick="filterPhysicalRooms('deluxe-family-room', this)" style="font-weight: 600; font-size: 13px;">
                    Deluxe Family (Rooms 101–105)
                </button>
                <button type="button" class="btn btn-sm rounded-pill px-3 hrp-phys-tab" data-filter="executive-room" onclick="filterPhysicalRooms('executive-room', this)" style="font-weight: 600; font-size: 13px;">
                    Executive Rooms (Rooms 106–115)
                </button>
            </div>
        </div>

        
        <?php
            $allPhysicalRooms = $roomTypes->flatMap->rooms->sortBy('room_number');
        ?>

        <div class="row g-4" id="physicalRoomsContainer">
            <?php $__currentLoopData = $allPhysicalRooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pRoom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $parentType = $pRoom->roomType;
                $isDeluxe = $parentType && ($parentType->slug === 'deluxe-family-room');
                $catSlug = $parentType ? $parentType->slug : ($isDeluxe ? 'deluxe-family-room' : 'executive-room');
                $price = (float) ($pRoom->current_price ?: ($parentType ? $parentType->base_price : ($isDeluxe ? 1200 : 1100)));
                $gst = round($price * 0.12, 2);
                $imgPath = $pRoom->image_path ?: ($isDeluxe ? 'images/rooms/deluxe.jpg' : 'images/rooms/executive.jpg');
                $imgUrl = asset($imgPath);
            ?>
            <div class="col-lg-4 col-md-6 col-12 physical-room-card" data-category="<?php echo e($catSlug); ?>">
                <div class="card p-0 overflow-hidden shadow-sm h-100" style="border: 1px solid var(--hrp-border); border-radius: 10px; background: #fff;">
                    
                    
                    <div class="position-relative overflow-hidden" style="aspect-ratio: 16 / 11; background: #2E1F22;">
                        <img src="<?php echo e($imgUrl); ?>" 
                             alt="Hotel Rose Palace Room <?php echo e($pRoom->room_number); ?>" 
                             class="w-100 h-100 hrp-phys-img" 
                             style="object-fit: cover; cursor: pointer; transition: transform 0.3s ease;"
                             loading="lazy"
                             onclick="openLightbox('<?php echo e($imgUrl); ?>', '.hrp-phys-img')">

                        
                        <div class="position-absolute top-0 start-0 m-3" style="z-index: 2;">
                            <span class="badge shadow-sm" style="background: rgba(110,44,58,0.92); color: #F7F1E8; padding: 6px 12px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;">
                                Room <?php echo e($pRoom->room_number); ?>

                            </span>
                        </div>

                        
                        <button type="button" 
                                class="hrp-fullscreen-btn" 
                                onclick="openLightbox('<?php echo e($imgUrl); ?>', '.hrp-phys-img')" 
                                aria-label="Inspect Room Photo" 
                                title="Inspect Room Photo">
                            <i class="fas fa-expand"></i>
                        </button>
                    </div>

                    
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div>
                                <span class="badge" style="background: rgba(184,138,68,0.15); color: #B88A44; border: 1px solid rgba(184,138,68,0.3); font-size: 11px;">
                                    <?php echo e($parentType ? $parentType->name : ($isDeluxe ? 'Deluxe Family Room' : 'Executive Room')); ?>

                                </span>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 11px;">
                                <i class="fas fa-check-circle me-1"></i> Ready for Guests
                            </span>
                        </div>

                        <h4 style="font-size: 18px; color: var(--hrp-plum); margin: 4px 0 8px;">
                            Room <?php echo e($pRoom->room_number); ?> — <?php echo e($isDeluxe ? 'Family Sanctuary' : 'Executive Space'); ?>

                        </h4>

                        <div class="d-flex flex-wrap gap-2 mb-3" style="font-size: 11.5px; color: var(--hrp-mauve);">
                            <span class="badge bg-light text-dark border"><i class="fas fa-user-friends text-gold me-1"></i> Up to 3 Guests</span>
                            <span class="badge bg-light text-dark border"><i class="fas fa-bed text-gold me-1"></i> <?php echo e($isDeluxe ? 'King Bed' : 'Twin Beds'); ?></span>
                            <span class="badge bg-light text-dark border"><i class="fas fa-eye text-gold me-1"></i> City View</span>
                            <span class="badge bg-light text-dark border"><i class="fas fa-wifi text-gold me-1"></i> Free Wi-Fi</span>
                        </div>

                        
                        <div class="d-flex justify-content-between align-items-center pt-2 mt-auto" style="border-top: 1px solid var(--hrp-border);">
                            <div>
                                <div style="font-size: 11px; color: var(--hrp-mauve); text-transform: uppercase;">Per Night</div>
                                <div style="font-size: 20px; font-weight: 700; color: var(--hrp-burgundy); line-height: 1;">
                                    ₹<?php echo e(number_format($price, 0)); ?>

                                    <small style="font-size: 10px; font-weight: normal; color: var(--hrp-mauve);">+ 12% GST</small>
                                </div>
                            </div>
                            <div class="d-flex gap-1">
                                <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary btn-sm px-3" style="text-decoration: none;">
                                    <i class="fas fa-calendar-check me-1"></i> Book
                                </a>
                                <?php if($parentType): ?>
                                <a href="<?php echo e(route('room-detail', $parentType->slug)); ?>" class="btn btn-outline-secondary btn-sm" title="View Category">
                                    <i class="fas fa-info-circle"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
</section>


<section class="hrp-section-divider" style="background-color: var(--hrp-surface); padding: 50px 0;">
    <div class="container text-center">
        <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 12px; letter-spacing: 2px; text-transform: uppercase;">✦ The Rose Palace Guarantee ✦</span>
        <h3 style="color: var(--hrp-plum); margin: 6px 0 28px;">Standard with Every Reservation</h3>

        <div class="row g-3 justify-content-center">
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 text-center h-100">
                    <i class="fas fa-wifi text-gold fs-3 mb-2"></i>
                    <h6 style="color: var(--hrp-plum); margin-bottom: 4px;">High-Speed Wi-Fi</h6>
                    <p style="font-size: 12px; color: var(--hrp-mauve); margin: 0;">Dedicated Wi-Fi connection throughout the property.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 text-center h-100">
                    <i class="fas fa-snowflake text-gold fs-3 mb-2"></i>
                    <h6 style="color: var(--hrp-plum); margin-bottom: 4px;">Air Conditioning & TV</h6>
                    <p style="font-size: 12px; color: var(--hrp-mauve); margin: 0;">Individual climate control and satellite television in every room.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 text-center h-100">
                    <i class="fas fa-clock text-gold fs-3 mb-2"></i>
                    <h6 style="color: var(--hrp-plum); margin-bottom: 4px;">Standard Timings</h6>
                    <p style="font-size: 12px; color: var(--hrp-mauve); margin: 0;">Check-in: 12:00 PM | Check-out: 11:00 AM.</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card p-3 text-center h-100">
                    <i class="fas fa-concierge-bell text-gold fs-3 mb-2"></i>
                    <h6 style="color: var(--hrp-plum); margin-bottom: 4px;">24-Hour Front Desk</h6>
                    <p style="font-size: 12px; color: var(--hrp-mauve); margin: 0;">Dedicated front desk and room service assistance.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* ── Multi-Photo Carousel Styles ── */
.hrp-carousel-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(46, 31, 34, 0.75);
    backdrop-filter: blur(4px);
    color: #F7F1E8;
    border: 1px solid rgba(184, 138, 68, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 6;
    transition: all 0.25s ease;
    font-size: 14px;
}
.hrp-carousel-arrow:hover {
    background: rgba(110, 44, 58, 0.95);
    border-color: var(--hrp-gold);
    color: #fff;
    transform: translateY(-50%) scale(1.08);
}
.hrp-carousel-prev { left: 12px; }
.hrp-carousel-next { right: 12px; }

.hrp-fullscreen-btn {
    position: absolute;
    bottom: 12px;
    left: 12px;
    width: 34px;
    height: 34px;
    border-radius: 6px;
    background: rgba(46, 31, 34, 0.75);
    backdrop-filter: blur(4px);
    color: #F7F1E8;
    border: 1px solid rgba(184, 138, 68, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 6;
    transition: all 0.2s ease;
    font-size: 13px;
}
.hrp-fullscreen-btn:hover {
    background: rgba(110, 44, 58, 0.95);
    color: #fff;
    transform: scale(1.06);
}

.hrp-card-thumb:hover {
    opacity: 0.9 !important;
}

.hrp-thumbnails-strip::-webkit-scrollbar {
    height: 4px;
}
.hrp-thumbnails-strip::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}
.hrp-thumbnails-strip::-webkit-scrollbar-thumb {
    background: var(--hrp-gold);
    border-radius: 4px;
}

.hrp-phys-tab {
    background: transparent;
    color: var(--hrp-plum);
    border: none;
    transition: all 0.2s ease;
}
.hrp-phys-tab.active {
    background: var(--hrp-burgundy);
    color: #fff;
    box-shadow: 0 2px 6px rgba(110, 44, 58, 0.25);
}
.hrp-phys-tab:hover:not(.active) {
    background: rgba(110, 44, 58, 0.08);
    color: var(--hrp-burgundy);
}

.physical-room-card {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}
.physical-room-card:hover {
    transform: translateY(-4px);
}
.physical-room-card:hover img.hrp-phys-img {
    transform: scale(1.04);
}
</style>

<script>
// ── Multi-Photo Carousel Controls ──
function getRoomCurrentSlide(roomId) {
    const activeSlide = document.querySelector(`#gallery-wrap-${roomId} .hrp-room-slide.active`);
    return activeSlide ? parseInt(activeSlide.getAttribute('data-index'), 10) : 0;
}

function setRoomSlide(roomId, newIdx, totalCount) {
    // Hide all slides
    const slides = document.querySelectorAll(`#gallery-wrap-${roomId} .hrp-room-slide`);
    slides.forEach((s, idx) => {
        if (idx === newIdx) {
            s.classList.add('active');
            s.style.opacity = '1';
            s.style.zIndex = '2';
        } else {
            s.classList.remove('active');
            s.style.opacity = '0';
            s.style.zIndex = '1';
        }
    });

    // Update thumbnail highlights & scroll into view
    const thumbs = document.querySelectorAll(`#thumbs-${roomId} .hrp-card-thumb`);
    thumbs.forEach((t, idx) => {
        if (idx === newIdx) {
            t.classList.add('active');
            t.style.border = '2px solid var(--hrp-gold)';
            t.style.opacity = '1';
        } else {
            t.classList.remove('active');
            t.style.border = '2px solid transparent';
            t.style.opacity = '0.65';
        }
    });

    const nextThumb = document.getElementById(`thumb-${roomId}-${newIdx}`);
    if (nextThumb) {
        const strip = document.getElementById(`thumbs-${roomId}`);
        if (strip) {
            const thumbLeft = nextThumb.offsetLeft;
            const thumbWidth = nextThumb.offsetWidth;
            const stripWidth = strip.clientWidth;
            strip.scrollTo({
                left: thumbLeft - (stripWidth / 2) + (thumbWidth / 2),
                behavior: 'smooth'
            });
        }
    }

    // Update counter display
    const counter = document.getElementById(`counter-${roomId}`);
    if (counter) {
        counter.textContent = newIdx + 1;
    }
}

function prevRoomSlide(roomId, totalCount) {
    const cur = getRoomCurrentSlide(roomId);
    const prev = (cur - 1 + totalCount) % totalCount;
    setRoomSlide(roomId, prev, totalCount);
}

function nextRoomSlide(roomId, totalCount) {
    const cur = getRoomCurrentSlide(roomId);
    const next = (cur + 1) % totalCount;
    setRoomSlide(roomId, next, totalCount);
}

function openActiveSlideLightbox(roomId) {
    const activeIdx = getRoomCurrentSlide(roomId);
    const activeImg = document.querySelector(`#slide-${roomId}-${activeIdx} img`);
    if (activeImg) {
        openLightbox(activeImg.src, `.hrp-gallery-img-${roomId}`);
    }
}

// Category filter for top 2-column cards
function filterRoomCards(category, btn) {
    document.querySelectorAll('#roomCategoryFilters button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const items = document.querySelectorAll('.room-card-item');
    items.forEach(item => {
        if (category === 'all' || item.getAttribute('data-category') === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// Focus on physical rooms for a specific category
function focusPhysicalRooms(categorySlug) {
    const targetFilter = document.querySelector(`#physicalRoomFilterGroup button[data-filter="${categorySlug}"]`);
    if (targetFilter) {
        filterPhysicalRooms(categorySlug, targetFilter);
    }
    const sec = document.getElementById('physical-rooms-section');
    if (sec) {
        sec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Filter 15 physical rooms
function filterPhysicalRooms(category, btn) {
    document.querySelectorAll('#physicalRoomFilterGroup button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const cards = document.querySelectorAll('.physical-room-card');
    cards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-category') === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Clear all filters
function clearAllRoomFilters() {
    document.querySelectorAll('#roomCategoryFilters button').forEach(b => b.classList.remove('active'));
    const allBtn = document.querySelector('#roomCategoryFilters button[data-filter="all"]');
    if (allBtn) allBtn.classList.add('active');

    document.querySelectorAll('.room-card-item').forEach(item => {
        item.style.display = 'block';
    });

    const sortSelect = document.getElementById('priceSortSelect');
    if (sortSelect) {
        sortSelect.value = 'recommended';
        sortRoomCards('recommended');
    }
}

// Price sorting
function sortRoomCards(criteria) {
    const container = document.getElementById('roomsContainer');
    const items = Array.from(document.querySelectorAll('.room-card-item'));

    if (criteria === 'low-to-high') {
        items.sort((a, b) => parseFloat(a.dataset.price) - parseFloat(b.dataset.price));
    } else if (criteria === 'high-to-low') {
        items.sort((a, b) => parseFloat(b.dataset.price) - parseFloat(a.dataset.price));
    } else {
        // Default order
        return;
    }

    items.forEach(item => container.appendChild(item));
}
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/pages/rooms.blade.php ENDPATH**/ ?>