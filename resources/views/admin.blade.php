<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Modern</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      background-color: #f5f7fa;
    }
    .sidebar {
      background-color: white;
      height: 100vh;
      border-right: 1px solid #ddd;
      padding-top: 20px;
    }
    .sidebar a {
      display: flex;
      align-items: center;
      padding: 10px 15px;
      color: #333;
      text-decoration: none;
      border-radius: 8px;
      margin-bottom: 5px;
      font-weight: 500;
    }
    .sidebar a.active,
    .sidebar a:hover {
      background-color: #e8f0fe;
      color: #4e73df;
    }
    .stat-card {
      border-radius: 12px;
      background-color: white;
      padding: 15px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .stat-value {
      font-size: 1.4rem;
      font-weight: bold;
    }
    .stat-label {
      font-size: 0.9rem;
      color: gray;
    }
    .logout-btn {
      display: block;
      text-align: center;
      padding: 8px;
      margin-top: auto;
      background-color: inherit;
      color: #333;
      border: 1px solid #d7e0f1;
      border-radius: 4px;
      text-decoration: none;
      transition: all 0.3s ease;
    }
    .logout-btn:hover {
      background-color: #dc3545;
      border-color: #dc3545;
      color: white;
    }
    .calendar {
      background: white;
      padding: 15px;
      border-radius: 12px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      margin-bottom: 20px;
    }
    .calendar table {
      width: 100%;
      text-align: center;
    }
    .calendar th {
      color: gray;
      font-weight: 500;
    }
    .calendar td {
      padding: 8px;
      cursor: pointer;
      border-radius: 50%;
    }
    .calendar td:hover {
      background-color: #e8f0fe;
    }
    .calendar .active {
      background-color: #4e73df;
      color: white;
    }
    .meeting-card {
      background: white;
      padding: 10px;
      border-radius: 12px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }
    .meeting-card img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 10px;
    }
    .meeting-info {
      font-size: 0.9rem;
    }
    .meeting-time {
      font-size: 0.8rem;
      color: gray;
    }
  </style>
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <!-- Sidebar -->
    <div class="col-md-2 sidebar d-flex flex-column">
      <h4 class="text-center mb-4">LearnServe</h4>
      <a href="#" class="active">Beranda</a>
      <a href="#">Manajemen Bootcamp</a>
      <a href="#">Manajemen User</a>
      <a href="#">Manajemen Test & Projek</a>
      <a href="#">Transaksi & Keuangan</a>
      <a href="#">Sertifikat</a>
      <a href="#">Settings</a>
      <a href="/logout" class="logout-btn mt-auto">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="col-md-7 p-4">
      <!-- Stats Cards -->
      <div class="row g-3 mb-4">
        <div class="col-md-4">
          <div class="stat-card">
            <div class="stat-value">100</div>
            <div class="stat-label">Total Member</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card">
            <div class="stat-value">5</div>
            <div class="stat-label">Total Provider</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="stat-card">
            <div class="stat-value">50</div>
            <div class="stat-label">Total Bootcamp</div>
          </div>
        </div>
      </div>

      <!-- Provider Table -->
      <div class="card">
        <div class="card-header bg-white">
          <h5 class="mb-0">Daftar Provider</h5>
        </div>
        <div class="card-body p-0">
          <table class="table table-striped mb-0">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Provider</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Kota</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>1</td>
                <td>Tech Academy</td>
                <td>info@techacademy.com</td>
                <td>08123456789</td>
                <td>Jakarta</td>
              </tr>
              <tr>
                <td>2</td>
                <td>Code Mastery</td>
                <td>contact@codemastery.id</td>
                <td>08234567890</td>
                <td>Bandung</td>
              </tr>
              <tr>
                <td>3</td>
                <td>Digital Skill</td>
                <td>support@digitalskill.co</td>
                <td>08345678901</td>
                <td>Surabaya</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Right Panel -->
    <div class="col-md-3 p-4">
      <div class="calendar">
        <h5>Agustus 2025</h5>
        <table>
          <thead>
            <tr>
              <th>Su</th><th>Mo</th><th>Tu</th><th>We</th><th>Th</th><th>Fr</th><th>Sa</th>
            </tr>
          </thead>
          <tbody>
            <tr><td></td><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td></tr>
            <tr><td>7</td><td>8</td><td>9</td><td>10</td><td>11</td><td>12</td><td>13</td></tr>
            <tr><td>14</td><td>15</td><td>16</td><td>17</td><td class="active">18</td><td>19</td><td>20</td></tr>
            <tr><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td><td>26</td><td>27</td></tr>
            <tr><td>28</td><td>29</td><td>30</td><td></td><td></td><td></td><td></td></tr>
          </tbody>
        </table>
      </div>

      <h6>Bootcamp yang Dimulai</h6>
      <div class="meeting-card">
        <img src="" alt="avatar">
        <div>
          <div class="meeting-info">Bootcamp UI/UX Design</div>
          <div class="meeting-time">2 - 3 Agustus 2025</div>
        </div>
      </div>
      <div class="meeting-card">
        <img src="" alt="avatar">
        <div>
          <div class="meeting-info">Bootcamp Laravel Framework</div>
          <div class="meeting-time">10 Agustus 2025</div>
        </div>
      </div>
      <div class="meeting-card">
        <img src="" alt="avatar">
        <div>
          <div class="meeting-info">Bootcamp Data Science</div>
          <div class="meeting-time">18 - 20 Agustus 2025</div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
