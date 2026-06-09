<?php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Account Creation - Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <section class="hero-card">
      <h1>Account Creation</h1>
      <p class="lead">Learn how to create an account in the Student Grade Calculation System</p>
    </section>

    <section class="card">
      <h2>System Hierarchy & Account Roles</h2>
      <div class="roles-grid">
        <div class="role-card">
          <h3>Admin</h3>
          <p>Manages and creates Teacher and Student accounts. Controls the entire system.</p>
          <ul>
            <li>Create/manage teacher accounts</li>
            <li>Create/manage student accounts</li>
            <li>Full system access</li>
          </ul>
        </div>
        <div class="role-card">
          <h3>Teacher</h3>
          <p>Manages grades and views student progress. Created by Admin.</p>
          <ul>
            <li>Calculate and manage grades</li>
            <li>View student records</li>
            <li>Limited system access</li>
          </ul>
        </div>
        <div class="role-card">
          <h3>Student</h3>
          <p>Views their own grades and academic progress. Created by Admin.</p>
          <ul>
            <li>View own grades</li>
            <li>View academic records</li>
            <li>Limited system access</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>How to Get an Account</h2>
      <div class="steps-container">
        <div class="step-item">
          <div class="step-number">1</div>
          <div class="step-content">
            <h4>Contact Your Admin</h4>
            <p>If you are a Teacher or Student, contact your system administrator to request an account.</p>
          </div>
        </div>
        <div class="step-item">
          <div class="step-number">2</div>
          <div class="step-content">
            <h4>Admin Creates Account</h4>
            <p>Your admin will log in and create your account with your username, password, and full name.</p>
          </div>
        </div>
        <div class="step-item">
          <div class="step-number">3</div>
          <div class="step-content">
            <h4>Receive Credentials</h4>
            <p>Your admin will provide you with login credentials (username and password).</p>
          </div>
        </div>
        <div class="step-item">
          <div class="step-number">4</div>
          <div class="step-content">
            <h4>Log In</h4>
            <p>Use your credentials to log in to the system from the login page.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="card">
      <h2>Are You an Admin?</h2>
      <p>If you are the system administrator and need to create accounts or access the admin panel:</p>
      <a class="btn-admin-login" href="index.php?role=admin">Proceed to Login (Admin)</a>
      <p class="small" style="margin-top:8px;color:#555;">This opens the login selection page with the Admin role chosen.</p>
    </section>

    <section class="card">
      <p style="text-align:center;margin-top:20px;">
        <a href="index.php" style="color:#2563eb;text-decoration:none;font-weight:600;">← Back to Login</a>
      </p>
    </section>
  </main>
</body>
</html>
