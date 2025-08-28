<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vaccination Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(to bottom right, #000, #660000);
      min-height: 100vh;
      overflow-x: hidden;
    }

    header {
      background-color: #1a1a1a;
      padding: 30px 40px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 3px solid #ff3c3c;
    }

    header h2 {
      color: #ff3c3c;
      font-size: 30px;
      display: flex;
      align-items: center;
    }

    header nav a {
      color: #fff;
      margin: 0 20px;
      text-decoration: none;
      font-weight: 500;
      font-size: 16px;
    }

    /* Updated Syringe logo with more details */
    .logo {
      position: relative;
      width: 50px;
      height: 100px;
      background-color: #b30000;
      border-radius: 10px;
      margin-right: 15px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .logo::before {
      content: '';
      position: absolute;
      top: -5px;
      left: 12px;
      width: 25px;
      height: 10px;
      background-color: #ff3c3c;
      border-radius: 5px;
    }

    .logo .needle {
      position: absolute;
      top: -25px;
      width: 2px;
      height: 25px;
      background-color: #ff3c3c;
    }

    .logo .syringe-bar {
      position: absolute;
      top: 50%;
      width: 20px;
      height: 10px;
      background-color: #ff3c3c;
      border-radius: 5px;
      transform: translateY(-50%);
    }

    .heartbeat {
      position: absolute;
      bottom: -15px;
      width: 100%;
      height: 3px;
      background: transparent;
      border: 2px solid #ff3c3c;
      animation: heartbeat 1.5s infinite linear;
    }

    .heartbeat::before {
      content: "";
      position: absolute;
      width: 10px;
      height: 10px;
      background-color: #ff3c3c;
      border-radius: 50%;
      top: -5px;
      animation: heartbeat-anim 1.5s infinite linear;
    }

    @keyframes heartbeat {
      0%, 100% {
        transform: scaleX(1);
      }
      50% {
        transform: scaleX(1.2);
      }
    }

    @keyframes heartbeat-anim {
      0%, 100% {
        transform: translateY(0);
      }
      50% {
        transform: translateY(-5px);
      }
    }

    .container {
      padding: 60px 30px 30px;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .card {
      background-color: #b30000;
      color: #fff;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgba(255, 0, 0, 0.3);
      transition: transform 0.5s ease, box-shadow 0.5s ease;
      font-weight: bold;
      text-align: center;
      font-size: 18px;
      position: relative;
    }

    .card img {
      width: 80px;
      height: 80px;
      margin-bottom: 15px;
    }

    .card:hover {
      transform: scale(1.1) translateY(-10px);
      box-shadow: 0 14px 30px rgba(255, 0, 0, 0.6);
    }

    footer {
      background-color: #111;
      padding: 40px 30px;
      color: #ccc;
      border-top: 2px solid #ff3c3c;
    }

    footer h3 {
      color: #ff3c3c;
      margin-bottom: 10px;
    }

    footer a {
      color: #ccc;
      text-decoration: none;
      font-size: 14px;
    }

    footer p {
      font-size: 14px;
    }

    .footer-columns {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
    }

    .footer-column {
      flex: 1;
      min-width: 180px;
      margin-bottom: 20px;
    }

    .footer-bottom {
      text-align: center;
      margin-top: 30px;
      font-size: 13px;
      color: #777;
    }
  </style>
</head>
<body>
  <header>
    <div style="display: flex; align-items: center;">
      <div class="logo">
        <div class="needle"></div>
        <div class="syringe-bar"></div>
        <div class="heartbeat"></div>
      </div>
      <h2>Vaccination Management</h2>
      <small style="color: #ccc; font-size: 14px;">"Ensuring a healthier tomorrow, one vaccine at a time."</small>
    </div>
    <nav>
      <a href="#">Dashboard</a>
      <a href="#">Hospitals</a>
      <a href="#">Reports</a>
      <a href="#">Logout</a>
    </nav>
  </header>

  <div class="container">
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/387/387547.png" alt="Child Details" />
      All child details
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/747/747310.png" alt="Vaccination Date" />
      Date &amp; time of vaccination
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" alt="Report" />
      Report of vaccination (Date wise)
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/2798/2798095.png" alt="Vaccine List" />
      List of vaccine (Available / Unavailable)
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/2099/2099190.png" alt="Requests" />
      Requests from parents (Approve / Reject)
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/1077/1077046.png" alt="Hospital Management" />
      Add / Update / Delete Hospital
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/888/888879.png" alt="Hospitals List" />
      List of hospitals
    </div>
    <div class="card">
      <img src="https://cdn-icons-png.flaticon.com/512/3500/3500833.png" alt="Booking Details" />
      Booking Details
    </div>
  </div>

  <footer>
    <div class="footer-columns">
      <div class="footer-column">
        <h3>About Us</h3>
        <p>We provide a secure and easy vaccination tracking system for hospitals, parents, and administrators to ensure timely immunization for every child.</p>
      </div>
      <div class="footer-column">
        <h3>Quick Links</h3>
        <ul style="list-style: none; padding-left: 0;">
          <li><a href="#">Dashboard</a></li>
          <li><a href="#">Hospitals</a></li>
          <li><a href="#">Vaccination Reports</a></li>
          <li><a href="#">Help</a></li>
        </ul>
      </div>
      <div class="footer-column">
        <h3>Contact</h3>
        <p>📍 Block A, Main Road, Karachi</p>
        <p>📞 +92 300 1234567</p>
        <p>✉️ info@vaccination.pk</p>
      </div>
    </div>
    <div class="footer-bottom">
      &copy; 2025 Vaccination Management. All Rights Reserved.
    </div>
  </footer>
</body>
</html>
