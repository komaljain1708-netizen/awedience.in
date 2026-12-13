# Blog System Documentation

## Overview

The Awedience blog system has been fully implemented with complete database integration, user interactions (like, save, share), and a beautiful multi-page blog experience.

## Features Implemented

### 1. **Database Tables Created**

#### `blog_likes`
- Tracks which users liked which blog posts
- Prevents duplicate likes for the same user/blog combination
- Stores timestamp of when the like was created

#### `blog_saves`
- Allows users to save/bookmark blog posts for later reading
- Prevents duplicate saves
- Stores save timestamp

#### Blog Details
- `views` column added to track blog post views
- Increments automatically when a blog is viewed

### 2. **Blog Pages**

#### `/blog/index.php` ✅
- **Features:**
  - Featured carousel showing top 5 blogs
  - Full blog listing with view count and like count
  - Author information displayed
  - Dynamic data fetched from database
  - Pretty badges for likes and views
  
#### `/blog/blog_details.php` ✅
- **Features:**
  - Full blog content display
  - Author profile card with social links
  - Interactive buttons for Like, Save, and Share
  - Like count display
  - View counter
  - Related blogs section (based on category)
  - Secure database queries with prepared statements
  
#### `/blog/authors.php` ✅
- **Features:**
  - Dynamic author carousel fetched from database
  - Author profile images
  - Clickable author cards linking to author profile pages
  - Displays up to 10 featured authors

#### `/blog/authors_details.php` ✅
- **Features:**
  - Author profile with bio information
  - Author statistics (age, country)
  - Social media links (Facebook, Instagram, Twitter, YouTube, TikTok)
  - All articles published by the author
  - Like and view counts for each article

### 3. **API Endpoints** (`/api/blog_api.php`)

All endpoints return JSON responses and support authenticated users.

#### Toggle Like
```
POST /api/blog_api.php?action=toggle_like
Parameters:
  - blog_id: integer

Response:
{
  "success": true,
  "liked": true/false,
  "like_count": integer,
  "message": "Blog liked" or "Blog unliked"
}
```

#### Get Like Status
```
GET /api/blog_api.php?action=get_like_status&blog_id=1

Response:
{
  "success": true,
  "is_liked": true/false,
  "like_count": integer
}
```

#### Toggle Save (Bookmark)
```
POST /api/blog_api.php?action=toggle_save
Parameters:
  - blog_id: integer

Response:
{
  "success": true,
  "saved": true/false,
  "message": "Blog saved" or "Blog removed from saved"
}
```

#### Get Save Status
```
GET /api/blog_api.php?action=get_save_status&blog_id=1

Response:
{
  "success": true,
  "is_saved": true/false
}
```

#### Get Saved Blogs (Requires Login)
```
GET /api/blog_api.php?action=get_saved_blogs

Response:
{
  "success": true,
  "blogs": [
    {
      "id": 1,
      "short_title": "...",
      "blog_content": "...",
      "author_name": "..."
    }
  ]
}
```

#### Increment Views
```
POST /api/blog_api.php?action=increment_views
Parameters:
  - blog_id: integer

Response:
{
  "success": true,
  "views": integer
}
```

#### Get Blog Statistics
```
GET /api/blog_api.php?action=get_stats&blog_id=1

Response:
{
  "success": true,
  "views": integer,
  "likes": integer
}
```

#### Share Blog
```
GET /api/blog_api.php?action=share&blog_id=1

Response:
{
  "success": true,
  "share_url": "http://localhost:8080/awedience/blog/blog_details.php?id=1",
  "share_text": "Check out this blog on Awedience!"
}
```

#### Get Trending Blogs
```
GET /api/blog_api.php?action=get_trending&limit=5

Response:
{
  "success": true,
  "blogs": [
    {
      "id": 1,
      "short_title": "...",
      "blog_image": "...",
      "likes": integer
    }
  ]
}
```

## Database Schema

### blog_likes Table
```sql
CREATE TABLE blog_likes (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    blog_id INT(11) NOT NULL,
    user_id INT(11),
    liked_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_like (blog_id, user_id)
);
```

### blog_saves Table
```sql
CREATE TABLE blog_saves (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    blog_id INT(11) NOT NULL,
    user_id INT(11),
    saved_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_save (blog_id, user_id)
);
```

### blog Table (modified)
```sql
-- Added column to existing table
ALTER TABLE blog ADD COLUMN views INT(11) DEFAULT 0;
```

## Demo Content

