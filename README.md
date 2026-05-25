# WPoets Full Stack Test

PHP + MySQL CRUD with a responsive front-end (HTML5 / CSS3 / jQuery / Bootstrap) that matches the brief in the WPoets repo - three-column tabs/slider/image on desktop, accordion + slider with background images on mobile.

## Stack

- PHP 8 (PDO, no framework)
- MySQL / MariaDB
- Bootstrap 5, jQuery 3, Slick carousel, Font Awesome (all CDN)

## Setup

1. Drop the folder under `htdocs/` (already done if you cloned to `c:/xampp/htdocs/task`).
2. Import the schema:
   ```
   mysql -u root < sql/schema.sql
   ```
   This creates the `wpoets_task` database, the two tables, and a handful of seed rows so the page is not empty on first load.
3. If your MySQL root has a password or uses a different host, edit `includes/config.php`.
4. Start Apache + MySQL from the XAMPP control panel.
5. Open `http://localhost/task/` for the front-end and `http://localhost/task/admin/` for the CRUD.

## Layout

- `index.php` - the public page
- `admin/` - dashboard, categories CRUD, slides CRUD
- `includes/` - config, DB, shared helpers
- `assets/` - CSS, JS, uploaded images
- `sql/schema.sql` - schema + seed data
- `Answers to technical questions.md` - answers to the three questions in the brief

## How the design maps to the data

- A **category** is a tab in column 1.
- A **slide** belongs to one category and has a title, description, and image.
- Column 2 is a slider of the active category's slides.
- Column 3 is a 1:1 image bound to the current slide of column 2.
- On mobile, each category collapses into an accordion panel containing a slider that uses the slide images as backgrounds.

## Notes

- Admin is intentionally simple - no auth. For production I'd put it behind a login.
- Image upload accepts JPG/PNG/WEBP/GIF up to 5 MB. You can also paste an image URL instead of uploading.
- CSRF tokens are checked on the admin forms.
