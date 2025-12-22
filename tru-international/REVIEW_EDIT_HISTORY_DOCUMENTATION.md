# Review Edit History & Broker Reply System Documentation

## Overview

This document provides a comprehensive overview of the review edit history tracking system and broker reply functionality implemented in the TradersUnited rating board platform.

---

## Table of Contents

1. [Review Edit History System](#review-edit-history-system)
2. [Database Schema](#database-schema)
3. [Broker Reply System](#broker-reply-system)
4. [User Interface](#user-interface)
5. [API Endpoints](#api-endpoints)
6. [Implementation Details](#implementation-details)

---

## Review Edit History System

### Purpose

The review edit history system tracks all changes made to user reviews, allowing users and administrators to view the complete revision history of any review. This provides transparency and accountability for review modifications.

### Features

- ✅ **Automatic History Tracking**: Every time a user edits their review, the previous state is automatically saved to history
- ✅ **Card-Based Display**: History entries are displayed in an intuitive card-based layout
- ✅ **Visual Indicators**: Color-coded ratings and status badges for easy identification
- ✅ **Chronological Order**: History entries are sorted by edit date (newest first)
- ✅ **Accessible from Multiple Pages**: Available on user reviews page, single review page, and company listing page

---

## Database Schema

### Table: `rating_board_companies_reviews_history`

This table stores the complete history of all review edits.

#### Table Structure

```sql
CREATE TABLE `rating_board_companies_reviews_history` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `review_id` BIGINT UNSIGNED NOT NULL,
    `user_id` BIGINT UNSIGNED NOT NULL,
    
    -- Review content fields (stores the PREVIOUS state before edit)
    `review_title` VARCHAR(500) NULL,
    `review_body` LONGTEXT NULL,
    `rating` TINYINT NULL,
    `is_ongoing` BOOLEAN NULL,
    `experience_start` DATE NULL,
    `experience_end` DATE NULL,
    `file_dispute` BOOLEAN NULL,
    `is_anonymous` BOOLEAN NULL,
    
    -- Metadata
    `edited_date` DATETIME NULL,
    `edited_by_user_id` BIGINT UNSIGNED NULL
);
```

#### Field Descriptions

| Field | Type | Description |
|-------|------|-------------|
| `id` | BIGINT | Primary key, auto-increment |
| `review_id` | BIGINT | Foreign key to `rating_board_companies_reviews.id` |
| `user_id` | BIGINT | The user who owns the review |
| `review_title` | VARCHAR(500) | Previous review title before edit |
| `review_body` | LONGTEXT | Previous review body text before edit |
| `rating` | TINYINT | Previous rating (1-5) before edit |
| `is_ongoing` | BOOLEAN | Previous ongoing status before edit |
| `experience_start` | DATE | Previous experience start date |
| `experience_end` | DATE | Previous experience end date |
| `file_dispute` | BOOLEAN | Previous dispute filing status |
| `is_anonymous` | BOOLEAN | Previous anonymous status |
| `edited_date` | DATETIME | Timestamp when this edit was made |
| `edited_by_user_id` | BIGINT | User ID who made the edit |

#### Relationships

- **One-to-Many**: One review can have many history entries
- **Belongs To**: Each history entry belongs to one review (`review_id`)
- **Belongs To**: Each history entry tracks who made the edit (`edited_by_user_id`)

---

## Broker Reply System

### Overview

The broker reply system allows company administrators to respond to user reviews, providing a way for companies to address concerns, thank customers, or provide additional information.

### Database Table: `rating_board_companies_reviews_replies`

```sql
CREATE TABLE `rating_board_companies_reviews_replies` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `review_id` BIGINT UNSIGNED NOT NULL,
    `company_id` BIGINT UNSIGNED NOT NULL,
    `reply_text` LONGTEXT NOT NULL,
    `created_by_user_id` BIGINT UNSIGNED NULL,
    `delete_flg` BOOLEAN DEFAULT 0,
    `created_date` DATETIME NULL,
    `created_user` BIGINT UNSIGNED NULL,
    `updated_date` DATETIME NULL,
    `updated_user` BIGINT UNSIGNED NULL
);
```

### Features

- ✅ **Company Branding**: Replies display company logo and name
- ✅ **Visual Distinction**: Replies have a distinct design (light gray background, blue left border)
- ✅ **Timestamp Display**: Shows relative time (e.g., "2 days ago")
- ✅ **Multiple Replies**: Supports multiple replies per review
- ✅ **Soft Delete**: Uses `delete_flg` for soft deletion

### Display Locations

Broker replies are displayed on:
1. **Company Reviews Listing Page** (`/rating-board/companies/{company}`)
2. **Single Review Page** (`/rating-board/companies/{company}/{reviewId}`)
3. **User Reviews Page** (`/user/reviews`)

---

## User Interface

### History Button

The history button appears as a clock icon (⏰) next to the review timestamp on all review pages:

- **Location**: Top-right corner of each review card, next to the "time ago" text
- **Styling**: Transparent background, gray icon (#6c757d)
- **Hover Effect**: Light gray background with darker icon color
- **Tooltip**: "View Edit History" on hover

### History Modal

The history modal displays edit history in a card-based layout:

#### Modal Features

- **Responsive Design**: Max width 800px, adapts to screen size
- **Scrollable Content**: Max height 90vh with vertical scrolling
- **Loading Spinner**: Animated blue spinner while fetching data
- **Empty State**: Message when no history exists

#### Card Design

Each history entry is displayed as a card with:

1. **Card Header**:
   - Rating with color-coded star (green/yellow/orange/red based on rating)
   - Status badges (Ongoing, Dispute, Anonymous)
   - Review title in blue
   - Edit date in the top-right corner

2. **Card Body**:
   - Review body preview (first 150 characters)
   - Full text with proper line spacing

3. **Card Footer** (if applicable):
   - Experience start date
   - Experience end date (if not ongoing)

#### Color Coding

Rating colors match the review system:
- **5.0**: Green (#008f4c)
- **4.0**: Light Green (#7fcf3f)
- **3.0**: Yellow (#e6d12a)
- **2.0**: Orange (#ef8a00)
- **1.0**: Red (#d34343)

---

## API Endpoints

### Public Endpoints

#### Get Review History

```
GET /rating-board/companies/{companyDirectory}/{reviewId}/history
```

**Description**: Retrieves the edit history for a specific review (public access)

**Parameters**:
- `companyDirectory` (string): Company directory/slug
- `reviewId` (string): Hashed review ID

**Response**:
```json
{
    "success": true,
    "history": [
        {
            "id": 1,
            "review_title": "Previous Title",
            "review_body": "Previous review text...",
            "rating": 4,
            "is_ongoing": false,
            "experience_start": "2024-01-01",
            "experience_end": "2024-12-31",
            "file_dispute": false,
            "is_anonymous": false,
            "edited_date": "2024-12-18 10:30:00",
            "edited_by_user_id": 123
        }
    ]
}
```

### Authenticated Endpoints

#### Get Review History (User)

```
GET /user/reviews/{reviewId}/history
```

**Description**: Retrieves edit history for a review owned by the authenticated user

**Authentication**: Required

**Parameters**:
- `reviewId` (string): Hashed review ID

**Response**: Same format as public endpoint

---

## Implementation Details

### Models

#### `rating_board_companies_reviews_history`

**Location**: `app/Models/rating_board_companies_reviews_history.php`

**Relationships**:
```php
public function review()
{
    return $this->belongsTo(rating_board_companies_reviews::class, 'review_id', 'id');
}

public function editedBy()
{
    return $this->belongsTo(User::class, 'edited_by_user_id', 'id');
}
```

#### `rating_board_companies_reviews`

**Updated Relationships**:
```php
public function history()
{
    return $this->hasMany(rating_board_companies_reviews_history::class, 'review_id', 'id')
                ->orderBy('edited_date', 'desc');
}
```

### Controllers

#### `publicPageController::getReviewHistoryPublic()`

**Location**: `app/Http/Controllers/publicPageController.php`

**Functionality**:
- Validates review exists and belongs to the specified company
- Fetches history entries ordered by edit date (descending)
- Returns JSON response with history data

#### `privatePageController::getReviewHistory()`

**Location**: `app/Http/Controllers/privatePageController.php`

**Functionality**:
- Verifies user owns the review
- Fetches and returns history entries
- Requires authentication

#### `privatePageController::updateReview()`

**Updated Functionality**:
- **Before Update**: Saves current review state to history table
- **After History Save**: Updates the review with new values
- Ensures complete history tracking

### Views

#### User Reviews Page
- **File**: `resources/views/pages/user/components/dashboard/reviews.blade.php`
- **History Button**: In review card actions (Edit/Delete buttons)
- **Modal**: Card-based history display

#### Single Review Page
- **File**: `resources/views/pages/rating-view-single-review.blade.php`
- **History Button**: Next to review timestamp in header
- **Modal**: Card-based history display

#### Company Reviews Listing
- **File**: `resources/views/pages/rating-view-company.blade.php`
- **History Button**: Next to review timestamp in header
- **Modal**: Card-based history display
- **Event Handling**: Prevents navigation when clicking history button

### JavaScript Functions

#### `showReviewHistory(reviewId, companyDirectory)`

**Functionality**:
1. Opens the history modal
2. Displays loading spinner
3. Fetches history from API
4. Renders history cards
5. Handles errors gracefully

#### `closeHistoryModal()`

**Functionality**:
- Closes the history modal
- Resets modal state

### CSS Animations

#### Spinner Animation

```css
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
```

Used for loading spinner in history modal.

---

## Data Flow

### Review Edit Process

```
1. User clicks "Edit" button on review
2. User modifies review fields
3. User submits changes
4. Controller receives update request
5. Controller saves CURRENT state to history table
6. Controller updates review with NEW values
7. Review is saved with updated timestamp
8. Success response returned to user
```

### History Display Process

```
1. User clicks history button (clock icon)
2. Modal opens with loading spinner
3. JavaScript fetches history from API
4. API queries history table for review_id
5. History entries returned (ordered by date DESC)
6. JavaScript renders cards for each entry
7. Cards display previous review states
```

---

## Migration

### Creating the History Table

**Migration File**: `database/migrations/2025_12_18_082427_create_rating_board_companies_reviews_history_table.php`

**To Run**:
```bash
php artisan migrate
```

**Note**: The migration includes a check to prevent duplicate table creation if it already exists.

---

## Best Practices

### History Tracking

1. **Always Save Before Update**: History is saved BEFORE the review is updated to preserve the previous state
2. **Complete State Capture**: All review fields are saved, not just changed fields
3. **Chronological Order**: History entries are always ordered by `edited_date DESC` (newest first)
4. **Soft Delete Support**: History entries are not deleted when reviews are soft-deleted

### Performance Considerations

1. **Eager Loading**: History is loaded on-demand, not with every review query
2. **Indexed Queries**: `review_id` should be indexed for fast history lookups
3. **Pagination**: Consider adding pagination if history grows very large
4. **Caching**: History data could be cached for frequently viewed reviews

---

## Future Enhancements

### Potential Improvements

1. **History Comparison**: Allow users to compare two history versions side-by-side
2. **Diff View**: Show what changed between versions (highlight additions/deletions)
3. **Restore Functionality**: Allow users to restore a previous version
4. **History Pagination**: Add pagination for reviews with many edits
5. **Export History**: Allow users to export review history as PDF/CSV
6. **Admin View**: Enhanced history view for administrators with additional metadata

---

## Files Modified/Created

### New Files

1. `database/migrations/2025_12_18_082427_create_rating_board_companies_reviews_history_table.php`
2. `app/Models/rating_board_companies_reviews_history.php`
3. `REVIEW_EDIT_HISTORY_DOCUMENTATION.md` (this file)

### Modified Files

1. `app/Http/Controllers/publicPageController.php`
   - Added `getReviewHistoryPublic()` method
   - Updated `ratingViewSingleReview()` to load replies

2. `app/Http/Controllers/privatePageController.php`
   - Added `getReviewHistory()` method
   - Updated `updateReview()` to save history before updating
   - Updated `reviews()` to load replies

3. `app/Models/rating_board_companies_reviews.php`
   - Added `history()` relationship

4. `routes/web.php`
   - Added public history route
   - Added authenticated history route

5. `resources/views/pages/user/components/dashboard/reviews.blade.php`
   - Added history button
   - Added history modal
   - Added JavaScript functions
   - Added spinner CSS animation

6. `resources/views/pages/rating-view-single-review.blade.php`
   - Added history button
   - Added history modal
   - Added JavaScript functions
   - Added spinner CSS animation
   - Added broker reply display

7. `resources/views/pages/rating-view-company.blade.php`
   - Added history button
   - Added history modal
   - Added JavaScript functions
   - Added spinner CSS animation
   - Added broker reply display

---

## Testing Checklist

### History Tracking

- [ ] Edit a review and verify history entry is created
- [ ] Edit review multiple times and verify all versions are saved
- [ ] Verify history entries are ordered correctly (newest first)
- [ ] Verify all review fields are captured in history

### UI/UX

- [ ] History button appears on all review pages
- [ ] History button opens modal without navigation
- [ ] Loading spinner displays while fetching
- [ ] History cards display correctly
- [ ] Empty state shows when no history exists
- [ ] Error messages display correctly

### API

- [ ] Public history endpoint works for any review
- [ ] Authenticated history endpoint requires ownership
- [ ] History endpoint returns correct data structure
- [ ] History endpoint handles non-existent reviews

### Broker Replies

- [ ] Broker replies display on company listing page
- [ ] Broker replies display on single review page
- [ ] Broker replies display on user reviews page
- [ ] Reply styling is consistent across all pages

---

## Support & Maintenance

### Common Issues

1. **History Not Saving**: Check that `updateReview()` method saves history before updating
2. **History Not Displaying**: Verify route order (history route must come before single review route)
3. **Modal Not Opening**: Check JavaScript console for errors, verify event propagation is stopped
4. **Spinner Not Animating**: Verify CSS `@keyframes spin` is defined

### Database Maintenance

- **Cleanup**: Consider archiving old history entries (>1 year) to maintain performance
- **Backup**: Include history table in regular database backups
- **Monitoring**: Monitor table size and query performance

---

## Conclusion

The review edit history system provides complete transparency for review modifications, while the broker reply system enables companies to engage with customer feedback. Both features enhance the credibility and usefulness of the rating board platform.

For questions or issues, refer to the implementation files or contact the development team.

---

**Last Updated**: December 18, 2025  
**Version**: 1.0

