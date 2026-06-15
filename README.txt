Techno-Cart 🛒

Techno-Cart is a simple e-commerce website for an electronics store, built using **HTML, CSS, JavaScript, and PHP** with a **MySQL** backend. It allows users to browse products, manage a shopping cart, register/log in, and place orders.

✨ Features

- Product Listing – Browse accessories with images, names, and prices, each with "Add to Cart" and "Buy Now" options.
- Shopping Cart – Items are stored in the browser using `localStorage`, with quantity controls (increase/decrease/remove) and an automatically calculated total.
- User Registration – New users can create an account with personal details, contact info, address, and a validated password.
- Login & Session Management – Users sign in with email/phone and password; PHP sessions and `localStorage` track the logged-in user.
- Form Validation – Client-side JavaScript validation for email, phone number, password strength, PIN code, and more, with real-time feedback.
- Protected Pages – The Cart and Buy pages check login status and redirect unauthenticated users to the Sign In page.
- Order Placement – Choose delivery type (standard/express/same-day) and payment method (COD/UPI/Card/Net Banking), apply a promo code, and place an order.
- Dynamic Navigation – The navbar shows a live cart item count that updates as items are added.

🛠️ Tech Stack

| Layer    | Technology                |
|----------|---------------------------|
| Frontend | HTML, CSS, JavaScript     |
| Backend  | PHP                       |
| Database | MySQL                     |

📁 Project Structure
Techno-Cart/
├── Techno-Cart.html      # Home page
├── Accessories.html      # Product listing page
├── Cart.html             # Shopping cart page
├── Buy.html              # Order placement page
├── Signin.html           # User login page
├── Signin.css            # Stylesheet for Sign In page
├── signin.php            # Login backend logic
├── Register.html         # User registration page
├── register.CSS          # Stylesheet for Register page
├── register.php          # Registration backend logic
├── db.php                # Database connection
├── Technocart_dbms.txt   # Database schema (users table)
└── TC images/            # Product images
```

🗄️ Database

The project uses a single MySQL database, `technocart`, with one table:

**users** – stores registered customer details (name, email, phone, password, date of birth, gender, address, city, pincode, state) used for login and order processing.

The schema is available in `Technocart_dbms.txt`.

🚀 Getting Started

1. Clone this repository.
2. Set up a local server environment (e.g., XAMPP/WAMP) with PHP and MySQL.
3. Create the `technocart` database and run the SQL script in `Technocart_dbms.txt`.
4. Update database credentials in `db.php` if needed.
5. Place the project folder in your server's root directory (e.g., `htdocs`) and open `Techno-Cart.html` in your browser.

📌 Future Enhancements

- Hash passwords before storing them in the database for better security.
- Store the shopping cart in the database so it persists across devices.
- Add product search/filtering and an order history page.

👤 Author

Aayush Patil
