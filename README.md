
# Web Development Lab 5b

## Server-Side Scripting (PHP) - CRUD Form

This project is a user management system developed using PHP, MySQL, HTML and CSS. It allows users to register, log in, view, update and delete user information.

## Question 1 - Create Database

A database named webdev_lab_5b is created using phpMyAdmin.

![Database](Screenshots/Q1-database.png)

## Question 2 - Create Users Table

The users table contains four fields: matric, name, password and role. The matric number is used as the primary key.

![Table Structure](Screenshots/Q2-table-structure.png)

### Database Connection

PHP is used to establish a connection to the MySQL database.

![Database Connection](Screenshots/Database-connection.png)

## Question 3 - Registration Page

The registration form allows users to enter their matric number, full name, password and role.

![Registration Form](Screenshots/Q3-registration-form.png)

## Question 4 - Insert User Data

The submitted user information is stored in the database. Password hashing is used to protect user passwords.

![Registration Success](Screenshots/Q4-registration-success.png)

## Question 5 - Display User Data

The registered user information is retrieved from the database and displayed in an HTML table.

![Registered Users](Screenshots/Q5-display-users.png)

## Question 6 - Login Authentication

Users can log in using their matric number and password.

### Login Page

![Login Page](Screenshots/Q6-login-page.png)

### Invalid Login

An error message is displayed when incorrect login details are entered.

![Invalid Login](Screenshots/Q6-login-failed.png)

### Successful Login

Users are redirected to the registered users page after successful authentication.

![Successful Login](Screenshots/Q6-login-success.png)

## Question 7 - Update and Delete Functions

Update and Delete functions are added to manage registered user information.

### User Management Page

![User Management](Screenshots/Q7-users-actions.png)

### Update User

![Update Form](Screenshots/Q7-update-form.png)

### Update Successful

![Update Success](Screenshots/Q7-update-success.png)

### Delete Confirmation

![Delete Confirmation](Screenshots/Q7-delete-confirmation.png)

### Delete Successful

![Delete Success](Screenshots/Q7-delete-success.png)

## Question 9 - Session Authentication

PHP sessions are used to maintain the login status and restrict access to protected pages. A logout function is also provided.

![Logout Success](Screenshots/Q9-logout-success.png)

## Question 10 - CSS Styling

CSS is used to provide a consistent blue and white interface with aligned input fields, responsive layouts, user statistics, role badges and styled action buttons.

## System Features

- User registration
- Login authentication
- Display registered users
- Update user information
- Delete user information
- Password hashing
- Session authentication
- Logout function
- Dynamic user statistics
- Responsive interface

## Tools and Technologies

- Visual Studio Code
- XAMPP
- PHP
- MySQL
- phpMyAdmin
- HTML
- CSS
- JavaScript
- GitHub

## How to Run

1. Place the project folder inside the XAMPP htdocs folder.
2. Start Apache and MySQL.
3. Create the webdev_lab_5b database in phpMyAdmin.
4. Create the users table with the required fields.
5. Open the registration or login page using localhost.

This project is developed for local educational purposes.
