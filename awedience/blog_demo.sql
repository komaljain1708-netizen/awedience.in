-- Add demo authors
INSERT IGNORE INTO blog_author (id, first_name, last_name, display_name, email_id, added_date) VALUES
(3, 'Aditi', 'Jain', 'Aditi Jain', 'aditi@awedience.com', NOW()),
(4, 'Rajesh', 'Kumar', 'Rajesh Kumar', 'rajesh@awedience.com', NOW()),
(5, 'Neha', 'Sharma', 'Neha Sharma', 'neha@awedience.com', NOW());

-- Add demo blogs
INSERT INTO blog (blog_author_id, category_id, short_title, short_desc, blog_image, blog_date, blog_content, status) VALUES
(1, 1, 'Top 10 Bollywood Movies That Changed Cinema', 'Explore the most influential Bollywood films revolutionizing Indian cinema', 'src/uploads/bollywood.jpg', DATE_SUB(NOW(), INTERVAL 2 DAY), 'Bollywood has shaped world cinema with iconic films.', 1),
(2, 4, 'The Rise of OTT: How Streaming Changed Entertainment', 'The streaming revolution transformed content consumption globally', 'src/uploads/ott.jpg', DATE_SUB(NOW(), INTERVAL 4 DAY), 'OTT platforms revolutionized entertainment delivery.', 1),
(3, 3, 'Behind the Scenes: Making of Bollywood Blockbusters', 'Exclusive look at how blockbuster films are created', 'src/uploads/behindscenes.jpg', DATE_SUB(NOW(), INTERVAL 7 DAY), 'The making process involves creativity and hard work.', 1);
