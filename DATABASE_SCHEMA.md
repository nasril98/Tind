# TindApp Database Schema

## Overview

TindApp uses MySQL 8.0+ with the following tables:

---

## Table: `people`

Stores information about all users/profiles in the dating app.

### Columns

| Column | Type | Constraints | Description |
|--------|------|-----------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| name | VARCHAR(255) | NOT NULL | Person's full name |
| age | INT | NOT NULL | Person's age |
| location | VARCHAR(255) | NOT NULL | Person's location/city |
| like_count | INT | DEFAULT 0, NOT NULL | Total number of likes received |
| created_at | TIMESTAMP | NULL | Record creation timestamp |
| updated_at | TIMESTAMP | NULL | Record last update timestamp |

### Indexes
- Primary Key: `id`

### Relationships
- Has Many: `pictures`
- Has Many: `likes`

### Example Data
```sql
INSERT INTO people (name, age, location, like_count) VALUES
('Alice Johnson', 25, 'New York', 0),
('Sarah Williams', 23, 'Los Angeles', 0),
('Emma Davis', 26, 'Chicago', 0);
```

---

## Table: `pictures`

Stores profile pictures for each person. Each person can have multiple pictures.

### Columns

| Column | Type | Constraints | Description |
|--------|------|-----------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| person_id | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to people table |
| image_path | VARCHAR(255) | NOT NULL | Local storage path |
| image_url | VARCHAR(255) | NOT NULL | Public URL of the image |
| order | INT | DEFAULT 0, NOT NULL | Display order of pictures |
| created_at | TIMESTAMP | NULL | Record creation timestamp |
| updated_at | TIMESTAMP | NULL | Record last update timestamp |

### Indexes
- Primary Key: `id`
- Foreign Key: `person_id` → `people(id)` ON DELETE CASCADE
- Index: `person_id`

### Relationships
- Belongs To: `person`

### Constraints
- Foreign Key on `person_id` with CASCADE DELETE

### Example Data
```sql
INSERT INTO pictures (person_id, image_url, image_path, order) VALUES
(1, 'https://example.com/alice1.jpg', 'pictures/1/1.jpg', 0),
(1, 'https://example.com/alice2.jpg', 'pictures/1/2.jpg', 1),
(2, 'https://example.com/sarah1.jpg', 'pictures/2/1.jpg', 0);
```

---

## Table: `likes`

Tracks which users have liked which people.

### Columns

| Column | Type | Constraints | Description |
|--------|------|-----------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| user_id | BIGINT UNSIGNED | FOREIGN KEY, NULL | Reference to users table (for authenticated users) |
| person_id | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL | Reference to people table |
| session_id | VARCHAR(255) | NULL | Session ID for anonymous users |
| created_at | TIMESTAMP | NULL | Like creation timestamp |
| updated_at | TIMESTAMP | NULL | Record update timestamp |

### Indexes
- Primary Key: `id`
- Foreign Key: `user_id` → `users(id)` ON DELETE CASCADE
- Foreign Key: `person_id` → `people(id)` ON DELETE CASCADE
- Unique Constraint: `(user_id, person_id)`
- Index: `person_id`

### Relationships
- Belongs To: `person`
- Belongs To: `user` (optional)

### Constraints
- Foreign Key on `person_id` with CASCADE DELETE
- Foreign Key on `user_id` with CASCADE DELETE (nullable)
- Unique combination of (user_id, person_id) to prevent duplicate likes

### Example Data
```sql
INSERT INTO likes (user_id, person_id, session_id, created_at) VALUES
(NULL, 1, 'session_xyz123', NOW()),
(NULL, 2, 'session_xyz123', NOW()),
(NULL, 3, 'session_xyz123', NOW());
```

---

## Table: `users`

Default Laravel users table (optional, for future authentication).

### Columns

| Column | Type | Constraints | Description |
|--------|------|-----------|-------------|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | User ID |
| name | VARCHAR(255) | NOT NULL | User name |
| email | VARCHAR(255) | UNIQUE, NOT NULL | Email address |
| password | VARCHAR(255) | NOT NULL | Hashed password |
| created_at | TIMESTAMP | NULL | Account creation timestamp |
| updated_at | TIMESTAMP | NULL | Account update timestamp |

---

## Table: `migrations`

Records of all migrations applied to the database.

---

## ER Diagram

