<?php $__env->startSection('title', 'Hotel Rose Palace — Luxury Hotel in Vesu, Surat | Official Site'); ?>
<?php $__env->startSection('meta_description', 'Book direct at Hotel Rose Palace Surat for guaranteed best rates, complimentary early check-in, and personalized hospitality on VIP Road, Vesu.'); ?>

<?php $__env->startSection('content'); ?>


<div class="hrp-hero-wrapper">
    <div id="hrpHeroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000" data-bs-pause="false">
        
        
        <div class="carousel-indicators mb-5">
            <button type="button" data-bs-target="#hrpHeroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#hrpHeroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#hrpHeroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        
        <div class="carousel-inner">
            
            
            <div class="carousel-item active hrp-carousel-item">
                <div class="hrp-hero-bg" style="background-image: url('<?php echo e(asset('images/hotel/hero-1.jpg')); ?>');"></div>
                <div class="hrp-hero-vignette"></div>
                <div class="hrp-hero-content container">
                    <span class="hrp-hero-eyebrow">✦ Premier Luxury in Surat ✦</span>
                    <h1 class="hrp-hero-title">Where Elegance Meets <em>Timeless Comfort</em></h1>
                    <p class="hrp-hero-sub">Immerse yourself in world-class hospitality on VIP Road, Vesu — crafted for discerning business travelers and memorable celebrations.</p>
                    <div class="hrp-hero-ctas">
                        <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-gold btn-lg">
                            <i class="fas fa-calendar-check"></i> Book Direct & Save 10%
                        </a>
                        <a href="#featured-rooms" class="btn btn-secondary btn-lg">
                            Explore Rooms & Suites
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="carousel-item hrp-carousel-item">
                <div class="hrp-hero-bg" style="background-image: url('<?php echo e(asset('images/hotel/hero-2.jpg')); ?>');"></div>
                <div class="hrp-hero-vignette"></div>
                <div class="hrp-hero-content container">
                    <span class="hrp-hero-eyebrow">✦ Sanctuaries of Refinement ✦</span>
                    <h1 class="hrp-hero-title">Suites Designed for <em>Pure Indulgence</em></h1>
                    <p class="hrp-hero-sub">Plush king bedding, ambient designer lighting, high-speed Wi-Fi, and panoramic skyline views across Surat.</p>
                    <div class="hrp-hero-ctas">
                        <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-gold btn-lg">
                            <i class="fas fa-bed"></i> Reserve a Suite
                        </a>
                        <a href="<?php echo e(route('rooms')); ?>" class="btn btn-secondary btn-lg">
                            Compare All Rooms
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="carousel-item hrp-carousel-item">
                <div class="hrp-hero-bg" style="background-image: url('<?php echo e(asset('images/hotel/hero-1.jpg')); ?>');"></div>
                <div class="hrp-hero-vignette"></div>
                <div class="hrp-hero-content container">
                    <span class="hrp-hero-eyebrow">✦ Prime Vesu Location ✦</span>
                    <h1 class="hrp-hero-title">Surat's Premier <em>Boutique Stay</em></h1>
                    <p class="hrp-hero-sub">Strategically situated at Atlanta Business Hub on VIP Road, minutes from Surat Airport and Diamond Bourse.</p>
                    <div class="hrp-hero-ctas">
                        <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-gold btn-lg">
                            <i class="fas fa-calendar-check"></i> Book Your Stay
                        </a>
                        <a href="<?php echo e(route('rooms')); ?>" class="btn btn-secondary btn-lg">
                            View All 15 Rooms
                        </a>
                    </div>
                </div>
            </div>

        </div>

        
        <button class="carousel-control-prev" type="button" data-bs-target="#hrpHeroCarousel" data-bs-slide="prev" aria-label="Previous Slide">
            <span class="carousel-control-prev-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 6px rgba(0,0,0,0.5));"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#hrpHeroCarousel" data-bs-slide="next" aria-label="Next Slide">
            <span class="carousel-control-next-icon" aria-hidden="true" style="filter: drop-shadow(0 2px 6px rgba(0,0,0,0.5));"></span>
        </button>

    </div>
</div>


