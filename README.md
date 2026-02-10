# Book Management CRUD Application

A full-featured PHP CRUD (Create, Read, Update, Delete) application for managing a book collection with a modern, responsive web interface built with Bootstrap.

## Features

- **Create Books** - Add new books to your collection with title, author, and description
- **Read/View** - Browse all books or view detailed information about individual books
- **Update/Edit** - Modify book information and details
- **Delete** - Remove books from the collection
- **Responsive Design** - Beautiful, mobile-friendly interface using Bootstrap 5
- **Database Integration** - MySQL backend for persistent data storage

## Tech Stack

- **Backend**: PHP
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, Bootstrap 5
- **Icons**: Bootstrap Icons

## Installation

1. Clone this repository:
```bash
git clone https://github.com/yourusername/book-management-crud.git
cd book-management-crud
```

2. Create a MySQL database:
```sql
CREATE DATABASE crud;
```

3. Configure database connection in `connect.php`:
```php
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "crud";
```

4. Set up your web server (Apache/Nginx) to serve the project directory

5. Access the application via `http://localhost/your-project-path`

## Project Structure

- `index.php` - Main dashboard displaying all books
- `create.php` - Form to add new books
- `view.php` - Detailed view of a single book
- `edit.php` - Form to update book information
- `delete.php` - Delete a book
- `process.php` - Backend logic for CRUD operations
- `connect.php` - Database connection configuration

## Usage

1. Navigate to the homepage to see all books
2. Click "Add New Book" to create a new entry
3. Click "View" to see full book details
4. Click "Edit" to modify book information
5. Click "Delete" to remove a book

## License

MIT License

---

**Author**: Your Name  
**Last Updated**: February 2026
