# Online Shopping Cart

A PHP and MySQL web application developed for ECPI University's SDC310L course. The application displays a database-backed product catalog, lets users add, decrease, and remove items, calculates the order total, and clears the cart at checkout. Its Model-View-Controller (MVC) structure separates database operations, request processing, and presentation.

## Getting Started

1. Install XAMPP (Apache, PHP, MySQL/MariaDB, and phpMyAdmin).
2. Copy or clone this repository into the XAMPP `htdocs/OnlineShoppingCart` directory.
3. Start Apache and MySQL in the XAMPP Control Panel.
4. Open `http://localhost/phpmyadmin/`, create a database named `onlineshoppingcartdb`, select it, and import `onlineshoppingcartdb.sql`.
5. Review the database settings in `db.php`. The included settings are intended for local XAMPP development; use your own credentials if needed.
6. Navigate to `http://localhost/OnlineShoppingCart/`.

## Application Features

- Product catalog with five sample products, descriptions, prices, and cart quantities.
- Add, decrease, and remove items from the cart.
- Shopping cart summary with product totals, 5% tax, 10% shipping and handling, and order total.
- Checkout that clears the cart and returns to the catalog.
- Shared CSS styling and MVC organization.

## Project Structure

- `index.php`, `cart.php`, `update_cart.php`, `checkout.php`: Application entry points.
- `db.php`: MySQL connection.
- `models/`: Product and cart database operations.
- `controllers/`: Catalog, cart, update and checkout request handling.
- `views/`: Catalog and cart user interfaces.
- `style.css`: Application styling.
- `onlineshoppingcartdb.sql`: Database structure and five sample products.

## Testing

The main validation areas include catalog display, adding and increasing quantities, decreasing quantities to zero, removing items, cart totals, navigation, and checkout. The order calculations use a 5% tax and a 10% shipping charge. The project is intended for local XAMPP use; it does not implement accounts, real payment processing, or separate carts for multiple users.

## Project Summary

### Project Name
Online Shopping Cart

### Project Description
The goal of this project was to create a functional PHP web application that allows users to browse products, manage a shopping cart, and calculate order totals. Product and cart information are stored in a MySQL database, while MVC keeps the application organized.

### Project Tasks
1. Set up XAMPP, phpMyAdmin, and the GitHub repository.
2. Create the MySQL database, products table, cart items table, and sample product records.
3. Develop the catalog and shopping cart pages and connect the PHP application to the database.
4. Implement cart operations, order calculations, and checkout.
5. Reorganize the application using MVC with models, views, and controllers.
6. Review navigation, styling, cart behavior, and calculation logic; document the test procedures.
7. Prepare the final README, project plan, testing document, and GitHub submission.

### Project Skills Learned
- PHP web application development and debugging
- MySQL database design and CRUD operations
- HTML and CSS for user interfaces
- Model-View-Controller architecture
- Project planning, testing, and technical documentation
- Git and GitHub version control

### Languages and Technologies Used
- PHP: server-side application logic
- SQL and MySQL/MariaDB: database storage and queries
- HTML and CSS: interface structure and styling
- XAMPP and phpMyAdmin: local development and database administration
- Git and GitHub: version control

### Development Process Used
Iterative development using weekly project milestones. I first established the database and application framework, added database support, reorganized the project using MVC, and then reviewed the application and testing requirements.

### Link to Project
[OnlineShoppingCart Repository](https://github.com/lucjus5243/OnlineShoppingCart)