<div class="hrp-reserve-bar-wrap">
    <div class="hrp-reserve-bar">
        
        <div class="hrp-reserve-bar-title">
            <span class="hrp-rbt-text">
                <i class="fas fa-concierge-bell text-gold"></i> Check Live Availability & Instant Pricing
            </span>
            <div class="d-flex align-items-center gap-2">
                <span class="d-none d-md-inline" style="font-size: 12px; color: var(--hrp-mauve);">Currency:</span>
                <div class="hrp-currency-toggle">
                    <button type="button" class="hrp-curr-btn active" id="heroCurrINR" onclick="setBookingCurrency('INR'); this.classList.add('active'); document.getElementById('heroCurrUSD').classList.remove('active');">INR (₹)</button>
                    <button type="button" class="hrp-curr-btn" id="heroCurrUSD" onclick="setBookingCurrency('USD'); this.classList.add('active'); document.getElementById('heroCurrINR').classList.remove('active');">USD ($)</button>
                </div>
            </div>
        </div>

        <div class="hrp-reserve-grid">
            
            
            <div class="hrp-field-group">
                <label class="hrp-field-label" for="heroCheckIn">
                    <i class="fas fa-calendar-alt text-gold"></i> Check-in
                </label>
                <input type="date" id="heroCheckIn" class="hrp-field-input" onchange="syncHeroDates()">
            </div>

            
            <div class="hrp-field-group">
                <label class="hrp-field-label" for="heroCheckOut">
                    <i class="fas fa-calendar-check text-gold"></i> Check-out
                </label>
                <input type="date" id="heroCheckOut" class="hrp-field-input" onchange="syncHeroDates()">
            </div>

            
            <div class="hrp-field-group">
                <label class="hrp-field-label">
                    <i class="fas fa-user-friends text-gold"></i> Rooms & Guests
                </label>
                <select id="heroGuestsSelect" class="hrp-field-input" style="cursor: pointer;">
                    <option value="1">1 Room, 1 Adult</option>
                    <option value="2" selected>1 Room, 2 Adults</option>
                    <option value="3">1 Room, 3 Guests (Family)</option>
                    <option value="4">2 Rooms, 4 Guests</option>
                    <option value="5">Executive Room Stay</option>
                </select>
            </div>

            
            <div class="hrp-field-group">
                <label class="hrp-field-label d-none d-md-block" style="visibility: hidden;">Action</label>
                <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary w-100" style="padding: 11px 20px; font-weight: 700; text-decoration: none; display: inline-block; text-align: center;">
                    <i class="fas fa-search"></i> Check Rates
                </a>
            </div>

        </div>

    </div>
</div>


<section style="background-color: var(--hrp-canvas); padding: 80px 0 60px;">
    <div class="container">
        <div class="row align-items-center g-5">
            
            
            <div class="col-lg-5 col-md-12">
                <div class="hrp-arch-frame" style="height: 480px;">
                    <img src="<?php echo e(asset('images/hotel/lobby.jpg')); ?>" onerror="this.onerror=null;this.src='<?php echo e(asset('images/hotel/hotel-rose-palace-entrance-door.jpg')); ?>';" alt="Hotel Rose Palace Reception & Lounge" loading="lazy">
                    <div class="hrp-crest-badge">
                        <span class="year">2024</span>
                        <span class="label">Surat, Gujarat</span>
                    </div>
                </div>
            </div>

            
            <div class="col-lg-7 col-md-12">
                <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 12px; background: rgba(184, 138, 68, 0.12); padding: 4px 12px; border-radius: 50px; border: 1px solid rgba(184, 138, 68, 0.25);">
                    <i class="fas fa-star"></i> 3-Star Property
                </span>
                <h2 style="font-size: 38px; margin-bottom: 12px; color: var(--hrp-plum);">
                    About The Hotel
                </h2>
                <h3 style="font-size: 20px; font-weight: 600; color: var(--hrp-burgundy); margin-bottom: 20px; font-family: var(--font-heading); line-height: 1.4;">
                    Welcome to Hotel Rose Palace – Comfort, Elegance & Warm Hospitality
                </h3>
                <p style="font-size: 15.5px; line-height: 1.85; margin-bottom: 28px; color: var(--hrp-mauve);">
                    Experience a comfortable and memorable stay at Hotel Rose Palace, a 3-star property designed to offer a perfect blend of comfort, convenience, and warm hospitality. Whether you are travelling for business, leisure, or a family vacation, our hotel provides a welcoming atmosphere to make every stay enjoyable. Our property offers well-maintained rooms, a relaxing ambience, and essential amenities to ensure a pleasant experience for every guest. With a focus on cleanliness, comfort, and attentive service, Hotel Rose Palace strives to make guests feel at home throughout their stay. Enjoy a peaceful and relaxing environment, convenient access to nearby attractions and local facilities, and hospitality that puts your comfort first. Whether you are visiting for a short stay or an extended trip, Hotel Rose Palace is committed to providing a satisfying and memorable experience. Hotel Rose Palace – Your Comfort, Our Priority.
                </p>

                
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 text-center rounded h-100" style="background: var(--hrp-surface); border: 1px solid var(--hrp-border);">
                            <div style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--hrp-burgundy);"><i class="fas fa-bed text-gold"></i></div>
                            <div style="font-size: 13px; font-weight: 600; color: var(--hrp-plum); margin-top: 4px;">Clean & Comfortable</div>
                            <div style="font-size: 11px; color: var(--hrp-mauve);">Well-maintained rooms</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 text-center rounded h-100" style="background: var(--hrp-surface); border: 1px solid var(--hrp-border);">
                            <div style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--hrp-burgundy);"><i class="fas fa-map-marker-alt text-gold"></i></div>
                            <div style="font-size: 13px; font-weight: 600; color: var(--hrp-plum); margin-top: 4px;">VIP Road, Vesu</div>
                            <div style="font-size: 11px; color: var(--hrp-mauve);">Convenient local access</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 text-center rounded h-100" style="background: var(--hrp-surface); border: 1px solid var(--hrp-border);">
                            <div style="font-family: var(--font-heading); font-size: 20px; font-weight: 700; color: var(--hrp-burgundy);"><i class="fas fa-concierge-bell text-gold"></i></div>
                            <div style="font-size: 13px; font-weight: 600; color: var(--hrp-plum); margin-top: 4px;">Warm Hospitality</div>
                            <div style="font-size: 11px; color: var(--hrp-mauve);">Attentive guest service</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    <a href="<?php echo e(route('about')); ?>" class="btn btn-secondary">
                        Read More →
                    </a>
                    <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary">
                        Contact Us
                    </a>
                </div>

            </div>

        </div>
    </div>
