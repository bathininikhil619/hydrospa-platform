# HydroSpa Platform

HydroSpa is a full-stack web application for showcasing and managing luxury spa and hot tub products.  
The platform includes a public storefront for users and an admin dashboard for managing products.

## Features

### Customer Side
- View spa product catalog
- View detailed product information
- Dealer locator with ZIP code search
- Contact page for inquiries
- Responsive navigation and footer

### Admin Panel
- Secure admin login using PHP sessions
- Admin dashboard
- Add new spa products
- Edit existing products
- Delete products
- Image upload for products

### Dealer Locator
- Search dealers using ZIP code
- Dealer cards showing location and contact info
- Google Maps redirect

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Git / GitHub

## Project Structure

hydrospa-platform
│
├── admin
│   ├── login.php
│   ├── dashboard.php
│   ├── add-product.php
│   ├── edit-product.php
│   └── delete-product.php
│
├── config
│   └── db.php
│
├── css
│   └── styles.css
│
├── images
│
├── includes
│   ├── header.php
│   └── footer.php
│
├── index.php
├── products.php
├── product.php
├── dealer-locator.php
└── contact.php

## How to Run the Project

1. Install XAMPP
2. Clone the repository
3. Move the project into the XAMPP `htdocs` folder
4. Start Apache and MySQL
5. Import the database in phpMyAdmin
6. Open the project in browser:

http://localhost/hydrospa-platform

## Admin Login

Username: admin  
Password: hydrospa123

## Author

Nikhil B