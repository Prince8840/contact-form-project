# Contact Form Project

A responsive contact form built with HTML, CSS, JavaScript, and PHP. It uses **PHPMailer** with **Brevo (Sendinblue) SMTP** to send form submissions directly to your email inbox.

---

## Features

- Glassmorphism UI design with a floating card animation
- Client-side form validation (JavaScript)
- Server-side email sending via PHPMailer + Brevo SMTP
- Success page shown after a message is sent
- Reply-To set to the sender's email for easy replies

---

## Project Structure

```
contact-form-project/
├── index.html          # Contact form UI
├── send_email.php      # PHP backend – handles form & sends email
├── css/
│   └── style.css       # Glassmorphism styling (Poppins font)
├── js/
│   └── validation.js   # Client-side form validation
└── PHPMailer/
    ├── PHPMailer.php
    ├── SMTP.php
    └── Exception.php
```

---

## Form Fields

| Field    | Required | Notes                     |
|----------|----------|---------------------------|
| Full Name | Yes     |                           |
| Email     | Yes     | Must be a valid format    |
| Mobile    | Yes     | Must be exactly 10 digits |
| Subject   | Yes     |                           |
| Company   | No      | Optional                  |
| Message   | Yes     |                           |

---

## Requirements

- [XAMPP](https://www.apachefriends.org/) (Apache + PHP)
- PHP 7.2 or higher
- A [Brevo](https://www.brevo.com/) (formerly Sendinblue) account with SMTP credentials

---

## Setup & Installation

### 1. Clone / Copy the project

Place the project folder inside your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\contact-form-project\
```

### 2. Configure SMTP credentials

Open `send_email.php` and update the following values with your own Brevo SMTP credentials:

```php
$mail->Host     = 'smtp-relay.brevo.com';
$mail->Username = 'your-brevo-login@smtp-brevo.com';
$mail->Password = 'your-brevo-smtp-key';
$mail->Port     = 587;
```

Also update the sender and recipient email addresses:

```php
$mail->setFrom('your-verified-email@gmail.com', 'Website Contact');
$mail->addAddress('your-inbox@gmail.com');
```

### 3. Start XAMPP

- Open the **XAMPP Control Panel**
- Start **Apache**

### 4. Open the form in your browser

```
http://localhost/contact-form-project/index.html
```

---

## How It Works

1. The user fills out the form and clicks **Send Message**.
2. `validation.js` validates all required fields before submission.
3. The form POSTs to `send_email.php`.
4. PHPMailer connects to Brevo's SMTP server and sends an HTML email to the configured recipient.
5. On success, the user sees a confirmation page with an option to submit another response.

---

## Code Flow — How Each Language Works

This section explains the role of each language/file and how they connect to each other.

---

### 1. HTML (`index.html`) — The Skeleton

HTML is the foundation. It defines the structure of the contact form that the user sees in the browser.

- Creates a `<form>` element with `action="send_email.php"` and `method="POST"`.
  - `action` tells the browser **where to send the data** (to `send_email.php`) when the form is submitted.
  - `method="POST"` means the form data is sent **in the request body**, not in the URL.
- Each `<input>` and `<textarea>` has a `name` attribute (e.g. `name="email"`). PHP uses these `name` values to read the data on the server side.
- The `<form>` tag has `onsubmit="return validateForm();"` — this calls the JavaScript function **before** the form is submitted. If the function returns `false`, the form is **blocked** and never reaches PHP.
- Links to `css/style.css` via `<link>` and to `js/validation.js` via `<script>` — this is how HTML connects to CSS and JavaScript.

```
User opens browser
       ↓
  index.html loads
       ↓
  Browser fetches style.css  →  Page gets styled
  Browser fetches validation.js  →  JS is ready to run
```

---

### 2. CSS (`css/style.css`) — The Appearance

CSS controls how the page **looks**. It runs entirely in the browser and has no effect on the form's logic.

- Sets a **dark gradient background** on the `body` using `linear-gradient(135deg, #0f2027, #203a43, #2c5364)`.
- Styles `.contact-box` with **glassmorphism** — a frosted-glass effect using:
  - `background: rgba(255,255,255,0.12)` — semi-transparent white background.
  - `backdrop-filter: blur(18px)` — blurs whatever is behind the card.
  - `box-shadow` — adds a deep shadow to lift the card off the background.
- Adds a **floating animation** (`@keyframes float`) that gently moves the card up and down on a loop.
- Styles all `<input>` and `<textarea>` fields with a glowing cyan **focus effect** using `box-shadow` on `:focus`.
- Styles the submit `<button>` with a green-to-blue gradient and a **scale + glow hover effect**.
- Imports the **Poppins** font from Google Fonts and applies it globally.

CSS does **not** communicate with JavaScript or PHP — it purely reacts to HTML elements and user interactions (`:hover`, `:focus`).

---

### 3. JavaScript (`js/validation.js`) — The Gatekeeper

JavaScript runs in the browser and acts as a **first line of defence** before any data is sent to the server.

- The `validateForm()` function is triggered by the form's `onsubmit` event (defined in HTML).
- It reads each field's value using `document.getElementById("fieldId").value.trim()`.
- It checks each field one by one:
  - **Name** — must not be empty.
  - **Email** — must not be empty and must match the regex pattern `/^[^\s@]+@[^\s@]+\.[^\s@]+$/`.
  - **Mobile** — must not be empty and must match `/^[0-9]{10}$/` (exactly 10 digits).
  - **Subject** — must not be empty.
  - **Message** — must not be empty.
- If any check **fails**, it shows an `alert()`, focuses the invalid field, and `return false` — this cancels the form submission entirely. PHP never runs.
- If all checks **pass**, it `return true` — the browser proceeds to POST the data to `send_email.php`.

```
User clicks "Send Message"
       ↓
validateForm() runs in browser
       ↓
  ┌─ Validation FAILS → alert shown, form blocked, PHP not called
  └─ Validation PASSES → form data POSTed to send_email.php
```

> JavaScript validation is for **user experience** (instant feedback). It can be bypassed, so the server should also validate — which is a future improvement for this project.

---

### 4. PHP (`send_email.php`) — The Engine

PHP runs on the **server** (Apache via XAMPP), not in the browser. The browser never sees the PHP code — it only sees the HTML output PHP produces.

**Detailed step-by-step flow inside `send_email.php`:**

**1) PHPMailer files load hote hain**
```php
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
```
- `require_once` ka matlab: file ek hi baar include karo.
- `__DIR__` current folder ka absolute path deta hai.
- Agar ye files load nahi hoti, script aage run nahi karegi.

**2) Mailer object create hota hai**
```php
$mail = new \PHPMailer\PHPMailer\PHPMailer(true);
```
- Ye PHPMailer ka object banata hai.
- `true` pass karne se exceptions enable hoti hain (error aane par `catch` block me control jaata hai).

**3) SMTP configuration set hoti hai (Brevo)**
```php
$mail->isSMTP();
$mail->Host       = 'smtp-relay.brevo.com';
$mail->SMTPAuth   = true;
$mail->Username   = '...';
$mail->Password   = '...';
$mail->SMTPSecure = 'tls';
$mail->Port       = 587;
```
- Email direct send nahi hoti; pehle SMTP server par authenticated connection banta hai.
- `tls + 587` secure encrypted transmission ke liye use hota hai.