</section>


<section id="featured-rooms" class="hrp-section-divider" style="background-color: var(--hrp-surface);">
    <div class="container">
        
        <div class="text-center mb-5">
            <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; display: block; margin-bottom: 8px;">✦ Bespoke Accommodations ✦</span>
            <h2 style="font-size: 38px; color: var(--hrp-plum);">Curated Rooms & Suites</h2>
            <p style="max-width: 650px; margin: 0 auto; color: var(--hrp-mauve);">Each room is thoughtfully outfitted with plush bedding, air conditioning, high-speed Wi-Fi, flat-screen television with cable channels, and modern bathrooms.</p>
        </div>

        
        <div class="row g-4 mb-5 justify-content-center">
            <?php $__empty_1 = true; $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $basePrice = (float) ($roomType->base_price ?? 1200);
                $gst12 = round($basePrice * 0.12, 2);
                // Use getGalleryPhotos() to get room-type-specific images (handles Deluxe vs Executive differentiation)
                $galleryPhotos = $roomType->getGalleryPhotos();
                $firstImage = !empty($galleryPhotos) ? $galleryPhotos[0]['url'] : asset('images/rooms/hotel-rose-palace-room-102-door.jpeg');
                $isMostPopular = $index === 0;
                $badgeText = $isMostPopular ? 'Most Popular' : 'Featured';
                $badgeBg = $isMostPopular ? 'rgba(110,44,58,0.92)' : 'rgba(184,138,68,0.92)';
                $badgeColor = $isMostPopular ? '#F7F1E8' : '#2E1F22';
            ?>
            <div class="col-lg-6 col-md-6">
                <div class="card h-100 p-0 overflow-hidden shadow-sm" style="border: 1px solid var(--hrp-border); border-radius: 8px;">
                    <div style="position: relative; overflow: hidden; aspect-ratio: 16 / 10;">
                        <img src="<?php echo e($firstImage); ?>" alt="<?php echo e($roomType->name); ?>" class="hrp-room-card-img" style="width: 100%; height: 100%; object-fit: cover; object-position: center; aspect-ratio: 16 / 10;" loading="lazy">
                        <span class="badge" style="position: absolute; top: 16px; left: 16px; background: <?php echo e($badgeBg); ?>; color: <?php echo e($badgeColor); ?>; padding: 6px 12px; font-size: 12px; border-radius: 4px;">
                            <?php echo e($badgeText); ?>

                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 style="color: var(--hrp-plum); margin-bottom: 8px;"><?php echo e($roomType->name); ?></h4>
                        <p style="font-size: 13.5px; color: var(--hrp-mauve); margin-bottom: 16px; flex-grow: 1;">
                            <?php echo e($roomType->description ?: 'Elegantly designed accommodation with modern amenities.'); ?>

                        </p>
                        <div class="d-flex flex-wrap gap-2 mb-3" style="font-size: 12px; color: var(--hrp-mauve);">
                            <?php if(!empty($roomType->bed_type)): ?>
                                <span><i class="fas fa-bed text-gold"></i> <?php echo e($roomType->bed_type); ?></span>
                            <?php endif; ?>
                            <?php if($roomType->size_sqft > 0): ?>
                                <span>•</span>
                                <span><i class="fas fa-vector-square text-gold"></i> <?php echo e($roomType->size_sqft); ?> sq.ft</span>
                            <?php endif; ?>
                            <?php if($roomType->max_occupancy > 0): ?>
                                <span>•</span>
                                <span><i class="fas fa-user-friends text-gold"></i> Max <?php echo e($roomType->max_occupancy); ?> Guests</span>
                            <?php endif; ?>
                            <?php if(!empty($roomType->view_type)): ?>
                                <span>•</span>
                                <span><i class="fas fa-eye text-gold"></i> <?php echo e($roomType->view_type); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-3" style="border-top: 1px solid var(--hrp-border);">
                            <div>
                                <span style="font-size: 11px; text-transform: uppercase; color: var(--hrp-mauve); display: block;">Starting Rate</span>
                                <span style="font-size: 22px; font-weight: 700; color: var(--hrp-burgundy);">₹<?php echo e(number_format($basePrice, 0)); ?></span><span style="font-size: 12px; color: var(--hrp-mauve);">/night <small class="text-muted">(+ ₹<?php echo e(number_format($gst12, 0)); ?> taxes)</small></span>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="<?php echo e(route('room-detail', ['slug' => $roomType->slug])); ?>" class="btn btn-secondary btn-sm" style="text-decoration: none;">
                                    Details
                                </a>
                                <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary btn-sm" style="text-decoration: none;">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <p style="color: var(--hrp-mauve);">No featured rooms currently available.</p>
            </div>
            <?php endif; ?>

        </div>

        
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h4 style="margin: 0; color: var(--hrp-plum);">Side-by-Side Room Comparison</h4>
                    <p style="margin: 0; font-size: 13.5px; color: var(--hrp-mauve);">Compare dimensions, amenities, and starting rates across all categories.</p>
                </div>
                <button class="btn btn-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#roomComparisonCollapse" aria-expanded="true" aria-controls="roomComparisonCollapse">
                    <i class="fas fa-sliders-h"></i> Toggle Table View
                </button>
            </div>

            <div class="collapse show" id="roomComparisonCollapse">
                <div class="hrp-table-responsive">
                    <table class="hrp-comparison-table">
                        <thead>
                            <tr>
                                <th style="width: 26%;">Features</th>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <th class="highlight-col" style="width: calc((100% - 26%) / <?php echo e(count($featuredRoomTypes)); ?>);"><?php echo e($roomType->name); ?> <?php if($loop->first): ?> ★ <?php endif; ?></th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <tr>
                                <td><strong>Floor Area</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col">
                                    <?php if($roomType->size_sqft > 0): ?>
                                        <?php echo e($roomType->size_sqft); ?> sq.ft <small class="d-block text-muted" style="font-size: 11px;">(Approx. Estimate)</small>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Bedding & Layout</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col">
                                    <?php if($roomType->bedroom_count > 0 && !empty($roomType->bed_type)): ?>
                                        <?php echo e($roomType->bedroom_count); ?> <?php echo e(Str::plural('Bedroom', $roomType->bedroom_count)); ?> — <?php echo e($roomType->bed_type); ?>

                                    <?php elseif(!empty($roomType->bed_type)): ?>
                                        <?php echo e($roomType->bed_type); ?>

                                    <?php else: ?>
                                        Standard Layout
                                    <?php endif; ?>
                                    <?php if($roomType->living_room_count > 0): ?>
                                        + <?php echo e($roomType->living_room_count); ?> <?php echo e(Str::plural('Living Room', $roomType->living_room_count)); ?>

                                    <?php endif; ?>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Max Occupancy</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col">
                                    Max <?php echo e($roomType->max_occupancy); ?> <?php if($roomType->max_adults > 0): ?> Adults — <?php echo e($roomType->max_adults); ?> <?php if($roomType->max_children > 0): ?> + <?php echo e($roomType->max_children); ?> Children <?php endif; ?> <?php endif; ?>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>View</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col"><?php echo e($roomType->view_type ?: 'Standard View'); ?></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Complimentary Breakfast</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col">Included <span style="font-size: 12px; color: var(--hrp-mauve);">(Free Cancellation till 24 hrs)</span></td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Bathroom & Amenities</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $amenities = $roomType->amenities()->limit(5)->get();
                                ?>
                                <td class="highlight-col">
                                    <?php echo e($roomType->bathroom_count); ?> <?php echo e(Str::plural('Bathroom', $roomType->bathroom_count)); ?>, Hot & Cold Water, Toiletries, Towels, TV, Iron/Ironing Board, Hairdryer
                                    <?php if($amenities->count() > 0): ?>
                                        <small class="d-block text-muted" style="margin-top: 4px;">
                                            <?php $__currentLoopData = $amenities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amenity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                • <?php echo e($amenity->name); ?><?php if(!$loop->last): ?><br><?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Starting Rate</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php 
                                    $basePrice = (float) $roomType->base_price;
                                    $gst = round($basePrice * 0.12, 2);
                                ?>
                                <td class="highlight-col">
                                    <span style="font-size: 18px; font-weight: 700; color: var(--hrp-burgundy);">₹<?php echo e(number_format($basePrice, 0)); ?></span>/night
                                    <span style="font-size: 12px; color: var(--hrp-mauve); display: block;">(+ ₹<?php echo e(number_format($gst, 0)); ?> taxes)</span>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>

                            
                            <tr>
                                <td><strong>Action</strong></td>
                                <?php $__currentLoopData = $featuredRoomTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roomType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="highlight-col">
                                    <a href="<?php echo e(route('booking.search.form')); ?>" class="btn btn-primary btn-sm w-100" style="text-decoration: none;">
                                        Book Now
                                    </a>
                                </td>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</section>


