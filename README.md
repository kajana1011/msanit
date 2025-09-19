# MSANIT Student Portal

## 📌 Project Overview
The **MSANIT Student Portal** is designed for the **Muslim Student Association of the National Institute of Transport (MSANIT)**.  
It provides a simple and secure platform for student registration, access to announcements, and joining WhatsApp groups based on academic year.

---

## 🎯 Purpose
- Allow students to self-register.
- Provide secure login for students and admins.
- Display announcements from admins.
- Enable students to join their academic year’s WhatsApp group.

---

## 📍 Scope
- **Student Registration**: Full Name, Registration Number, Course, Academic Year, Phone Number, Password.  
- **Student Dashboard**: View announcements and WhatsApp group link.  
- **Admin Dashboard**: Post, edit, delete announcements; view student registrations.  
- **WhatsApp Group Integration**: Academic year–based group links.  

---

## 👥 Intended Users
- **Muslim Students of NIT**  
- **MSANIT Administrators**

---

## ⚙️ Functional Requirements
### 🧑‍🎓 Student
- Register through the homepage.
- Login with Registration Number + Password.
- View latest announcements.
- Access WhatsApp group link for their academic year.

### 👨‍💻 Admin
- Accounts pre-inserted into the database.
- Login using the same portal.
- Access **Admin Dashboard**:
  - Manage announcements (create, edit, delete).
  - View registered students (read-only).

---

## 🔐 Non-Functional Requirements
- **Security**: Encrypted passwords, protected admin features.  
- **Usability**: Simple, mobile-friendly design.  
- **Reliability**: Works across all modern browsers, supports light to moderate traffic.  

---

## 🗄️ Database Structure
### Users Table
- ID  
- Full Name  
- Registration Number  
- Course  
- Academic Year  
- Phone Number  
- Password (hashed)  
- Role (student/admin)  

### Announcements Table
- ID  
- Title  
- Content  
- Date Posted  
- Posted By (Admin ID)  

### Groups Table
- ID  
- Academic Year  
- WhatsApp Group Link  

---

## 🔑 System Roles
| Role    | Access Level                  |
|---------|-------------------------------|
| Student | Register, Login, View Notices |
| Admin   | Login, Manage Notices         |

---

## 🚫 Limitations
- No messaging or commenting features.  
- Admins must be added manually to the system (not via registration page).  

---

## ✅ Conclusion
The MSANIT Student Portal offers a **secure, mobile-friendly, and easy-to-use** platform to streamline student registration, announcements, and group communication.  
It enhances student onboarding and ensures smooth access to information within the association.