**4) Sender aur receiver set hote hain**
```php
$mail->setFrom('your-verified-email@gmail.com', 'Website Contact');
$mail->addAddress('your-inbox@gmail.com');
```
- `setFrom` = mail kis identity se jaayegi.
- `addAddress` = mail kis inbox me receive hogi.

**5) Form data `$_POST` se read hota hai**
```php
$name    = $_POST['name'] ?? '';
$email   = $_POST['email'] ?? '';
$mobile  = $_POST['mobile'] ?? '';
$subject = $_POST['subject'] ?? '';
$company = $_POST['company'] ?? '';
$message = $_POST['message'] ?? '';
```
- `$_POST` PHP ka superglobal array hai.
- HTML form ke `name` attributes hi yaha keys bante hain.
- `?? ''` fallback deta hai agar value missing ho.

**6) Reply-To set hota hai (optional)**
```php
if (!empty($email)) {
    $mail->addReplyTo($email, $name);
}
```
- Isse inbox me Reply button dabane par response user ke email par jaata hai.

**7) Email body build hoti hai aur send hoti hai**
```php
$mail->isHTML(true);
$mail->Subject = 'New Contact Form Submission';
$mail->Body = "
    <h2>New Contact Message</h2>
    <p><b>Name:</b> $name</p>
    <p><b>Email:</b> $email</p>
    <p><b>Mobile:</b> $mobile</p>
    <p><b>Subject:</b> $subject</p>
    <p><b>Company:</b> $company</p>
    <p><b>Message:</b><br>$message</p>
";
$mail->send();
```
- `isHTML(true)` se formatted HTML email jaati hai.
- Variables (`$name`, `$email`, etc.) runtime par actual values se replace ho jaate hain.
- `$mail->send()` SMTP server ko final send request karta hai.