<section id="banquet-quote" class="hrp-section-divider" style="background-color: var(--hrp-canvas);">
    <div class="container">
        
        <div class="row g-5 align-items-center">
            
            
            <div class="col-lg-6 col-md-12">
                <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; display: block; margin-bottom: 8px;">✦ Bespoke Events ✦</span>
                <h2 style="font-size: 38px; color: var(--hrp-plum); margin-bottom: 20px;">Banquets, Celebrations & Corporate Retreats</h2>
                <p style="color: var(--hrp-mauve); line-height: 1.8; margin-bottom: 24px;">
                    Whether you are hosting a high-level business conference, an engagement soiree, or an intimate family celebration, Hotel Rose Palace provides flexible event spaces, royal acoustics, and customized pure veg catering in Vesu.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="card p-3">
                            <i class="fas fa-briefcase text-gold fs-4 mb-2"></i>
                            <h5 style="color: var(--hrp-plum); font-size: 17px; margin-bottom: 4px;">Corporate Conclaves</h5>
                            <p style="font-size: 13px; color: var(--hrp-mauve); margin: 0;">Audio-visual setup, high-speed Wi-Fi, executive tea-breaks, and delegate rooms.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card p-3">
                            <i class="fas fa-heart text-gold fs-4 mb-2"></i>
                            <h5 style="color: var(--hrp-plum); font-size: 17px; margin-bottom: 4px;">Weddings & Sangeet</h5>
                            <p style="font-size: 13px; color: var(--hrp-mauve); margin: 0;">Capacity for 50–350 guests with bespoke floral decor and royal thali service.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <a href="https://wa.me/<?php echo e(preg_replace('/\D/', '', config('hotel.contact.whatsapp_number', '918799129929'))); ?>?text=<?php echo e(urlencode('Hello! I would like to inquire about booking the Banquet Hall at Hotel Rose Palace.')); ?>" target="_blank" class="btn btn-whatsapp">
                        <i class="fab fa-whatsapp"></i> Chat with Banquet Manager
                    </a>
                </div>
            </div>

            
            <div class="col-lg-6 col-md-12">
                <div class="card p-4" style="border: 1.5px solid var(--hrp-gold); box-shadow: var(--shadow-lg);">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom: 1px solid var(--hrp-border);">
                        <div>
                            <span class="badge" style="background: var(--hrp-gold); color: #2E1F22; font-size: 11px;">Instant Calculator</span>
                            <h4 style="margin: 4px 0 0; color: var(--hrp-plum);">Banquet & Event Estimator</h4>
                        </div>
                        <i class="fas fa-calculator fs-3 text-gold"></i>
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="hrp-field-label">Event Date</label>
                            <input type="date" id="banquetDate" class="hrp-field-input" onchange="calculateBanquetQuote()">
                        </div>
                        <div class="col-sm-6">
                            <label class="hrp-field-label">Event Type</label>
                            <select id="banquetType" class="hrp-field-input" onchange="calculateBanquetQuote()">
                                <option value="wedding">Wedding / Sangeet</option>
                                <option value="corporate">Corporate Conference</option>
                                <option value="birthday">Birthday / Anniversary</option>
                                <option value="exhibition">Exhibition / Seminar</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="hrp-field-label">Guests Count (<span id="banquetGuestNum">100</span> guests)</label>
                            <input type="range" id="banquetGuests" min="30" max="350" step="10" value="100" class="w-100" style="accent-color: var(--hrp-burgundy);" oninput="document.getElementById('banquetGuestNum').textContent = this.value; calculateBanquetQuote();">
                        </div>
                        <div class="col-sm-6">
                            <label class="hrp-field-label">Catering Menu</label>
                            <select id="banquetMenu" class="hrp-field-input" onchange="calculateBanquetQuote()">
                                <option value="750">Pure Veg Buffet (₹750/plate)</option>
                                <option value="950">Royal Surati Thali (₹950/plate)</option>
                                <option value="1250">Grand Marwari Feast (₹1,250/plate)</option>
                                <option value="450">High-Tea & Snacks (₹450/plate)</option>
                            </select>
                        </div>
                    </div>

                    <div class="hrp-calc-summary-card mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span style="font-size: 13.5px; color: var(--hrp-mauve);">Estimated Catering & Hall Subtotal:</span>
                            <span id="banquetSubtotal" style="font-weight: 700; color: var(--hrp-plum);">₹95,000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span style="font-size: 13.5px; color: var(--hrp-mauve);">Applicable GST (18%):</span>
                            <span id="banquetGst" style="font-weight: 700; color: var(--hrp-plum);">₹17,100</span>
                        </div>
                        <div class="hrp-calc-total-row">
                            <span style="font-size: 18px;">Estimated Budget:</span>
                            <span id="banquetTotal" style="color: var(--hrp-burgundy);">₹1,12,100</span>
                        </div>
                    </div>

                    <button type="button" onclick="sendBanquetWhatsAppQuote()" class="btn btn-whatsapp w-100 mt-3">
                        <i class="fab fa-whatsapp"></i> Get Custom Banquet Quote on WhatsApp
                    </button>
                </div>
            </div>

        </div>

    </div>
