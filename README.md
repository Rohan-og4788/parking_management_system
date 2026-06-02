# 🚗 Parking Management System

A smart and efficient Parking Management System designed to streamline vehicle parking operations, manage parking slots, monitor vehicle entries and exits, and improve parking space utilization. The system provides a user-friendly interface for administrators and users to manage parking activities in real time.

---

## 📌 Overview

The Parking Management System automates the process of managing parking spaces, reducing manual effort and improving efficiency. It helps parking administrators track vehicle records, parking availability, fee collection, and parking history through a centralized dashboard.

---

## ✨ Features

### 🚘 Vehicle Management

* Register vehicle entry and exit
* Store vehicle details
* Track parked vehicles
* Search vehicle records

### 🅿️ Parking Slot Management

* Add parking slots
* Update slot availability
* Monitor occupied and vacant slots
* Real-time parking status

### 💳 Payment Management

* Parking fee calculation
* Payment history tracking
* Automated billing
* Revenue management

### 📊 Dashboard & Analytics

* Total Vehicles Parked
* Available Parking Slots
* Occupied Parking Slots
* Daily Revenue Reports
* Parking Usage Statistics

### 🔔 Notifications

* Parking availability alerts
* Entry and exit notifications
* Payment reminders

### 🔐 Authentication & Security

* Admin Login
* Secure User Authentication
* Protected Routes
* Role-Based Access Control

---

## 🛠️ Tech Stack

### Frontend

* React.js
* TypeScript
* Tailwind CSS
* Vite
* Axios

### Backend

* Node.js
* Express.js
* TypeScript

### Database

* MongoDB / PostgreSQL

### Authentication

* JWT (JSON Web Tokens)
* bcrypt

### Development Tools

* Git & GitHub
* Postman
* VS Code

---

## 📂 Project Structure

```bash
parking-management-system/
│
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── services/
│   │   ├── hooks/
│   │   └── assets/
│   │
│   └── package.json
│
├── backend/
│   ├── src/
│   │   ├── controllers/
│   │   ├── routes/
│   │   ├── middleware/
│   │   ├── models/
│   │   └── config/
│   │
│   └── package.json
│
├── screenshots/
├── README.md
└── .gitignore
```

---

## 🌐 Live Demo

🔗 Live Website: https://your-live-demo-link.com

---

## 🎥 Demo Video

▶️ Watch Project Demo:

https://your-demo-video-link.com

---

## 📸 Screenshots

### 🏠 Dashboard

![Dashboard](./screenshots/dashboard.png)

### 🚘 Vehicle Entry Management

![Vehicle Entry](./screenshots/vehicle-entry.png)

### 🅿️ Parking Slot Monitoring

![Parking Slots](./screenshots/parking-slots.png)

### 💳 Payment Management

![Payments](./screenshots/payments.png)

### 📊 Reports & Analytics

![Reports](./screenshots/reports.png)

---

## ⚙️ Installation

### Clone Repository

```bash
git clone https://github.com/your-username/parking-management-system.git
```

### Navigate to Project

```bash
cd parking-management-system
```

### Install Frontend Dependencies

```bash
cd frontend
npm install
```

### Install Backend Dependencies

```bash
cd ../backend
npm install
```

### Configure Environment Variables

Create a `.env` file inside the backend folder:

```env
PORT=5000

DATABASE_URL=your_database_connection_string

JWT_SECRET=your_secret_key

CLIENT_URL=http://localhost:5173
```

### Start Backend Server

```bash
npm run dev
```

### Start Frontend Server

```bash
cd ../frontend
npm run dev
```

---

## 📡 API Endpoints

### Authentication

```http
POST /api/auth/register
POST /api/auth/login
```

### Vehicles

```http
GET    /api/vehicles
POST   /api/vehicles
PUT    /api/vehicles/:id
DELETE /api/vehicles/:id
```

### Parking Slots

```http
GET    /api/slots
POST   /api/slots
PUT    /api/slots/:id
DELETE /api/slots/:id
```

### Payments

```http
GET    /api/payments
POST   /api/payments
```

---

## 🎯 Future Enhancements

* 📷 Automatic Number Plate Recognition (ANPR)
* 📱 Mobile Application
* 🛰️ Real-Time Parking Space Detection
* 🔔 SMS & Email Notifications
* 💳 Online Payment Integration
* 🤖 AI-Based Parking Predictions
* 🚦 Smart Traffic Guidance
* 📈 Advanced Analytics Dashboard

---

## 🧪 Testing

Run tests using:

```bash
npm test
```

---

## 🤝 Contributing

Contributions are welcome!

1. Fork the repository
2. Create a feature branch

```bash
git checkout -b feature/new-feature
```

3. Commit changes

```bash
git commit -m "Added new feature"
```

4. Push changes

```bash
git push origin feature/new-feature
```

5. Create a Pull Request

---

## 👨‍💻 Author

**Rohan Vyavahare**

* GitHub: https://github.com/Rohan-og4788

---

## 📜 License

This project is licensed under the MIT License.

---

## ⭐ Support

If you found this project useful, please give it a ⭐ on GitHub.

Your support helps improve the project and encourages future development.
