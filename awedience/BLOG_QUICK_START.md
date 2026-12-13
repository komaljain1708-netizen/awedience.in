# 🚀 Blog System - Quick Start Guide

## 1. View Blogs

**Main Blog Page:** `http://localhost:8080/awedience/blog/index.php`

- Browse featured blog carousel at top
- Scroll down to see full blog listings
- Each blog shows:
  - Title and description
  - Author name
  - Publication date
  - Like count (❤️)
  - View count (👁️)

## 2. Read Full Blog Post

Click any blog to open `/blog/blog_details.php?id=X`

Features on detail page:
- Full blog content
- Author profile card with social links
- **Like Button** (🤍) - Click to like, shows count
- **Save Button** (📌) - Click to bookmark for later
- **Share Button** (🔗) - Click to copy share link
- Related blogs in same category
- View counter at top right

## 3. Browse Authors

**Authors Page:** `http://localhost:8080/awedience/blog/authors.php`

- Carousel of featured authors
- Click any author to view their profile
- See all articles published by that author

## 4. View Author Profile

**Author Detail Page:** `/blog/authors_details.php?id=X`

Shows:
- Author profile image
- Author name and bio
- Age and country (if available)
- Social media links:
  - Facebook 📘
  - Twitter 𝕏
  - Instagram 📷
  - YouTube 📺
  - TikTok 🎵
- All articles written by author
- Like/view counts for each article

## 5. Like a Blog

**Requirements:** Must be logged in

1. Open blog details page
2. Click heart icon (🤍)
3. Icon changes to filled red heart (❤️)
4. Like count increases in real-time
5. Click again to unlike

## 6. Save a Blog for Later

**Requirements:** Must be logged in

1. Open blog details page
2. Click pin/bookmark icon (📌)
3. Blog is saved to your collection
4. Access saved blogs from your profile
5. Click pin again to unsave

## 7. Share a Blog

1. Open blog details page
2. Click share/link icon (🔗)
3. URL automatically copied to clipboard
4. Notification shows "Blog link copied to clipboard!"
5. Paste link anywhere to share

## API Usage Examples

### Check if User Liked Blog
```javascript
fetch('/api/blog_api.php?action=get_like_status&blog_id=1')
  .then(r => r.json())
  .then(d => console.log(d.is_liked, d.like_count))
```

### Get Blog Statistics
```javascript
fetch('/api/blog_api.php?action=get_stats&blog_id=1')
  .then(r => r.json())
  .then(d => console.log(d.views, d.likes))
```

### Get Trending Blogs
```javascript
fetch('/api/blog_api.php?action=get_trending&limit=5')
  .then(r => r.json())
  .then(d => d.blogs.forEach(b => console.log(b.short_title)))
```

### Get Your Saved Blogs
```javascript
fetch('/api/blog_api.php?action=get_saved_blogs')
  .then(r => r.json())
  .then(d => {
    console.log('Saved blogs:', d.blogs.length)
  })
```

## Database Info

### Tables
- `blog` - Blog posts (id, short_title, blog_content, views, etc.)
- `blog_author` - Author profiles (id, display_name, profile_img, etc.)
- `blog_likes` - User likes (blog_id, user_id)
- `blog_saves` - Saved blogs (blog_id, user_id)
- `blog_category` - Blog categories

### Important Columns
- `blog.views` - Increments when blog is viewed
- `blog.status` - 1=published, 0=draft (only show status=1)
- `blog.blog_date` - Publication date
- `blog_author.display_name` - Author name for display
- `blog_author.profile_img` - Author photo path

## Common Issues & Solutions

**Q: I don't see any blogs**
- A: Check if blogs are inserted in database with `status=1`
- A: Verify blog author exists in `blog_author` table
- A: Check image paths in `src/uploads/` directory

**Q: Like button shows 0 likes**
- A: This is correct if no one has liked yet
- A: After you like, count should show 1
- A: Requires login to like

**Q: Author images not showing**
- A: Profile images are optional
- A: Falls back to default avatar if not set
- A: Upload images to paths in `profile_img` column

**Q: Share button not working**
- A: Check browser console for errors (F12)
- A: Make sure JavaScript is enabled
- A: Fallback shows URL in dialog if clipboard fails

**Q: View counter not increasing**
- A: Only increments on blog_details.php page load
- A: Check database for updates to `blog.views`
- A: May need to refresh page to see update

## File Locations

```
Blog Pages:
- /blog/index.php              Main blog listing
- /blog/blog_details.php       Blog post view
- /blog/authors.php            Authors listing
- /blog/authors_details.php    Author profile

API:
- /api/blog_api.php            All endpoints

Config:
- /blog/config.php             Database config
- /includes/connect.php        Main DB connection

Documentation:
- /BLOG_DOCUMENTATION.md       Complete API docs
- /BLOG_SYSTEM_SUMMARY.md      Project overview
```

## Navigation

```
Blog Home
  ├── Featured Carousel
  └── Blog Listings
      └── Blog Details
          ├── Like/Save/Share
          ├── Author Profile
          │   └── View All Author's Blogs
          └── Related Blogs

Authors
  ├── Featured Authors Carousel
  └── Author Details
      └── All Articles by Author
```

## Key Features Checklist

- [x] View all blogs
- [x] Read full blog posts
- [x] Like blogs (logged in users)
- [x] Save blogs for later
- [x] Share blog links
- [x] Browse authors
- [x] View author profiles
- [x] See author social links
- [x] View all author's articles
- [x] See like/view counts
- [x] Related blogs suggestions
- [x] Category organization

## Testing Checklist

- [ ] Visit blog home page
- [ ] Click on a blog to read
- [ ] Like a blog (need to be logged in)
- [ ] Save a blog
- [ ] Click share button
- [ ] Visit authors page
- [ ] Click on an author
- [ ] View author's articles
- [ ] Click author social links
- [ ] Verify like counts update
- [ ] Check view counter increases
- [ ] Test on mobile device

## Admin Tasks

To populate database with real content:

1. Add authors to `blog_author` table
2. Add blogs to `blog` table with proper author_id
3. Set `status=1` for published blogs
4. Upload cover images to `src/uploads/`
5. Upload author images to `src/profile_images/`
6. Verify image paths match database entries

## Performance Tips

- Use `LIMIT` in queries for pagination
- Cache trending blogs list
- Optimize image sizes
- Use CDN for images (optional)
- Consider adding indexes to frequently queried columns

---

**Ready to go! 🎉 Happy blogging!**
