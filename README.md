# T-shirt Print - E-commerce Website

An e-commerce website built with PHP and MySQL for selling custom-printed T-shirts. Customers browse and filter products, design the front and back of their T-shirt in an online editor, manage a cart and place orders with delivery. The interface is in French.

## Screenshots

![Screenshot_2020-05-17 Homepage](https://user-images.githubusercontent.com/42297606/97985407-849daf00-1dd8-11eb-9296-10a34640d764.png)

![Screenshot_2020-05-17 Produit](https://user-images.githubusercontent.com/42297606/97985763-fece3380-1dd8-11eb-9bce-145f9490a5a8.png)

![Screenshot_2020-05-17 panier](https://user-images.githubusercontent.com/42297606/97985873-29b88780-1dd9-11eb-962b-58112eaf4087.png)

![Screenshot_2020-05-17 Mes commaneds](https://user-images.githubusercontent.com/42297606/97985883-2cb37800-1dd9-11eb-991b-ca251fe708dd.png)

![Screenshot_2020-05-17 print](https://user-images.githubusercontent.com/42297606/97985890-2fae6880-1dd9-11eb-8ffc-ea53cb27b8e7.png)

![Screenshot_2020-05-17 T-shirt print](https://user-images.githubusercontent.com/42297606/97985899-32a95900-1dd9-11eb-98c9-66142cfd65f5.png)

## Features

- Home page presenting the shop and its manufacturing process
- Product catalogue with AJAX filtering by category (products are linked to categories, colors, sizes and gender)
- User accounts: registration, login and logout, account information pages and password change
- Email verification: an activation code is generated, stored and sent to the user by email
- Shopping cart: add, update quantity and remove products
- T-shirt designer (`print.php`): front and back canvases (Fabric.js) where the customer can add text with font, style, size and color (Spectrum color picker) and upload a front and/or back image
- Price calculation that adds a printing surcharge per printed side
- Checkout with billing and delivery details, delivery fee depending on the city (local delivery or national carrier) and a PayPal button
- "My orders" page listing the customer's orders and their status
- Custom 404 and error pages

## Tech Stack

- PHP (mysqli and PDO)
- MySQL
- HTML, CSS, Bootstrap, jQuery, jQuery UI
- Fabric.js (canvas editor), Spectrum (color picker), Owl Carousel, Magnific Popup, WOW.js

## Project Structure

```
index.php                    Home page
produit.php, produitaction.php   Product list and AJAX filtering
print.php                    T-shirt designer and order creation
Cart.php, actioncart.php, updatecart.php, removeaction.php   Cart
check-out.php, succes.php    Checkout and order confirmation
orders.php                   Customer orders
Acount *.php, action.php, login.php, logout.php   Accounts and authentication
actionverfy.php, verify.php  Email verification
config.php, connx.php, init.php   Database connections (mysqli and PDO)
header.php, footer.php       Shared layout
css/, js/, fonts/, images/, img/   Assets
```

## Getting Started

### Prerequisites

- PHP with a web server (for example XAMPP, WAMP or MAMP)
- MySQL

### Installation

1. Copy the project into your web server's document root.
2. Create a MySQL database named `projetfinformation` with the tables used by the application: `utilisateur`, `produit`, `categorie`, `color`, `taille`, `sexe`, `cart` and `commande`.
3. Set your database credentials in `config.php` (mysqli) and `connx.php` (PDO).
   For the Facebook login page, set your Facebook app secret in the `FB_APP_SECRET` environment variable (for example `SetEnv FB_APP_SECRET your_secret` in the Apache configuration); it is not stored in the code.
4. To send verification emails, configure PHP's `mail()` function on your server.
5. Open the site in your browser, for example `http://localhost/<project-folder>/index.php`.

## Usage

1. Create an account and log in.
2. Browse the products and filter them by category.
3. Add a T-shirt to the cart, then open the designer to add text and images on the front and back.
4. Go to checkout, enter your delivery details and choose your city to see the delivery fee.
5. Follow your orders from the "My orders" page.
