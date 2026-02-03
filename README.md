LOST AND FOUND ONLINE PHP

A web-based Lost and Found Project built using PHP and MySQL Database.

GitHub Repository

https://github.com/sjdyeet/Lost-and-Found

PROJECT OVERVIEW

This is a comprehensive web-based Lost and Found management system built with PHP and MySQL. The application has been fully upgraded from older deprecated mysql_* functions to the modern mysqli_* with prepared statements for better security and full compatibility with PHP 8+.

KEY FEATURES

User Registration and Login: The system provides secure user authentication with auto-generated UserIDs that follow a sequential format (001, 002, 003, and so on).

Admin Panel: There is a complete administrative control panel that allows admins to manage all items and user messages from a centralized dashboard.

Category Management: Admins can easily add and remove different categories for items to keep the system organized.

Image Upload: Users can upload images of their lost or found items, which helps in identification and increases the chances of recovery.

Message System: There's a contact form that allows users to send inquiries. Admins can search messages by email and track their status as pending or viewed.

Modern User Interface: The system features a clean and modern circular navigation design with color-coded sections that make it easy to navigate.

Real-time Status Updates: The system uses Ajax technology to provide real-time message status updates. Users and admins can see if a message is pending or has been viewed instantly.

Security Protection: The application protects against XSS attacks by sanitizing output with htmlspecialchars(). It also prevents SQL injection attacks by using prepared statements with parameter binding in all database queries.

DATABASE STRUCTURE

The database contains six main tables that work together to manage the entire system:

adminmaster - This table stores all admin user accounts and their login information.

categorymaster - This table manages different item categories that users can select from when posting lost or found items.

foundmaster - This table contains all the records of items that have been found and reported by users.

lostmaster - This table contains all the records of items that have been lost and reported by users.

querymaster - This table stores all user contact messages and tracks their status (pending or viewed).

usermaster - This table stores information about all registered users in the system.

DATABASE SETUP

To set up the database, follow these simple steps. First, import the lostandfound.sql file into your MySQL database. Then, update the database credentials in the config.php file, which is the single configuration file used by the entire application.

LOGIN CREDENTIALS

Admin Login Information

You can access the admin panel at: https://student.heraldcollege.edu.np/~np03cs4a240265/admin/

The admin login credentials are as follows:

Username: sjdytyoyo@gmail.com
Password: 123456

Admin Details:
First Name: Shaheb
Last Name: Dangi
Username: ShahebD
Mobile: 9841017048

Regular User Login Information

You can access the user login at: https://student.heraldcollege.edu.np/~np03cs4a240265/
There are two sample user accounts for testing purposes:

User 1
UserID: 001
Email: ramJung7@gmail.com
Username: RamJ
Password: 123456
Name: Ram Jung
Gender: Male
Address: Maharajgung
Mobile: 9876352678

User 2
UserID: 002
Email: sita23@gmail.com
Username: Sitak
Password: 123456
Name: Sita Karki
Gender: Female
Address: Naxal
Mobile: 9876534218

Note on Passwords: User passwords are stored as SHA-1 hashes in the database. The actual hash value for the password 123456 is 7c4a8d09ca3762af61e59520943dc26494f8941b. Both sample users have been set up with the same password for testing purposes.

INSTALLATION INSTRUCTIONS

Step 1: Install XAMPP or Any PHP and MySQL Server

Make sure you have XAMPP installed on your computer. During installation, ensure that PHP 8.0 or higher is selected. Once installed, you need to start both Apache and MySQL services to use them.

Step 2: Extract and Place Project Files

Extract the project zip file and navigate to your XAMPP installation directory. Find the htdocs folder (usually located at C:\xampp\htdocs\). Place the entire project folder inside this directory.

Step 3: Create the Database

Open your web browser and navigate to phpMyAdmin by typing http://localhost/phpmyadmin. This will open the MySQL database management interface. Create a new database and give it the name lostandfound. Then, import the lostandfound.sql file into this newly created database.

