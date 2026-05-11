# Razorpay Payment Gateway Integration

A PHP-based web project demonstrating secure integration of the Razorpay payment gateway for accepting online payments.

## 🚀 Features

* Razorpay Checkout integration
* Create payment orders
* Success / failure handling
* Payment verification with signature
* Responsive frontend UI
* Basic transaction flow

## 🛠 Tech Stack

* PHP
* Razorpay API
* HTML/CSS/Bootstrap
* JavaScript
* MySQL (optional for storing payments)

## 📂 Project Structure

```bash
/razorpay-payment-gateway
├── index.php
├── checkout.php
├── success.php
├── failed.php
├── config.php
└── assets/
```

## ⚙️ Setup Instructions

1. Clone or download the project.
2. Add your Razorpay Key ID and Key Secret in `config.php`.
3. Start local server using XAMPP/WAMP.
4. Open the project in browser.

## 🔑 Razorpay Keys

```php
$keyId = 'YOUR_KEY_ID';
$keySecret = 'YOUR_KEY_SECRET';
```

## ▶️ Run Project

```bash
http://localhost/RazorpayPaymentGateway/
```

## 💳 Test Mode

Use Razorpay test credentials and test cards from Razorpay dashboard.