**8) Browser ko response diya jaata hai**
- Send success hone par script ek full HTML success page `echo` karti hai.
- Agar error aata hai to `catch` block me:
```php
echo 'Mail Error: ' . $mail->ErrorInfo;
```
- Isse exact reason milta hai (example: wrong SMTP password, auth failure, server unreachable).

**Quick PHP execution chain:**
```text
POST request aati hai
→ PHPMailer load
→ SMTP login/config
→ form data read
→ email compose
→ send()
→ success page OR error message
```

---

### Full End-to-End Flow Diagram

```
┌─────────────────────────────────────────────────────────────┐
│                        BROWSER                              │
│                                                             │
│  index.html  ──loads──►  style.css   (page styled)          │
│      │        ──loads──►  validation.js  (JS ready)         │
│      │                                                      │
│  User fills form & clicks "Send Message"                    │
│      │                                                      │
│  validateForm() runs                                        │
│      ├── FAIL → alert shown, stays on page                  │
│      └── PASS → HTTP POST request sent ──────────────────┐  │
└──────────────────────────────────────────────────────────┼──┘
                                                           │
┌──────────────────────────────────────────────────────────┼──┐
│                     SERVER (XAMPP/Apache)                 ▼  │
│                                                             │
│  send_email.php receives $_POST data                        │
│      │                                                      │
│      ├── Loads PHPMailer                                    │
│      ├── Connects to Brevo SMTP (port 587, TLS)             │
│      ├── Builds HTML email with form data                   │
│      └── Sends email to admin inbox                         │
│             │                                              │
│             ├── SUCCESS → outputs success HTML page         │
│             └── FAILURE → outputs error message             │
└─────────────────────────────────────────────────────────────┘
                           │
┌──────────────────────────▼──────────────────────────────────┐
│                        BROWSER                              │
│  Displays success page or error message to user             │
└─────────────────────────────────────────────────────────────┘
```

---

## Technologies Used

- **HTML5** – Form structure
- **CSS3** – Glassmorphism design, animations, Google Fonts (Poppins)
- **JavaScript** – Client-side validation
- **PHP** – Server-side email processing
- **[PHPMailer](https://github.com/PHPMailer/PHPMailer)** – SMTP email library
- **[Brevo SMTP](https://www.brevo.com/)** – Email delivery service

---

## Security Note

> Never commit your real SMTP password or API keys to a public repository.  
> Consider using a `.env` file or environment variables to store sensitive credentials.
