# HM Collection - Setup Guide

## Database Configuration

### MySQL Setup

1. **Create the Database in phpMyAdmin:**
   - Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
   - Create a new database named `Watches` (or update `.env` with your database name)

2. **Update `.env` File:**
   
   Update your `.env` file with the following database configuration:
   
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=Watches
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```
   
   Replace `your_password` with your MySQL root password (usually empty by default).

3. **Run Migrations:**
   ```bash
   php artisan migrate
   ```

4. **Seed the Database (Optional):**
   ```bash
   php artisan db:seed
   ```
   
   This will populate the watches table with sample data using the images from `public/images/` folder.

## Running the Application

1. **Start the Laravel development server:**
   ```bash
   php artisan serve
   ```

2. **Access the application:**
   - Open your browser and go to `http://localhost:8000`

## Features

- **Home Page**: Welcome page with "Get Started" button
- **Login**: User authentication with email and password
- **Registration**: Create new account with JavaScript validation
- **Dashboard**: View all watches from the database
- **About Us**: Information about HM Collection
- **Contact Us**: Contact information with WhatsApp floating button
- **Profile**: View and edit user profile

## Image Requirements

Make sure you have watch images in the `public/images/` folder. The seeder uses:
- img1.jpg, img2.jpg, img3.jpg, img4.jpg, img5.jpg
- img7.jpg, img8.jpg, img9.jpg, img10.jpg, img11.jpg

The dashboard will automatically display these images for each watch.

## Default Routes

- `/` - Home page
- `/login` - Login page
- `/register` - Registration page
- `/dashboard` - Dashboard (requires authentication)
- `/about` - About Us page
- `/contact` - Contact Us page
- `/profile` - User profile (requires authentication)
- `/profile/edit` - Edit profile (requires authentication)

## WhatsApp Contact

The contact page includes a floating WhatsApp button that opens a chat with the number: **03336278367**

## Notes

- All authentication routes are protected
- Password validation: Minimum 6 characters
- Email validation: Standard email format
- The watches table will be created automatically when you run migrations