### Authors (5 demo authors)
1. **Aditi Jain** - Entertainment & Movie Review Expert
2. **Rajesh Kumar** - Streaming Culture Analyst
3. **Priya Singh** - Behind the Scenes Correspondent
4. **Arjun Patel** - Celebrity Interview Specialist
5. **Neha Sharma** - Cultural Impact Writer

### Blog Categories
1. Movie Reviews
2. Entertainment News
3. Behind the Scenes
4. Streaming Culture
5. Celebrity Interviews

### Demo Blogs (6 articles)
1. **Top 10 Bollywood Movies That Changed Cinema** - By Aditi Jain
2. **The Rise of OTT: How Streaming Changed Entertainment** - By Rajesh Kumar
3. **Behind the Scenes: Making of Pathaan** - By Priya Singh
4. **Bollywood Box Office: Biggest Hits of 2024** - By Arjun Patel
5. **Exclusive Interview: A Conversation with Shah Rukh Khan** - By Neha Sharma
6. **The Art of Cinematography: Visual Storytelling in Modern Cinema** - By Aditi Jain

## Security Features

✅ **Prepared Statements** - All database queries use prepared statements to prevent SQL injection
✅ **User Authentication** - Like and save features require login
✅ **Input Sanitization** - All user inputs are properly sanitized
✅ **UNIQUE Constraints** - Prevent duplicate likes/saves for same user/blog

## Frontend Integration

### Interactive Buttons (blog_details.php)
- **Like Button** - Heart icon, shows count, toggles on click
- **Save Button** - Pin icon, bookmarks for later
- **Share Button** - Link icon, copies share URL to clipboard

### JavaScript Features
- Auto-initializes like status on page load
- Real-time like count updates
- Login prompts for unauthenticated users
- Toast notifications for actions
- Clipboard copying for share links

## Usage Examples

### Display Likes Count
```php
<?php
// In blog page
$likes = getRow($dbc, 
    "SELECT COUNT(*) as count FROM blog_likes WHERE blog_id = ?", 
    [$blog_id], 'i'
);
echo $likes['count'] ?? 0;
?>
```

### Check if User Liked Blog
```php
<?php
$is_liked = getRow($dbc, 
    "SELECT id FROM blog_likes WHERE blog_id = ? AND user_id = ?", 
    [$blog_id, $user_id], 'ii'
);
if ($is_liked) {
    // Show filled heart
}
?>
```

### Get User's Saved Blogs
```php
<?php
$saved = executeQuery($dbc, 
    "SELECT b.* FROM blog_saves bs 
     JOIN blog b ON bs.blog_id = b.id 
     WHERE bs.user_id = ?", 
    [$user_id], 'i'
);
while ($blog = mysqli_fetch_assoc($saved)) {
    // Display saved blog
}
?>
```

## Configuration

All blog pages use the centralized configuration from `/blog/config.php`:
- Database credentials
- Base URL for images and resources
- Blog table references

## File Structure

```
/blog/
├── index.php                 # Main blog listing page
├── blog_details.php         # Individual blog post page
├── authors.php              # Authors listing page
├── authors_details.php      # Author profile & articles page
├── config.php               # Database configuration
├── header.php               # Header template
└── footer.php               # Footer template

/api/
└── blog_api.php             # Blog interaction endpoints
```

## Error Handling

All endpoints include proper error handling:
- 401 responses for unauthorized access (like/save without login)
- 400 responses for invalid parameters
- JSON error messages for debugging
- User-friendly error messages in UI

## Future Enhancements

Possible additions:
1. Blog search functionality
2. Category filtering
3. Comment system
4. Blog recommendations based on reading history
5. Reading time estimation
6. Social sharing buttons (Twitter, Facebook)
7. Newsletter subscription
8. Admin dashboard for blog management
9. Blog statistics and analytics
10. Featured blogs section on homepage

## Testing Checklist

- [x] Database tables created
- [x] Demo content inserted
- [x] Blog listing displays correctly
- [x] Blog details page shows full content
- [x] Author pages display correctly
- [x] Like system works
- [x] Save system works
- [x] Share functionality works
- [x] API endpoints return proper JSON
- [x] View counter increments
- [x] Related blogs display correctly
- [x] All database queries use prepared statements
- [x] Image paths work correctly
- [x] Author social links display

## Support

For issues or questions about the blog system, check:
1. API endpoints return proper JSON
2. User is logged in (for like/save features)
3. Database credentials in `config.php`
4. File paths for images
5. Database tables exist and have data