</section>


<section class="hrp-section-divider" style="background-color: var(--hrp-canvas);">
    <div class="container">
        
        <div class="text-center mb-5">
            <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; display: block; margin-bottom: 8px;">✦ Prime Vesu Location ✦</span>
            <h2 style="font-size: 38px; color: var(--hrp-plum);">Seamless Connectivity in Surat</h2>
            <p style="max-width: 650px; margin: 0 auto; color: var(--hrp-mauve);">Strategically located in Atlanta Business Hub, VIP Road, Vesu — minutes away from the city's key hubs.</p>
        </div>

        
        <div class="hrp-transit-grid">
            <div class="hrp-transit-card">
                <div class="hrp-transit-icon"><i class="fas fa-plane-departure"></i></div>
                <div>
                    <span class="hrp-transit-time">12 Mins Drive</span>
                    <h5 class="hrp-transit-name">Surat Int'l Airport</h5>
                    <span class="hrp-transit-dist">8.5 km • Direct VIP Rd</span>
                </div>
            </div>

            <div class="hrp-transit-card">
                <div class="hrp-transit-icon"><i class="fas fa-gem"></i></div>
                <div>
                    <span class="hrp-transit-time">15 Mins Drive</span>
                    <h5 class="hrp-transit-name">Diamond Bourse</h5>
                    <span class="hrp-transit-dist">11 km • Khajod Hub</span>
                </div>
            </div>

            <div class="hrp-transit-card">
                <div class="hrp-transit-icon"><i class="fas fa-store"></i></div>
                <div>
                    <span class="hrp-transit-time">18 Mins Drive</span>
                    <h5 class="hrp-transit-name">Textile Market</h5>
                    <span class="hrp-transit-dist">10 km • Ring Road</span>
                </div>
            </div>

            <div class="hrp-transit-card">
                <div class="hrp-transit-icon"><i class="fas fa-umbrella-beach"></i></div>
                <div>
                    <span class="hrp-transit-time">20 Mins Drive</span>
                    <h5 class="hrp-transit-name">Dumas Beach</h5>
                    <span class="hrp-transit-dist">14 km • Coastal Drive</span>
                </div>
            </div>

            <div class="hrp-transit-card">
                <div class="hrp-transit-icon"><i class="fas fa-shopping-bag"></i></div>
                <div>
                    <span class="hrp-transit-time">5 Mins Drive</span>
                    <h5 class="hrp-transit-name">VR Surat Mall</h5>
                    <span class="hrp-transit-dist">2.2 km • Dumas Rd</span>
                </div>
            </div>
        </div>

        
        <div class="row g-4 align-items-center mt-2">
            <div class="col-lg-7 col-md-12">
                <div class="rounded overflow-hidden" style="border: 1px solid var(--hrp-border); box-shadow: var(--shadow-md); height: 380px;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3721.139!2d72.79!3d21.146!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be04e0bb55f9c3b%3A0x2b0e21e2a34a4c38!2sAtlanta%20Business%20Hub%20VIP%20Rd%20Vesu%20Surat%20Gujarat!5e0!3m2!1sen!2sin!4v1234567890" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Hotel Rose Palace Google Maps"></iframe>
                </div>
            </div>

            <div class="col-lg-5 col-md-12">
                <div class="card p-4">
                    <span style="font-size: 12px; font-weight: 700; color: var(--hrp-gold); text-transform: uppercase; letter-spacing: 1px;">Property Address</span>
                    <h4 style="color: var(--hrp-plum); margin: 6px 0 16px;">Hotel Rose Palace</h4>
                    <p style="margin-bottom: 12px; color: var(--hrp-mauve); font-size: 14.5px;">
                        <i class="fas fa-map-marker-alt text-gold me-2"></i> 4th Floor, Atlanta Business Hub, VIP Road, Vesu, Surat, Gujarat 395007
                    </p>
                    <p style="margin-bottom: 12px; color: var(--hrp-mauve); font-size: 14.5px;">
                        <i class="fas fa-phone-alt text-gold me-2"></i> <a href="tel:<?php echo e(config('hotel.contact.phone_1', '+918866771900')); ?>"><?php echo e(config('hotel.contact.phone_1', '+91 88667 71900')); ?></a>
                    </p>
                    <p style="margin-bottom: 20px; color: var(--hrp-mauve); font-size: 14.5px;">
                        <i class="fas fa-envelope text-gold me-2"></i> <a href="mailto:<?php echo e(config('hotel.contact.email', 'Hotelrosepalacesurat@gmail.com')); ?>"><?php echo e(config('hotel.contact.email', 'Hotelrosepalacesurat@gmail.com')); ?></a>
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="<?php echo e(config('hotel.contact.google_maps', '#')); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                            <i class="fas fa-directions"></i> Get GPS Directions
                        </a>
                        <a href="<?php echo e(route('contact')); ?>" class="btn btn-secondary btn-sm">
                            Contact Desk
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


