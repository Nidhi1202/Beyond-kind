# Beyond Kind

> A transparent donation and NGO discovery platform that connects donors with lesser-known NGOs across India.

---

## Publication

**This project was published as a research paper in Springer Nature (Scopus-indexed).**

> **Beyond Kind: Empowering Non-Governmental Organizations (NGOs) in India**
> 8th International Conference on Information and Communication Technology for Competitive Strategies (ICTCS 2023) · Jaipur, India
> Published in **Springer Lecture Notes in Networks and Systems (LNNS)**, 2024

[![Springer](https://img.shields.io/badge/Published-Springer%20LNNS-blue)](https://link.springer.com/chapter/10.1007/978-981-97-0210-7_25)
[![Scopus](https://img.shields.io/badge/Indexed-Scopus-orange)](https://link.springer.com/chapter/10.1007/978-981-97-0210-7_25)

**Read the paper →** https://link.springer.com/chapter/10.1007/978-981-97-0210-7_25

---

## About

**Mini Project — Bachelor of Engineering (TE), Computer Engineering**
Fr. Conceicao Rodrigues Institute of Technology, Vashi, Navi Mumbai | University of Mumbai | 2022–23

**Team:** Nidhi Shrivastav · Atharva Suryavanshi · Ojas Mhatre
**Supervisor:** Mrs. Dakshayani R

---

## Problem Statement

Over 147,315 NGOs exist in India, yet many struggle financially due to lack of awareness and donor trust. Less than 0.5% of NGOs have a digital presence, making them undiscoverable. Beyond Kind acts as a single umbrella platform where small, genuine NGOs can list themselves, receive donations, and organise events — giving them the visibility they deserve.

---

## Features

| Feature | Description |
|---|---|
| **Home** | Landing page with mission overview, feature highlights, and photo gallery of NGO events |
| **About Us** | Background, motivation, and team information |
| **NGO Directory** | Searchable, column-filterable table of listed NGOs |
| **Events** | Upcoming and past events organised by partner NGOs |
| **Donation** | Donate any amount directly to an NGO via Razorpay payment gateway |
| **Donation Perks** | Leaderboard of top donors with reward recognition |
| **User Auth** | Secure sign-up and login with bcrypt password hashing |
| **Dashboard** | Protected user dashboard showing quick actions and login activity |
| **Payment Success** | Acknowledgment page shown after a successful donation |

---

## How It Works

1. User visits the site and browses the NGO directory or upcoming events
2. User registers / logs in to their account
3. User selects an NGO and clicks **Donate**
4. Checkout form collects name, email, and mobile → redirects to Razorpay
5. On successful payment, a confirmation page is shown
6. Top donors appear on the **Donation Perks** leaderboard

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 4.5, JavaScript |
| Backend | PHP 7+ |
| Database | MySQL |
| Payment Gateway | Razorpay |
| Animations | AOS (Animate on Scroll) |
| UI Libraries | jQuery, Owl Carousel, FontAwesome, Boxicons |

---

## Local Setup

### Prerequisites
- [XAMPP](https://www.apachefriends.org/) (Apache + PHP + MySQL — free, one-click install)
- PHP 7.4 or higher (included in XAMPP)

### Steps

**1. Clone the repository**
```bash
git clone https://github.com/YOUR_USERNAME/beyond-kind.git
```

**2. Copy the project into XAMPP's web root**
```
C:/xampp/htdocs/beyond-kind/
```

**3. Set up the database**

Open phpMyAdmin (`http://localhost/phpmyadmin`) → click **Import** → select `schema.sql` → click **Go**.

Or run from terminal:
```bash
mysql -u root -p < schema.sql
```

**4. Configure your credentials**
```bash
cp config/config.example.php config/config.php
```
Open `config/config.php` and fill in your MySQL password and Razorpay test key.

**5. Start XAMPP and open the site**

In XAMPP Control Panel → Start **Apache** and **MySQL**, then visit:
```
http://localhost/beyond-kind/index.html
```

### Test Account

| Field    | Value      |
|----------|------------|
| Username | `testuser` |
| Password | `test123`  |

---

## Project Structure

```
Beyond-Kind-final/
│
├── index.html               # Home page
├── aboutus.html             # About Us page
├── events.html              # Events listing (page 1)
├── events-2.html            # Events listing (page 2)
├── Donation.html            # Donation page
├── Donation Perks.html      # Top donor leaderboard
├── NGO list.html            # Searchable NGO directory
├── Profile.html             # User profile page
│
├── pages/
│   ├── user_login_page.php  # Login form
│   ├── user_login.php       # Login handler (prepared statements)
│   ├── user_signup.php      # Registration form + handler
│   ├── user_index.php       # Protected user dashboard
│   └── user_logout.php      # Session logout
│
├── Payment/
│   ├── checkout.php         # Donation checkout form
│   ├── payscript.php        # Razorpay payment integration
│   └── success.php          # Payment success page
│
├── config/
│   ├── dbconn.php           # Database connection
│   ├── config.example.php   # Credentials template (commit this)
│   └── config.php           # Your real credentials — DO NOT commit (gitignored)
│
├── schema.sql               # Full database schema + sample test user
└── .gitignore               # Keeps credentials off GitHub
```

---

## Security

- Passwords hashed with **bcrypt** via `password_hash()` — no plain text or MD5 storage
- All database queries use **prepared statements** — no SQL injection possible
- `config/config.php` is listed in `.gitignore` — credentials never reach GitHub
- All user-facing output escaped with `htmlspecialchars()` — no XSS
- Session ID regenerated on login — prevents session fixation attacks

---

## Future Scope

- Admin panel for managing NGOs, donations, and users
- Complaint / feedback section for users
- Email receipt generation after successful donation
- Real-time NGO fund utilisation transparency dashboard
- Integration with NGO Darpan (government NGO registry)

---

## Academic Details

| Field | Detail |
|---|---|
| Institute | Fr. C. Rodrigues Institute of Technology, Vashi |
| Department | Computer Engineering |
| Degree | Bachelor of Engineering (Third Year) |
| University | University of Mumbai |
| Year | 2022 – 2023 |
| Supervisor | Mrs. Dakshayani R |
| Project Coordinator | Dr. Chhaya Pawar |
| Head of Department | Dr. Lata Ragha |

---

## License

Developed for academic purposes at FCRIT. Feel free to use as a reference or learning resource.
