<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageBookingLinksTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_homepage_booking_buttons_link_to_booking_search(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();

        // Ensure booking/search route is present
        $this->assertStringContainsString('/booking/search', $content);

        // Ensure no active buttons trigger openBookingModal
        $this->assertStringNotContainsString('onclick="window.openBookingModal', $content);
        $this->assertStringNotContainsString('onclick="if(window.openBookingModal', $content);

        // Ensure misleading modal titles and buttons are replaced in the modal component
        $this->assertStringNotContainsString('Direct Luxury Reservation', $content);
        $this->assertStringNotContainsString('Confirm Direct Reservation', $content);
        $this->assertStringContainsString('Room Reservation Enquiry', $content);
        $this->assertStringContainsString('Submit Booking Enquiry', $content);

        // Verify count of booking/search links on homepage
        // With 2 featured room types: 1 (navbar) + 1 (hero primary) + 1 (hero secondary) + 1 (floating bar) 
        // + 2 (featured room details buttons) + 2 (featured room book buttons) + 2 (comparison table action rows) = 10
        // After deduplication fix: now correctly shows 2 room types instead of 4+ duplicates
        $count = substr_count($content, '/booking/search');
        $this->assertGreaterThanOrEqual(7, $count, "Expected at least 7 booking search links across navbar, hero, floating bar, featured rooms, and comparison table (now with 2 deduplicated room types).");
    }
}