Step 4: Configure Database Connection

Edit the config.php file in the root directory of the project. This file contains the database connection settings. Make sure the settings match your setup:

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'lostandfound';

Important Note: All files in the application, including the admin files, use this single config.php file in the root directory. There are no separate configuration files in different folders.

Step 5: Access the Application

Once everything is set up, you can access the application through your web browser:

Main Site: https://student.heraldcollege.edu.np/~np03cs4a240265/
Admin Panel: https://student.heraldcollege.edu.np/~np03cs4a240265/admin/

APPLICATION FILE STRUCTURE

Main Application Files

index.php - This is the home page that displays a gallery of lost and found items. It's the first page users see when they visit the website.

home.php - This is the user dashboard page that contains a circular navigation menu. Users use this to navigate to different sections of the application.

userlogin.php - This page handles user login. Regular users use this to log into their accounts.

usersignup.php - This page handles user registration. New users can create their accounts through a single-step registration process.

found.php - This page allows users to report items they have found. Users can fill in details and upload images of the found items.

lost.php - This page allows users to report items they have lost. Users can provide details and images to help others identify their lost items.

editprofile.php - This page allows users to edit and update their profile information, including name, email, address, and other details.

changepass.php - This page allows users to change their password for security purposes.

contactus.php - This page contains a contact form where users can submit inquiries and messages.

preview.php - This page shows detailed information about a specific lost or found item when users click on it.

delete.php - This page allows users to delete their own posts about lost or found items.

config.php - This is the single configuration file used throughout the entire application. It contains database connection credentials and is the only place you need to update database details.

logout.php - This is the single logout file used by both regular users and admin. When users click logout, they are directed to this file.

Admin Panel Files (Located in admin/ folder)

index.php - This is the admin login page where administrators enter their credentials.

admin.php - This is the main admin dashboard. It displays statistics and important information for administrators.

messages.php - This page allows admins to view all user messages and inquiries. Admins can search by email address and update the status of messages (pending or viewed).

Setting.php - This page allows admins to manage item categories. They can add new categories or remove existing ones.

found.php - This page allows admins to view and manage all found item reports in the system.

lost.php - This page allows admins to view and manage all lost item reports in the system.

myprofile.php - This page allows admins to view and manage their own profile information.

update.php - This file handles updating item information when admins make changes to items.

update_status.php - This is an Ajax endpoint that allows admins to update the status of messages without reloading the page.

notifications.php - This page handles system notifications for administrators.

deletemessages.php - This file handles the deletion of messages.

API and Other Resources

api/search_autocomplete.php - This is an Ajax autocomplete endpoint that provides search suggestions as users type.

uploads/ - This folder contains all user-uploaded images of lost and found items.

css/ - This folder contains 13 optimized CSS files. Previously there were more, but 6 unused files were removed to optimize the application.

js/ - This folder contains 13 JavaScript files. Previously there were more, but 4 unused files were removed to improve performance.

font/ - This folder contains web fonts including Amble-Regular and FontAwesome fonts for icons and typography.

images/ - This folder contains application images and icons used throughout the website.

TECHNOLOGY STACK

The application is built using the following technologies and tools:

Backend: The backend is built with PHP version 8 or higher. The application uses MySQLi (MySQL Improved) for database operations, and all database queries are written with prepared statements for security.

Database: MySQL is used as the database management system to store all application data securely.

Frontend: The user interface is built with HTML5 for structure, CSS3 for styling, and JavaScript with jQuery for interactive features.

Password Security: Currently, the application uses SHA-1 hashing for password storage. However, this is legacy technology and it is recommended to upgrade to more modern hashing methods like bcrypt or Argon2 in the future.

Image Storage: User-uploaded images are stored as files in the uploads/ directory on the server rather than in the database.

Dynamic Features: The application uses jQuery-based Ajax technology to power features like search autocomplete and real-time message status updates without requiring page reloads.

User Interface Framework: The application uses custom CSS with modern Flexbox layout techniques to create a responsive and attractive user interface.

