# Mangroove - Nature Exploration & Package Booking

Mangroove is a web application built with CodeIgniter 4 that allows users to explore nature packages and book them. It also provides an admin and vendor interface for managing packages, bookings, and users.

## Problem Statement

In the current tourism landscape, there is a lack of a centralized platform for discovering and booking nature-based tourism packages. This makes it difficult for users to find and compare different options, and for vendors to reach a wider audience. Mangroove aims to solve this problem by providing a one-stop solution for all things related to nature tourism.

## Objectives

-   To provide a user-friendly platform for discovering and booking nature-based tourism packages.
-   To provide a platform for vendors to showcase their packages and reach a wider audience.
-   To provide a secure and reliable platform for online payments.
-   To provide a comprehensive admin panel for managing the platform.

## Functionalities

-   **User:**
    -   Browse and search for nature packages.
    -   View package details, including itinerary, price, and vendor information.
    -   Book packages and make online payments.
    -   View booking history.
-   **Vendor:**
    -   Register and create a vendor profile.
    -   Create and manage nature packages.
    -   View and manage bookings.
    -   View payment history.
-   **Admin:**
    -   Manage users, vendors, and packages.
    -   View and manage bookings and payments.
    -   Generate reports.

## Installation

1.  Clone the repository:
    ```bash
    git clone https://github.com/your-username/mangroove.git
    ```
2.  Install dependencies:
    ```bash
    composer install
    ```
3.  Set up your environment variables by copying `.env.example` to `.env` and updating the database credentials.
4.  Run the database migrations:
    ```bash
    php spark migrate
    ```
5.  Start the development server:
    ```bash
    php spark serve
    ```

## Folder Structure

The application follows the standard CodeIgniter 4 folder structure:

-   `app/`: Contains the application code, including controllers, models, views, and configuration.
-   `public/`: The web server's document root.
-   `writable/`: Directory for storing cache, logs, and other writable data.
-   `tests/`: Contains the application's test suite.

## Available Routes

### Public Routes

-   `/`: The main landing page where users can see featured packages and search for packages.
-   `/package-booking`: The page where users can book a selected package.

### Admin Routes

-   `/admin`: The main dashboard for administrators.
-   `/admin/login`: The login page for administrators.
-   `/admin/logout`: Logs out the current administrator.

### Vendor Routes

-   `/vendor`: The main dashboard for vendors.
-   `/vendor/login`: The login page for vendors.
-   `/vendor/logout`: Logs out the current vendor.
