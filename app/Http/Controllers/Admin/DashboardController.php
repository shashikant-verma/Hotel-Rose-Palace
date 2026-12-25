<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\GalleryImage;
use App\Models\BanquetBooking;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with PMS statistics
     */
    public function index()
    {
        $today = today();

        // Initialize default stats to prevent errors if DB is unreachable
        $stats = $this->getDefaultStats();
        $todayArrivals = [];
        $todayDepartures = [];
        $recentEnquiries = [];
        $allRooms = [];
        $roomTypes = [];
        $upcomingBanquets = [];
        $enquiriesByStatus = [];
        $enquiriesByRoomType = [];
        $enquiriesTrend = [];

        try {
            // Test database connection
            DB::connection()->getPDO();

            // PMS & Hotel KPI statistics - with optimized queries
            $stats['total_enquiries'] = Enquiry::count();
            $stats['new_enquiries'] = Enquiry::where('status', 'new')->count();
            $stats['total_rooms'] = Room::count();
            $stats['available_rooms'] = Room::where('is_available', true)->count();
            $stats['clean_available_rooms'] = Room::where('is_available', true)
                ->where('housekeeping_status', 'clean')->count();
            $stats['dirty_rooms'] = Room::where('housekeeping_status', 'dirty')->count();
            $stats['maintenance_rooms'] = Room::where('housekeeping_status', 'maintenance')->count();
            $stats['today_checkins'] = Enquiry::whereDate('check_in_date', $today)
                ->whereIn('status', ['confirmed', 'booking_confirmed', 'checked_in'])->count();
            $stats['today_checkouts'] = Enquiry::whereDate('check_out_date', $today)
                ->whereIn('status', ['checked_in', 'checked_out'])->count();
            $stats['active_inhouse_guests'] = Enquiry::where('status', 'checked_in')->count();
            $stats['monthly_revenue'] = Enquiry::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)->sum('paid_amount') + 
                BanquetBooking::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)->sum('advance_paid');
            $stats['total_room_types'] = RoomType::count();
            $stats['gallery_images'] = GalleryImage::count();
            $stats['upcoming_banquets_count'] = BanquetBooking::where('event_date', '>=', $today)
                ->whereIn('status', ['confirmed', 'tentative'])->count();
            $stats['total_contact_messages'] = ContactMessage::count();
            $stats['new_contact_messages'] = $this->getNewContactMessagesCount();

            // Today's arrivals for front desk quick action
            $todayArrivals = Enquiry::with(['roomType', 'room'])
                ->whereDate('check_in_date', $today)
                ->whereIn('status', ['confirmed', 'booking_confirmed', 'contacted', 'availability_confirmed', 'checked_in'])
                ->orderBy('check_in_date')
                ->take(8)
                ->get();

            // Today's departures for front desk quick checkout
            $todayDepartures = Enquiry::with(['roomType', 'room'])
                ->whereDate('check_out_date', $today)
                ->whereIn('status', ['checked_in', 'checked_out'])
                ->orderBy('check_out_date')
                ->take(8)
                ->get();

            // Recent enquiries (last 6)
            $recentEnquiries = Enquiry::with(['roomType', 'room'])
                ->latest()
                ->take(6)
                ->get();

            // Available rooms for walk-in modal dropdown
            $allRooms = Room::with('roomType')->orderBy('room_number')->get();
            $roomTypes = RoomType::where('is_active', true)->orderBy('name')->get();

            // Upcoming banquets
            $upcomingBanquets = BanquetBooking::where('event_date', '>=', $today)
                ->where('status', 'confirmed')
                ->orderBy('event_date', 'asc')
                ->take(5)
                ->get();

            // Enquiries by status
            $enquiriesByStatus = Enquiry::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();

            // Enquiries by room type (top 5)
            $enquiriesByRoomType = Enquiry::select('room_type_id', DB::raw('count(*) as count'))
                ->with('roomType:id,name')
                ->groupBy('room_type_id')
                ->orderByDesc('count')
                ->take(5)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->roomType->name ?? 'Unknown' => $item->count];
                });

            // Recent enquiries trend (last 7 days)
            $enquiriesTrend = Enquiry::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('count(*) as count')
                )
                ->where('created_at', '>=', now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->pluck('count', 'date');

        } catch (\Exception $e) {
            // If database query fails, show dashboard with default stats
            session()->flash('warning', 'Some dashboard data could not be loaded. Please check your database connection.');
        }

        return view('admin.dashboard', compact(
            'stats',
            'todayArrivals',
            'todayDepartures',
            'recentEnquiries',
            'allRooms',
            'roomTypes',
            'upcomingBanquets',
            'enquiriesByStatus',
            'enquiriesByRoomType',
            'enquiriesTrend'
        ));
    }

    /**
     * Get default statistics
     */
    private function getDefaultStats()
    {
        return [
            'total_enquiries' => 0,
            'new_enquiries' => 0,
            'total_rooms' => 0,
            'available_rooms' => 0,
            'clean_available_rooms' => 0,
            'dirty_rooms' => 0,
            'maintenance_rooms' => 0,
            'today_checkins' => 0,
            'today_checkouts' => 0,
            'active_inhouse_guests' => 0,
            'monthly_revenue' => 0,
            'total_room_types' => 0,
            'gallery_images' => 0,
            'upcoming_banquets_count' => 0,
            'total_contact_messages' => 0,
            'new_contact_messages' => 0,
        ];
    }

    /**
     * Get new contact messages count
     * Handles both old and new schema (with and without status column)
     */
    private function getNewContactMessagesCount()
    {
        try {
            // Check if status column exists first
            $columns = DB::getSchemaBuilder()->getColumnListing('contact_messages');
            
            if (in_array('status', $columns)) {
                // New schema with status column
                return ContactMessage::where('status', 'new')
                    ->orWhere(function($q) {
                        $q->whereNull('status')->where('is_read', false);
                    })
                    ->count();
            } else {
                // Old schema without status column - use is_read
                return ContactMessage::where('is_read', false)->count();
            }
        } catch (\Throwable $e) {
            // Fallback: try old schema first
            try {
                return ContactMessage::where('is_read', false)->count();
            } catch (\Throwable $e2) {
                return 0;
            }
        }
    }
}

