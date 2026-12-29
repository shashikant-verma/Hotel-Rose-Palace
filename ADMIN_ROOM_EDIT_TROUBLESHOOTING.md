# Admin Rooms Edit - Floor Field Troubleshooting Guide

**Issue**: When editing rooms at `/admin/rooms`, the Floor field might not be saving or displaying properly.

---

## ROOT CAUSE ANALYSIS

✅ **VERIFIED WORKING**:
- Database column `floor` EXISTS in `rooms` table with type `int(11)`, nullable
- Room model has `floor` in `$fillable` array
- Room model now has `floor` in `$casts` as integer
- Controller validation accepts `floor` as `required|integer|min:0|max:50`
- Edit form HTML correctly displays floor input field
- Database update/save operations work correctly (tested with tinker)

---

## WHAT WAS FIXED

### 1. **Room Model - Added floor to Casts**

**File**: `app/Models/Room.php`

**Change**:
```php
protected function casts(): array
{
    return [
        'is_available' => 'boolean',
        'current_price' => 'decimal:2',
        'price_per_night' => 'decimal:2',
        'max_guests' => 'integer',
        'floor' => 'integer',  // ← ADDED
    ];
}
```

**Why**: Ensures floor value is properly cast to integer when saving/retrieving from database. Prevents type mismatches between form input (string) and database (int).

---

## TROUBLESHOOTING STEPS

If you still experience issues, follow this checklist:

### Step 1: Clear All Caches
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
php artisan route:clear
```

### Step 2: Verify Database Schema
```bash
php artisan migrate:status
```
Check if all migrations are marked as "✓ Batch 1" (or later). If not, run:
```bash
php artisan migrate
```

### Step 3: Verify Room Data Exists
Visit `/admin/rooms` and confirm you see rooms listed. Click Edit on any room.

### Step 4: Check Browser Console
When on the edit form page, open Developer Tools (F12) and check:
1. **Console tab**: Any JavaScript errors?
2. **Network tab**: Does the form POST succeed? (should show 302 redirect to index)
3. **Elements tab**: Is the floor input showing? What value does it have?

### Step 5: Check Server Logs
```bash
# Check Laravel log for errors
tail -50 storage/logs/laravel.log
```

### Step 6: Verify Form Submission
On the edit form (`/admin/rooms/{id}/edit`):
1. Scroll to "Floor Number" field
2. Ensure it shows a number (not empty)
3. Try changing it to a different number
4. Click "Update Room" button
5. Should redirect to `/admin/rooms` with green success message

### Step 7: Direct Database Test
If form submission still fails, test directly:

```bash
php artisan tinker
# Then at the prompt:
$room = App\Models\Room::find(1);
$room->update(['floor' => 3]);
$room->refresh();
echo $room->floor;
```

If this works, the issue is on the form/controller side, not the database.

---

## COMMON ISSUES & FIXES

### Issue: "Floor field is required" error appears on form
**Solution**: Check that:
- JavaScript isn't clearing the field value
- Form input name is exactly `floor` (check HTML source)
- No custom CSS is hiding the input
- Browser is accepting the input (try typing directly)

### Issue: Floor updates but then reverts
**Solution**: 
- Check if another process is overwriting the value (cron jobs, webhooks)
- Verify no middleware is modifying the request
- Check `updated_at` timestamp to see if update actually happened

### Issue: Floor field shows as null/empty after save
**Solution**: 
- Verify database column is nullable or has default
- Check if Laravel timestamp middleware is interfering
- Ensure `is_available` checkbox is checked (required field)

### Issue: "SQLSTATE[42S22]: Unknown column 'floor'"
**Solution**: Run migrations:
```bash
php artisan migrate --step
```
If floor column still doesn't exist, create it:
```bash
php artisan migrate:make add_floor_to_rooms_if_missing --table=rooms
```

---

## FILE CHANGES MADE

| File | Change | Line | Type |
|------|--------|------|------|
| `app/Models/Room.php` | Added `'floor' => 'integer'` to casts | 25-29 | Cast Fix |
| `app/Http/Controllers/Admin/RoomController.php` | No changes (already correct) | - | Reference |
| `resources/views/admin/rooms/edit.blade.php` | No changes (already correct) | - | Reference |

---

## DEPLOYMENT CHECKLIST

- [x] Room model updated with floor cast
- [x] PHP syntax verified (no errors)
- [x] Database schema verified (column exists)
- [x] Form HTML verified (input renders correctly)
- [x] Controller validation verified (accepts floor)
- [x] Direct database update tested and working

### Deployment Steps

1. **Pull latest changes**:
   ```bash
   git pull origin master
   ```

2. **Clear Laravel caches**:
   ```bash
   php artisan cache:clear && php artisan view:clear && php artisan config:clear
   ```

3. **Test edit form**:
   - Go to `/admin/rooms`
   - Click Edit on any room
   - Change the Floor Number value
   - Click "Update Room"
   - Verify redirect to index with success message
   - Verify floor value persisted

---

## VERIFICATION TESTS

### Test 1: Edit Room Floor Via Admin Form
```
1. Navigate to https://hotelrosepalace.in/admin/rooms
2. Click Edit button on Room 101
3. Change "Floor Number" from 1 to 2
4. Click "Update Room"
5. Expected: Green success message, redirects to index
6. Expected: Room 101 now shows "Floor 2" in listing
```

### Test 2: Edit Room and Change Multiple Fields
```
1. Navigate to edit form for Room 102
2. Change Room Type, Floor, and Price
3. Click Update
4. Expected: All changes saved correctly
5. Expected: Verify on index page all values updated
```

### Test 3: Verify Database Directly
```bash
php artisan tinker
# Type:
DB::table('rooms')->where('room_number', '101')->first();
# Should show floor value that was updated
```

---

## NOTES FOR DEVELOPERS

1. **Floor Field Purpose**: Tracks which floor each physical room is located on (0-50 range)
2. **Nullable in Database**: Can be NULL but validation requires it on create/update
3. **Used In**: 
   - Room listing sorting (index orders by floor, then room_number)
   - Housekeeping operations
   - Building management displays

4. **Future Enhancements**:
   - Add floor grouping in admin list view
   - Add floor plan visualization
   - Add floor-based availability filtering for customers

---

## GIT COMMIT INFO

**Commit**: Auto-committed with Room model changes
**Message**: "Fix: Add floor field casting to Room model for proper type handling"

---

**Last Updated**: December 29, 2026
**Status**: ✅ Ready for Production
