# Student Management System

A complete PHP web application for managing student records with authentication, CRUD operations, and a clean modern interface.

## 🚀 Features

- **User Authentication** - Secure login system with session management
- **Student Registration** - Add new students with NIC, name, address, phone, and course
- **Search Students** - Find students by NIC number
- **Update Records** - Modify existing student information
- **Delete Records** - Remove student records with confirmation
- **Responsive Design** - Clean, professional, and mobile-friendly UI
- **SQL Injection Protection** - All queries use prepared statements

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari, Edge)

## 🛠️ Installation & Setup

### Step 1: Database Setup

Run the SQL commands in `database.sql` to create the database and tables:

```sql
mysql -u root -p < database.sql
```

Or manually create the database:
1. Open phpMyAdmin or MySQL command line
2. Create database: `student_management`
3. Create tables: `users` and `students`
4. Insert a test user (see database.sql)

### Step 2: Configure Database Connection

Edit `db/config.php` if needed to match your MySQL credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('DB_NAME', 'student_management');
```

### Step 3: Run the Application

Navigate to the project folder and start the PHP built-in server:

```bash
cd student_management
php -S localhost:8000
```

### Step 4: Access the Application

Open your web browser and go to:

```
http://localhost:8000
```

## 🔐 Default Login Credentials

- **Username:** admin
- **Password:** admin123

*Note: Change these credentials in production!*

## 📁 Project Structure

```
student_management/
├── index.php           # Login page
├── register.php        # Student registration
├── search.php          # Search students
├── update.php          # Update student records
├── delete.php          # Delete student records
├── logout.php          # Logout functionality
├── db/
│   └── config.php      # Database connection
├── css/
│   └── style.css       # Styling
├── includes/
│   ├── header.php      # Header with navigation
│   └── footer.php      # Footer
├── database.sql        # Database structure (reference)
└── README.md           # This file
```

## 🎯 Usage

### Login
1. Open `http://localhost:8000`
2. Enter username and password
3. Click "Login"

### Register Student
1. After login, you'll be redirected to the registration page
2. Fill in all student details (NIC, Name, Address, Phone, Course)
3. Click "Register Student"

### Search Student
1. Navigate to "Search Student" from the menu
2. Enter the student's NIC number
3. Click "Search"
4. View the student's complete details

### Update Student
1. Navigate to "Update Student" from the menu
2. Search for the student by NIC
3. Modify the required fields
4. Click "Update Student"

### Delete Student
1. Navigate to "Delete Student" from the menu
2. Search for the student by NIC
3. Review the student's details
4. Confirm deletion (this action cannot be undone)

## 🔒 Security Features

- **Prepared Statements** - Prevents SQL injection attacks
- **Session Management** - Secure user authentication
- **Password Hashing** - Passwords stored securely (if using password_hash())
- **Input Validation** - All user inputs are validated and sanitized
- **XSS Protection** - Output escaped with htmlspecialchars()

## 🎨 Customization

### Change Theme Colors
Edit `css/style.css` and modify the color values:
- Primary color: `#667eea`
- Secondary color: `#764ba2`

### Add More Fields
1. Modify the `students` table in the database
2. Update the respective PHP forms
3. Update the display sections

## 🐛 Troubleshooting

### Cannot Connect to Database
- Verify MySQL is running
- Check database credentials in `db/config.php`
- Ensure the database `student_management` exists

### Page Not Loading
- Ensure PHP built-in server is running
- Check the correct URL: `http://localhost:8000`
- Verify all files are in the correct folders

### Login Not Working
- Verify the `users` table has data
- Check if password is hashed or plain text
- Review `index.php` password verification logic

## 📝 Notes

- This application uses the PHP built-in server for development
- For production, use Apache/Nginx with proper security configurations
- Always use HTTPS in production environments
- Regularly backup your database
- Implement proper password hashing in production

## 👨‍💻 Development

Built with:
- PHP 8+
- MySQL
- HTML5
- CSS3
- Vanilla JavaScript (for confirmations)

## 📄 License

Free to use for educational purposes.

---

**Enjoy managing your students! 🎓**