<section class="hrp-section-divider" style="background-color: var(--hrp-surface);">
    <div class="container">
        
        
        <div class="text-center mb-5">
            <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; display: block; margin-bottom: 8px;">✦ Guest Experiences ✦</span>
            <h2 style="font-size: 38px; color: var(--hrp-plum);">Words from Our Honoured Guests</h2>
            <p style="max-width: 650px; margin: 0 auto; color: var(--hrp-mauve);">Verified reviews from diamond merchants, corporate travelers, and families visiting Surat.</p>
        </div>

        
        <div class="row g-4 mb-5">
            
            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <div class="d-flex align-items-center gap-1 text-gold mb-3" style="font-size: 14px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span class="ms-2" style="font-size: 12px; color: var(--hrp-mauve); font-weight: 600;">Verified Stay</span>
                    </div>
                    <p style="font-style: italic; color: var(--hrp-mauve); font-size: 14px; line-height: 1.7; flex-grow: 1;">
                        "Outstanding stay! Being only 15 minutes from the Surat Diamond Bourse in Khajod made all my business meetings stress-free. The rooms are brand new, spotlessly clean, and the staff is remarkably courteous."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3" style="border-top: 1px solid var(--hrp-border);">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--hrp-tint); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--hrp-burgundy);">
                            RS
                        </div>
                        <div>
                            <h6 style="margin: 0; color: var(--hrp-plum);">Rajesh Shah</h6>
                            <span style="font-size: 12px; color: var(--hrp-mauve);">Diamond Merchant • Mumbai</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <div class="d-flex align-items-center gap-1 text-gold mb-3" style="font-size: 14px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span class="ms-2" style="font-size: 12px; color: var(--hrp-mauve); font-weight: 600;">Family Celebration</span>
                    </div>
                    <p style="font-style: italic; color: var(--hrp-mauve); font-size: 14px; line-height: 1.7; flex-grow: 1;">
                        "We booked 8 rooms for a family wedding in Vesu. The pure veg breakfast buffet was heavenly, especially the Surati nylon khaman. The rooms were spacious with beautiful lighting. Highly recommended!"
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3" style="border-top: 1px solid var(--hrp-border);">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--hrp-tint); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--hrp-burgundy);">
                            AS
                        </div>
                        <div>
                            <h6 style="margin: 0; color: var(--hrp-plum);">Ananya & Prateek Sharma</h6>
                            <span style="font-size: 12px; color: var(--hrp-mauve);">Wedding Guests • Delhi NCR</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 p-4">
                    <div class="d-flex align-items-center gap-1 text-gold mb-3" style="font-size: 14px;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        <span class="ms-2" style="font-size: 12px; color: var(--hrp-mauve); font-weight: 600;">Corporate Stay</span>
                    </div>
                    <p style="font-style: italic; color: var(--hrp-mauve); font-size: 14px; line-height: 1.7; flex-grow: 1;">
                        "Excellent high-speed Wi-Fi, comfortable work desk, and seamless airport transit in just 12 minutes. The front desk team assisted with my early check-in seamlessly without extra hassle."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3" style="border-top: 1px solid var(--hrp-border);">
                        <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--hrp-tint); display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--hrp-burgundy);">
                            JP
                        </div>
                        <div>
                            <h6 style="margin: 0; color: var(--hrp-plum);">Dr. Jatin Patel</h6>
                            <span style="font-size: 12px; color: var(--hrp-mauve);">Healthcare Consultant • Ahmedabad</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="p-4 rounded mb-5 text-center" style="background: var(--hrp-tint); border: 1px solid var(--hrp-border);">
            <div class="row g-3 justify-content-center">
                <div class="col-sm-2 col-4">
                    <i class="fas fa-shield-virus text-gold fs-4 mb-2"></i>
                    <div style="font-size: 12px; font-weight: 700; color: var(--hrp-plum);">Sanitized Stays</div>
                </div>
                <div class="col-sm-2 col-4">
                    <i class="fas fa-parking text-gold fs-4 mb-2"></i>
                    <div style="font-size: 12px; font-weight: 700; color: var(--hrp-plum);">Free Valet Parking</div>
                </div>
                <div class="col-sm-2 col-4">
                    <i class="fas fa-wifi text-gold fs-4 mb-2"></i>
                    <div style="font-size: 12px; font-weight: 700; color: var(--hrp-plum);">500 Mbps Wi-Fi</div>
                </div>
                <div class="col-sm-2 col-4">
                    <i class="fas fa-user-shield text-gold fs-4 mb-2"></i>
                    <div style="font-size: 12px; font-weight: 700; color: var(--hrp-plum);">24/7 Front Desk</div>
                </div>
                <div class="col-sm-2 col-4">
                    <i class="fas fa-seedling text-gold fs-4 mb-2"></i>
                    <div style="font-size: 12px; font-weight: 700; color: var(--hrp-plum);">100% Pure Veg</div>
                </div>
            </div>
        </div>

        
        <div class="hrp-faq-list">
            <div class="text-center mb-4">
                <span style="color: var(--hrp-gold); font-family: var(--font-ui); font-weight: 700; font-size: 13px; letter-spacing: 2px; text-transform: uppercase;">✦ Frequent Inquiries ✦</span>
                <h3 style="color: var(--hrp-plum); font-size: 30px;">Frequently Asked Questions</h3>
            </div>

            <div class="hrp-faq-item active" onclick="toggleFaq(this)">
                <div class="hrp-faq-question">
                    <span>What are the check-in and check-out timings? Can I request early check-in?</span>
                    <i class="fas fa-chevron-down hrp-faq-icon"></i>
                </div>
                <div class="hrp-faq-answer">
                    Standard check-in is from 12:00 PM and check-out is until 11:00 AM. Direct website reservations enjoy complimentary priority early check-in (from 10:00 AM) and late check-out (up to 1:00 PM), subject to room availability upon arrival.
                </div>
            </div>

            <div class="hrp-faq-item" onclick="toggleFaq(this)">
                <div class="hrp-faq-question">
                    <span>What identity documents are required during hotel check-in?</span>
                    <i class="fas fa-chevron-down hrp-faq-icon"></i>
                </div>
                <div class="hrp-faq-answer">
                    In compliance with Indian government regulations, all adult guests must present an original government-issued photo ID (Aadhaar Card, Driving Licence, Voter ID, or Passport). PAN cards are not accepted as proof of residence. International guests must present a valid passport and Indian visa.
                </div>
            </div>

            <div class="hrp-faq-item" onclick="toggleFaq(this)">
                <div class="hrp-faq-question">
                    <span>Do you serve 100% Pure Vegetarian and Jain cuisine?</span>
                    <i class="fas fa-chevron-down hrp-faq-icon"></i>
                </div>
                <div class="hrp-faq-answer">
                    Hotel Rose Palace caters to corporate and family guests with warm hospitality. For banquets, group bookings, and celebrations, customized Pure Vegetarian and Jain catering can be arranged upon advance notice.
                </div>
            </div>

            <div class="hrp-faq-item" onclick="toggleFaq(this)">
                <div class="hrp-faq-question">
                    <span>How far is the hotel from Surat Airport and Surat Diamond Bourse?</span>
                    <i class="fas fa-chevron-down hrp-faq-icon"></i>
                </div>
                <div class="hrp-faq-answer">
                    Our hotel is located on VIP Road, Vesu — just 12 minutes (8.5 km) from Surat International Airport and 15 minutes (11 km) from the Surat Diamond Bourse in Khajod. We also provide complimentary early check-in and late check-out subject to room availability.
                </div>
            </div>

            <div class="hrp-faq-item" onclick="toggleFaq(this)">
                <div class="hrp-faq-question">
                    <span>What is your cancellation and booking modification policy?</span>
                    <i class="fas fa-chevron-down hrp-faq-icon"></i>
                </div>
                <div class="hrp-faq-answer">
                    Direct bookings via our official website can be cancelled or modified free of charge up to 24 hours prior to standard check-in time (12:00 PM). Cancellations made within 24 hours of arrival are subject to a one-night retention charge.
                </div>
            </div>

        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('extra_js'); ?>