SECURITY FEATURES

Implemented Security Measures

SQL Injection Prevention: The application protects against SQL injection attacks by using prepared statements in critical files. These files include found.php, lost.php, userlogin.php, usersignup.php, contactus.php, admin update files, and update_status.php. All database queries use mysqli_prepare() along with mysqli_stmt_bind_param() to safely bind user input to SQL queries.

XSS (Cross-Site Scripting) Prevention: To prevent XSS attacks, the application sanitizes output using the htmlspecialchars() function in key pages like index.php and admin/messages.php. This ensures that any user input displayed on the page cannot be executed as JavaScript.

Session Security: The application implements login verification on all protected pages. User sessions are managed securely to prevent unauthorized access.

File Optimization: The application has been optimized by removing 32 unused and duplicate files. There is only a single configuration file to manage, no duplicate admin configurations, and unnecessary CSS and JavaScript files have been removed.

Pending Security Improvements

While the application has implemented several security features, there are still some improvements that should be made:

1. Complete XSS protection needs to be extended to all display pages including preview.php, admin/admin.php, admin/found.php, admin/lost.php, and delete.php.

2. Remaining files like editprofile.php and changepass.php still need to be converted to use prepared statements instead of string concatenation.

3. The password hashing method should be upgraded from SHA-1 to more secure options like bcrypt or Argon2.

4. HTTPS encryption should be implemented in the production environment for secure data transmission.

5. CSRF (Cross-Site Request Forgery) token protection should be added to all forms.

6. Rate limiting should be implemented on login forms to prevent brute force attacks.

7. File upload validation should be added to check file types and size limits for security.

RECENT UPDATES AND CHANGES

Database Modifications

The database structure has been simplified by removing the replaymaster table since the replay query functionality was removed. The country, state, and city management system was also removed to simplify the application. A new flag column was added to the querymaster table to track message status (0 for pending, 1 for viewed). The user ID auto-generation feature was implemented to automatically create sequential UserIDs in the format 001, 002, 003, and so on.

User Interface and User Experience Improvements

The home page now features a modern circular navigation design with five colored sections that make navigation intuitive. The old filter buttons for Everything, Lost Something, and Found Something were removed. The dashboard icon modules that appeared on admin pages were also removed for a cleaner interface. The messages page now includes a status dropdown that allows admins to quickly change message status between pending (displayed in red) and viewed (displayed in green). Email search functionality was added to the messages page so admins can search for messages by email address. The entire design is now responsive and optimized for mobile devices.

Files That Were Removed

A total of 32 files were removed during optimization. These included the LICENSE file, multi-step signup files like usersignupcontinue.php and usersignupfinal.php which were consolidated into a single usersignup.php file. A duplicate loginchecker.php file was removed. Separate admin configuration files were removed and consolidated into the root config.php. A duplicate admin logout.php was removed. Replay functionality files like admin/replayquery.php and admin/sendmail.php were removed. Unused admin files like uploadimage.php, addLost.php, addFound.php, and addcategory.php were deleted. The country, state, and city system files like admin/csc.php, admin/addCountry.php, and admin/addCSC.php were removed. Additionally, 6 unused CSS files were removed from the admin/css/ and css/ folders, 4 unused JavaScript files were removed from the js/ folder, and 17 unused image files were removed.

KEY FEATURES EXPLAINED IN DETAIL

Admin Message Management

The messages page in the admin panel has several useful features for managing user inquiries. Admins can filter messages by email address with proper error handling. If they search for an email that doesn't exist, they see a message saying "Wrong email or the email you have typed is not present in the database." The status dropdown allows admins to update message status between pending and viewed with just a click. Pending messages are displayed with a red background, while viewed messages are shown with a green background for easy visual identification.

User ID System

The application automatically generates UserIDs for new users when they register. These IDs follow a specific format with leading zeros, such as 001, 002, 003, and so on. The system automatically increments this number with each new registration. The UserID is stored as a varchar(10) data type in the database to accommodate this format.

