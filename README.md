# 💒 Wedding Invitation System

A complete wedding invitation management system built with Laravel and Vue.js. Admin can create, edit, and delete invitations with secure, random links that can be shared with guests.

This system was designed to provide a digital solution for wedding invitations, replacing traditional paper invites with secure, shareable, and eco-friendly digital invitations.

---

## 📑 Table of Contents

- [Features](#-features)
  - [Admin Dashboard](#-admin-dashboard)
  - [Secure Random Links](#-secure-random-links)
  - [Guest Invitation Page](#-guest-invitation-page)
  - [Modern UI/UX](#-modern-ui/ux)
- [Tech Stack](#-tech-stack)
- [Project Purpose](#project-purpose)
- [Installation](#-installation)
- [Screenshots](#-screenshots)
- [Future Improvements](#-future-improvements)
- [Developed By](#-developed-by)
- [License](#-license)
- [Acknowledgments](#-acknowledgments)
- [Skills Demonstrated](#-skills-demonstrated)

---

# ✨ Features

## 👰 Admin Dashboard
- Create wedding invitations
- View all invitations in one place
- Edit invitation details anytime
- Delete unwanted invitations
- One-click copy of shareable link

## 🔗 Secure Random Links
- 64-character random token generation
- Impossible-to-guess URLs (e.g., /invite/8fK92kdLqPzX7aN3s...)
- No sequential IDs exposed
- Each invitation gets a unique link

## 💝 Guest Invitation Page
- Beautiful card-style design
- Bride and groom names prominently displayed
- Wedding date and time formatting
- Venue address with Google Maps integration
- Responsive design for mobile and desktop
- Decorative floral elements

## 🎨 Modern UI/UX
- Vue.js single-page application
- Tailwind CSS for styling
- Gradient backgrounds
- Smooth animations
- Responsive design
- Interactive cards and modals

---

# 🛠️ Tech Stack
- Laravel 10
- PHP 8.2+
- MySQL
- Vue.js 3
- Vue Router 4
- Tailwind CSS
- Vite
- Axios

---

# 🌍 Project Purpose
This system was created to provide a modern, secure, and eco-friendly alternative to traditional paper wedding invitations. Key objectives include:
- Digital conservation of invitation details
- Easy sharing through social media and messaging apps
- Real-time updates without reprinting invites
- Secure unguessable links for privacy
- Cost-effective and environmentally friendly solution
  
---

# 🚀 Installation

1. **Clone Repository**
   
```bash
git clone https://github.com/dulaagamage/wedding-invites-system.git
cd wedding-invites-system
```

2. **Install Backend Dependencies**
   
```bash
composer install
```

3. **Install Frontend Dependencies**
   
```bash
npm install
```

4. **Configure Environment**
   
```bash
cp .env.example .env
php artisan key:generate
```
Update .env file with your database credentials:
```env
DB_DATABASE=wedding_invites_new
DB_USERNAME=root
DB_PASSWORD=
```

5. **Create Database**
Open phpMyAdmin or MySQL and create a database:

```sql
CREATE DATABASE wedding_invites_new;
```

6. **Run Migrations**
   
```bash
php artisan migrate
```

7. **Build Assets**
   
```bash
npm run build
```

8. **Start Development Servers**

Terminal 1 - Laravel Backend:
```bash
php artisan serve
```
Terminal 2 - Vite Frontend:
```bash
npm run dev
```

9. **Access Application**
    
Open a browser and go to: http://127.0.0.1:8000

---

# 📷 Screenshots

## Admin Dashboard
![Admin Dashboard](./screenshots/AdminDashboard.jpeg)

## Create Invitation Form
![Create Invitation Form](./screenshots/CreateInvitationForm.jpeg)

## Guest Invitation Page
![Guest Invitation](./screenshots/GuestInvitation.jpeg)

---

# 🔮 Future Improvements
- RSVP system for guest attendance confirmation
- QR code generation for easy scanning
- Email invitation delivery
- Photo gallery upload
- Countdown timer
- Multiple theme options
- Background music
- Export invitation as PDF

--- 

# 👩‍💻 Developed By

- 👩‍🎓 **Name**: H.D.H. Gamage
- 🎓 **University**: The Open University of Sri Lanka
- 📂 **GitHub**: [@dulaagamage](https://github.com/dulaagamage)
- 🔗 **LinkedIn**: [Dulanjalee Gamage](https://www.linkedin.com/in/dulanjalee-gamage-01a7aa207/)
- 📧 **Email**: dulaagamage123@gmail.com

--- 

# 📝 License
This project was created as part of a personal initiative in web application development.

Licensed under the MIT License.
Feel free to use, modify, and distribute this project with proper credit.

---

# 🙏 Acknowledgments
Special appreciation to the Laravel and Vue.js communities for providing excellent documentation and resources.

This system was designed to explore:
- Laravel API development
- Vue.js SPA architecture
- Secure token generation
- CRUD operations
- Modern web development practices
- Responsive UI/UX design

Additional thanks to the open-source community for providing the tools and resources that supported the development process.

---

# 💡 Skills Demonstrated

This project demonstrates practical experience in:
- Laravel application development
- RESTful API integration
- Full CRUD architecture
- Database design and migrations
- Vue.js component-based development
- Vue Router for SPA navigation
- Axios for API communication
- Secure random token generation
- Tailwind CSS UI development
- Responsive frontend engineering
- Git & version control practices
- Professional commit history