```
┌─────────────────────┐
│      people         │
├─────────────────────┤
│ id (PK)             │
│ name                │
│ age                 │
│ location            │
│ like_count          │
│ created_at          │
│ updated_at          │
└──────────┬──────────┘
           │
           │ 1:N
           │
┌──────────▼──────────┐         ┌──────────────┐
│     pictures        │         │    users     │
├─────────────────────┤         ├──────────────┤
│ id (PK)             │         │ id (PK)      │
│ person_id (FK)  ────┼────────┐│ name         │
│ image_path          │        │ │ email        │
│ image_url           │        │ │ password     │
│ order               │        │ │ created_at   │
│ created_at          │        │ │ updated_at   │
│ updated_at          │        │ └──────────────┘
└─────────────────────┘        │
                               │
                 ┌─────────────▼──────────┐
                 │        likes           │
                 ├────────────────────────┤
                 │ id (PK)                │
                 │ user_id (FK, NULL) ────┤
                 │ person_id (FK) ───────┐│
                 │ session_id             ││
                 │ created_at             ││
                 │ updated_at             ││
                 │ Unique(user_id, person)││
                 └────────────────────────┘
                         │
                         │ M:1
                         │
                    [refers to people]
```

---

## SQL Schema Creation

### Complete Schema

```sql
-- Create people table
CREATE TABLE people (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    location VARCHAR(255) NOT NULL,
    like_count INT DEFAULT 0 NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create pictures table
CREATE TABLE pictures (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    person_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    order INT DEFAULT 0 NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    CONSTRAINT pictures_person_id_foreign FOREIGN KEY (person_id) 
        REFERENCES people(id) ON DELETE CASCADE,
    INDEX pictures_person_id_index (person_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create likes table
CREATE TABLE likes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    person_id BIGINT UNSIGNED NOT NULL,
    session_id VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    UNIQUE KEY likes_user_id_person_id_unique (user_id, person_id),
    CONSTRAINT likes_person_id_foreign FOREIGN KEY (person_id) 
        REFERENCES people(id) ON DELETE CASCADE,
    CONSTRAINT likes_user_id_foreign FOREIGN KEY (user_id) 
        REFERENCES users(id) ON DELETE CASCADE,
    INDEX likes_person_id_index (person_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Database Queries Examples

### Get all people with pagination
```sql
SELECT * FROM people LIMIT 10 OFFSET 0;
```

### Get person with all pictures
```sql
SELECT p.*, COUNT(pic.id) as picture_count
FROM people p
LEFT JOIN pictures pic ON p.id = pic.person_id
WHERE p.id = 1
GROUP BY p.id;
```

### Get person's likes count
```sql
SELECT person_id, COUNT(*) as total_likes
FROM likes
WHERE person_id = 1
GROUP BY person_id;
```

### Get liked people by session
```sql
SELECT DISTINCT p.*
FROM people p
INNER JOIN likes l ON p.id = l.person_id
WHERE l.session_id = 'session_xyz123'
ORDER BY l.created_at DESC;
```

### Get people with 50+ likes (for cron job)
```sql
SELECT * FROM people WHERE like_count >= 50;
```

### Check if person is already liked
```sql
SELECT EXISTS(
    SELECT 1 FROM likes 
    WHERE person_id = 1 AND session_id = 'session_xyz123'
) as is_liked;
```

---

## Optimization Tips

### Indexes Strategy
- `people.id` - Automatically indexed (primary key)
- `pictures.person_id` - For quick lookup of pictures by person
- `likes.person_id` - For quick lookup of likes by person
- `likes(user_id, person_id)` - Unique constraint prevents duplicates

### Query Optimization
1. Always paginate large result sets
2. Use `WHERE` clauses to filter data before joining
3. Select only needed columns instead of `SELECT *`
4. Use composite indexes for frequently queried combinations

### Table Maintenance
```sql
-- Analyze table for optimization
ANALYZE TABLE people;
ANALYZE TABLE pictures;
ANALYZE TABLE likes;

-- Check table integrity
CHECK TABLE people;
CHECK TABLE pictures;
CHECK TABLE likes;

-- Optimize table
OPTIMIZE TABLE people;
OPTIMIZE TABLE pictures;
OPTIMIZE TABLE likes;
```

---

## Backup and Recovery

### Backup Database
```bash
mysqldump -u root -p tindapp > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Restore Database
```bash
mysql -u root -p tindapp < backup_20251210_120000.sql
```

### Export Data
```bash
mysql -u root -p tindapp -e "SELECT * FROM people;" > people.csv
```

---

## Data Integrity Constraints

1. **People Table**
   - Every person must have name, age, and location
   - like_count cannot be negative

2. **Pictures Table**
   - Every picture must belong to a person
   - Image URL must be valid and accessible
   - Order field must be non-negative

3. **Likes Table**
   - Cannot like the same person twice (enforced by unique constraint)
   - Either user_id or session_id must be present
   - Deleting a person cascade-deletes all their likes