<script>
// Hero date synchronization
function syncHeroDates() {
    // Sync dates for booking search
}

function triggerHeroBookingModal() {
    window.location.href = "<?php echo e(route('booking.search.form')); ?>";
}


// Banquet quote calculator
function calculateBanquetQuote() {
    const guests = parseInt(document.getElementById('banquetGuests')?.value) || 100;
    const menuRate = parseFloat(document.getElementById('banquetMenu')?.value) || 750;
    const hallCharge = guests > 150 ? 25000 : 18000;

    const subtotal = (guests * menuRate) + hallCharge;
    const gst = Math.round(subtotal * 0.18);
    const total = subtotal + gst;

    document.getElementById('banquetSubtotal').textContent = '₹' + subtotal.toLocaleString('en-IN');
    document.getElementById('banquetGst').textContent = '₹' + gst.toLocaleString('en-IN');
    document.getElementById('banquetTotal').textContent = '₹' + total.toLocaleString('en-IN');
}

function sendBanquetWhatsAppQuote() {
    const date = document.getElementById('banquetDate')?.value || 'Upcoming Date';
    const type = document.getElementById('banquetType')?.value || 'Event';
    const guests = document.getElementById('banquetGuests')?.value || '100';
    const total = document.getElementById('banquetTotal')?.textContent || '';

    const msg = `*HOTEL ROSE PALACE — BANQUET HALL INQUIRY*
━━━━━━━━━━━━━━━━━━━━━━
🎉 *Event Type:* ${type.toUpperCase()}
📅 *Proposed Date:* ${date}
👥 *Expected Guests:* ${guests}
💰 *Estimated Budget:* ${total} (incl. 18% GST)
━━━━━━━━━━━━━━━━━━━━━━
Please provide customized catering packages and availability for this date.`;

    const waNumber = '<?php echo e(preg_replace("/\D/", "", config("hotel.contact.whatsapp_number", "918799129929"))); ?>';
    window.open(`https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`, '_blank');
}

// FAQ Accordion Toggle
function toggleFaq(item) {
    const isActive = item.classList.contains('active');
    document.querySelectorAll('.hrp-faq-item').forEach(el => el.classList.remove('active'));
    if (!isActive) item.classList.add('active');
}

// Initialize Hero default dates
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date();
    const tomorrow = new Date();
    tomorrow.setDate(today.getDate() + 1);

    const checkIn = document.getElementById('heroCheckIn');
    const checkOut = document.getElementById('heroCheckOut');
    if (checkIn && checkOut) {
        checkIn.value = today.toISOString().split('T')[0];
        checkOut.value = tomorrow.toISOString().split('T')[0];
    }

    calculateBanquetQuote();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Hotel-Rose-Palace\resources\views/pages/home.blade.php ENDPATH**/ ?>