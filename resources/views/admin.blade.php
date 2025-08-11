<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e8f0fe;
    }

    .sidebar {
      height: 100vh;
      background-color: #5a4fcf;
      color: white;
      padding-top: 20px;
    }

    .sidebar a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px 15px;
      border-radius: 8px;
      margin-bottom: 5px;
    }

    .sidebar a.active,
    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .card-header {
      background-color: white !important;
    }

    .status-badge {
      padding: 3px 8px;
      border-radius: 10px;
      font-size: 0.8rem;
      color: white;
    }

    .bg-purple {
      background-color: #6c63ff;
    }
  </style>
</head>

<body>
  <div class="container-fluid">
    <div class="row">
      <!-- Sidebar -->
      <div class="col-md-2 sidebar">
        <h4 class="text-center mb-4">TwitHR</h4>
        <a href="#" class="active">Dashboard</a>
        <a href="#">Recruitment</a>
        <a href="#">Onboarding</a>
        <a href="#">Reports</a>
        <a href="#">Calendar</a>
        <a href="#">Settings</a>
      </div>

      <!-- Main Content -->
      <div class="col-md-10 p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h3>Halo, {{ Auth::user()->name }}!</h3>
          <a href="/logout" class="btn btn-danger btn-sm">Logout</a>
        </div>

        <!-- Welcome Card -->
        <div class="card mb-4">
          <div class="card-body bg-purple text-white rounded">
            <h5>Hello Mr Smith!</h5>
            <p>Today you have 9 new applications. Also you need to hire ROR Developer, React JS Developer.</p>
            <a href="#" class="btn btn-warning btn-sm">Read More</a>
          </div>
        </div>

        <div class="row">
          <!-- Recruitment Progress -->
          <div class="col-md-8">
            <div class="card">
              <div class="card-header">Recruitment Progress</div>
              <table class="table mb-0">
                <thead>
                  <tr>
                    <th>Full Name</th>
                    <th>u</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>Mary G. Schueike</td>
                    <td><span class="status-badge bg-danger">Project Manager</span></td>
                    <td>Tech Interview</td>
                  </tr>
                  
                </tbody>
              </table>
            </div>
          </div>

          <!-- Calendar & Profile -->
          <div class="col-md-4">
            <div class="card mb-3">
              <div class="card-header">October 2020</div>
              <div class="card-body">
                <input type="date" class="form-control">
              </div>
            </div>

            <div class="card">
              <div class="card-body text-center">
                <img src="https://via.placeholder.com/80" class="rounded-circle mb-2" alt="Profile">
                <h5>Mr Smith</h5>
                <p class="text-muted">Sr. HR Manager</p>
                <p>Company: Foxlit Pvt. Ltd.<br>Joined: 01/08/2019<br>Projects: 34 Active</p>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>

</html>
