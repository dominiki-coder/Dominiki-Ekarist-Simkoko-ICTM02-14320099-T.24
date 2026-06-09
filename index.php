<?php
$recordsPath = __DIR__ . '/data/records.json';
$records = [];
if (file_exists($recordsPath)) {
    $json = file_get_contents($recordsPath);
    $records = json_decode($json, true);
    if (!is_array($records)) {
        $records = [];
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <section class="hero-card">
      <h1>Select Means Of Login</h1>
      <p class="lead">Choose your account type below and sign in to continue into the Student Grade Calculation System.</p>
    </section>

    <section class="card login-card">
      <form id="loginForm" method="post" action="auth.php">
        <div class="form-group role-group">
          <label class="role-label"><input type="radio" name="role" value="admin"> Admin</label>
          <label class="role-label"><input type="radio" name="role" value="teacher"> Teacher</label>
          <label class="role-label"><input type="radio" name="role" value="student"> Student</label>
        </div>

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required placeholder="Enter your username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required placeholder="Enter your password">

        <button type="submit">Log In</button>

        <div class="account-prompt">
          <p>Do you have an account?</p>
          <div class="create-account-area">
            <span>Click the button below to create account             </span>
            <a class="create-account-link" href="register.php">Create Account</a>
          </div>
        </div>
      </form>
    </section>
  </main>

  <script>
    // Preselect role from URL parameter (e.g., ?role=admin)
    (function(){
      const params = new URLSearchParams(window.location.search);
      const roleParam = params.get('role');
      if (roleParam) {
        const radio = document.querySelector('input[name="role"][value="' + roleParam + '"]');
        if (radio) radio.checked = true;
      }
    })();

    document.getElementById('loginForm').addEventListener('submit', function(e) {
      const selectedRole = document.querySelector('input[name="role"]:checked');
      if (!selectedRole) {
        e.preventDefault();
        alert('Please select Admin, Teacher, or Student before logging in.');
        return;
      }
      this.action = 'auth.php?role=' + encodeURIComponent(selectedRole.value);
    });
  </script>
</body>
</html>