Circular Navigation on Home Page

The home page features a circular navigation menu with five different sections, each represented by a colored circle:

Found Something: A turquoise circle that links to found.php where users can report found items.

Lost Something: A blue circle that links to lost.php where users can report lost items.

Contact Us: A purple circle that links to the contact section where users can reach out to the support team.

Recent Lost And Found: A red circle that links back to index.php to view the latest lost and found items.

Account Settings: An orange circle that links to editprofile.php where users can manage their account settings.

CREDITS

Original Developers: The initial version of this application was developed by Pramod Mali and Keyur Maru back in 2014.

Security and Optimization Updates: The application was significantly updated and improved in 2026 with a complete migration from deprecated MySQL functions to MySQLi. Comprehensive XSS protection was added, file optimization was performed by removing 32 unused files, the user interface was modernized with a circular navigation design, and other security improvements were implemented.

## Project Status

**Current Grade Estimate**: 55-60%

**Completed:**

-  CRUD operations (Create, Read, Update, Delete)
-  Search functionality with Ajax autocomplete
-  Form validation
-  Prepared statements (10+ critical files)
-  XSS protection (partial)
-  File optimization (32 files removed)
-  Modern UI with circular navigation
-  Status tracking system

**To Reach 60%+ (Passing Grade):**

-  Complete remaining prepared statements conversions
-  Add XSS protection to all display pages
-  Comprehensive testing of all functionality
-  Documentation updates

DEPLOYMENT CHECKLIST FOR COLLEGE SERVER

Before deploying this application to your college server, you should go through the following checklist to ensure everything works correctly:

1. Verify that all prepared statements are working properly across the application. Test database operations to make sure no errors occur.

2. Test XSS protection on all pages by attempting to submit potentially harmful input and ensuring it doesn't execute.

3. Update the config.php file with the correct server database credentials before uploading to the college server.

4. Upload all project files to the server except for the .git/ directory if it exists.

5. Import the lostandfound.sql file to the server database to create all required tables and sample data.

6. Make sure the uploads/ directory has proper write permissions (chmod 755 or 777) so users can upload images.

7. Test all functionality thoroughly including user login, signup, CRUD operations for items, search features, and all Ajax features like status updates.

8. Verify that images upload correctly and are stored in the uploads folder.

9. Test the admin panel including message viewing, status updates, and email search functionality to ensure everything works as expected.

KNOWN ISSUES AND LIMITATIONS

Password Hashing Method: The application currently uses SHA-1 for password hashing, which is considered legacy technology. This is not recommended for production use. Upgrading to bcrypt or Argon2 is strongly recommended.

SQL Query Conversions: Some files in the application still use string concatenation for building SQL queries instead of prepared statements. These files have not yet been fully converted to use the secure prepared statement method.

XSS Protection Coverage: While XSS protection has been implemented on important pages, it has not yet been added to all display pages throughout the application. Some pages may still be vulnerable to XSS attacks.

Form Security: The application does not currently have CSRF (Cross-Site Request Forgery) token protection on forms. This should be added for enhanced security.

Login Security: There is no rate limiting implemented on the login forms. This means an attacker could potentially attempt many login tries without being blocked.

FUTURE ENHANCEMENTS

Here are some features and improvements that could be added to the application in the future:

Implement Modern Password Hashing: Upgrade password hashing from SHA-1 to bcrypt or Argon2 for better security.

Complete Prepared Statements Conversion: Convert all remaining database queries to use prepared statements.

Add Full XSS and CSRF Protection: Extend security measures to all pages and add CSRF token protection to all forms.

Email Notifications: Implement a system that sends email notifications to users when someone inquires about their lost or found items.

Password Reset Functionality: Add a password reset feature so users can recover their accounts if they forget their passwords.

Advanced Search Filters: Add more filtering options to the search functionality to help users find items more easily.

Pagination: Add pagination to item listings so large lists of items load and display faster.

Mobile App Integration: Develop an API and consider creating a mobile app for iOS and Android platforms.
