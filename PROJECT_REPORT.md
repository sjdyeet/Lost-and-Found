LOST AND FOUND ONLINE SYSTEM

Name: [Your Name]
ID: [Your ID]
Group: [Your Group]


LOGIN CREDENTIALS

Admin Login

Username: sjdytyoyo@gmail.com
Password: 123456
Permissions: Can view, search, add, delete and edit lost/found items. Can also manage messages and categories.

Normal User Login

Username: Any registered user
Password: User's registered password
Permissions: Can search and view lost/found items. Can post lost/found items and send inquiries to the admin.


SETUP INSTRUCTIONS

Installation on local server (XAMPP/WAMP) or the college server is straightforward and requires the following steps:

1. Folder Placement

Extract the zip file and navigate to the root folder of your server (for example, htdocs if you're using XAMPP). Create a new folder called LostFoundOnlinePHP in this directory.

2. Database Setup

Open phpMyAdmin and create a new database called lostandfound or use your college database name. Go to the Import tab and import the lostandfound.sql file. Alternatively, you can copy the SQL query from the lostandfound.sql file and execute it in the SQL tab.

3. Config File Configuration

Make sure the config.php file has the correct database credentials. 

For Local XAMPP setup, use these settings:
$host = 'localhost'
$user = 'root'
$pass = '' (leave empty)
$db = 'lostandfound'

For College Server setup, use these settings:
$host = 'localhost'
$user = 'np03cs4a240265'
$pass = 'bsBIGt8A7h'
$db = 'np03cs4a240265'

4. Launching the Application

Open your browser and enter the appropriate URL:
For local XAMPP: http://localhost/LostFoundOnlinePHP/index.php
For college server: http://103.41.173.36/~np03cs4a240265/index.php


FEATURES IMPLEMENTED

This system provides a comprehensive Lost and Found management platform with the following features:

1. Role Based Authentication

The system has a secure login system that separates users and admins into different roles. New users can register themselves and receive auto-generated UserIDs. The system prevents unauthorized access by protecting pages and managing user sessions with secure cookies.

2. CRUD Operations

Users can create posts about lost and found items through the lost.php and found.php pages. All users can read and view the lost/found items on the dashboard and search for them. Users can update and edit their own items, while admins can edit any item and manage categories. Users can delete their own items, and admins have the authority to remove any items.

3. Advanced Search Functionality

Users can search for lost and found items by title, category, and description. The search results are displayed in real-time with filter options for better item discovery. The search feature is powered by AJAX technology for faster suggestions.

4. Message Management System

Users can send inquiries about specific lost or found items. Admins can view all messages and track their status (whether they are pending or viewed). There's also an email search functionality that helps admins find related queries quickly. Status updates are handled through AJAX, making the process seamless.

5. Image Upload Capability

Users can upload images of the lost or found items they're reporting. The system supports multiple image formats including JPG and PNG. All uploaded images are stored in the dedicated uploads folder on the server.

6. Security Measures

The system implements several security features. All database queries use prepared statements with parameter binding to prevent SQL injection attacks. Output is properly escaped using htmlspecialchars() to prevent XSS attacks. Backend access control ensures that unauthorized users cannot access admin pages or edit other users' items. Passwords are stored with proper hashing for user security.

7. User Interface

The interface features a clean and modern circular navigation design that's intuitive and easy to use. Different sections are color-coded to distinguish between lost and found items. The layout is responsive and works well on both desktop and mobile devices. The admin dashboard is well-organized with all the necessary sections clearly laid out.


DATABASE STRUCTURE

The system uses 6 main database tables:

adminmaster - This table stores all admin user accounts and their details
usermaster - This table contains information about all registered users
categorymaster - This table manages different item categories
lostmaster - This table stores all records of lost items reported by users
foundmaster - This table stores all records of found items reported by users
querymaster - This table keeps track of user contact messages and their status


KNOWN ISSUES AND LIMITATIONS

Browser Compatibility: The website layout uses CSS Flexbox which works well on all modern browsers. However, it may display differently on older versions of Internet Explorer.

AJAX Search Functionality: The advanced search suggestions require JavaScript to be enabled in your browser. If you have JavaScript disabled, the search will still work but without the autocomplete suggestions.

Image Upload Speed: When uploading large image files, the process may take longer depending on your server speed and internet connection.

College Server Access: The website is only accessible when you are connected to the college WiFi network. You cannot access it from outside the college network.


COLLEGE SERVER DEPLOYMENT DETAILS

Server IP: 103.41.173.36
Server Port: 50222
Web Access URL: http://103.41.173.36/~np03cs4a240265/
Database Name: np03cs4a240265
Database Username: np03cs4a240265
Current Status: Live and Operational


Deployment Date: February 3, 2026
Project Status: Successfully Deployed on College Server
