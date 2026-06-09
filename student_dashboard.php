<?php
require_once __DIR__ . '/common.php';
requireLogin('student');

$studentName = $_SESSION['user']['name'];
$recordsPath = __DIR__ . '/data/records.json';
$records = [];
$studentGrades = [];

if (file_exists($recordsPath)) {
    $json = file_get_contents($recordsPath);
    $records = json_decode($json, true);
    if (!is_array($records)) {
        $records = [];
    }
}

// Filter records for this student
foreach ($records as $record) {
    if ($record['student_name'] === $studentName) {
        $studentGrades[] = $record;
    }
}

// Calculate statistics
$totalGrades = count($studentGrades);
$gradePoints = ['A' => 4.0, 'B' => 3.0, 'C' => 2.0, 'D' => 1.0, 'F' => 0.0];
$gpa = 0;
if ($totalGrades > 0) {
    $totalPoints = 0;
    foreach ($studentGrades as $grade) {
        $totalPoints += $gradePoints[$grade['grade']] ?? 0;
    }
    $gpa = round($totalPoints / $totalGrades, 2);
}

$avgPercentage = 0;
if ($totalGrades > 0) {
    $totalPercentage = 0;
    foreach ($studentGrades as $grade) {
        $totalPercentage += $grade['percentage'];
    }
    $avgPercentage = round($totalPercentage / $totalGrades, 2);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Dashboard - Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>Student Dashboard</h1>
    <p>Welcome, <?php echo escape($studentName); ?>. Below is your academic progress and grade records.</p>
    
    <section class="card student-panel">
      <div class="panel-heading">
        <div>
          <h2>Your Academic Progress</h2>
          <p>View your grades, performance metrics, and subject-wise records.</p>
        </div>
        <div class="panel-summary">
          <div class="summary-card">
            <div>
              <h3><?php echo $totalGrades; ?></h3>
              <p>Total grades</p>
            </div>
          </div>
          <div class="summary-card">
            <div>
              <h3><?php echo $avgPercentage; ?>%</h3>
              <p>Average</p>
            </div>
          </div>
          <div class="summary-card">
            <div>
              <h3><?php echo $gpa; ?></h3>
              <p>GPA</p>
            </div>
          </div>
        </div>
      </div>
      
      <div class="panel-grid-student">
        <div class="student-grades-section">
          <h3>Your Grade Records</h3>
          <?php if ($totalGrades > 0): ?>
            <div class="grades-table-wrapper">
              <table class="record-list">
                <thead>
                  <tr>
                    <th>Subject</th>
                    <th>Grade</th>
                    <th>Percentage</th>
                    <th>Marks</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($studentGrades as $grade): ?>
                    <tr>
                      <td><?php echo escape($grade['subject']); ?></td>
                      <td><strong><?php echo escape($grade['grade']); ?></strong></td>
                      <td><?php echo escape($grade['percentage']); ?>%</td>
                      <td><?php echo escape($grade['marks_obtained'] . '/' . $grade['total_marks']); ?></td>
                      <td><?php echo escape(substr($grade['created_at'], 0, 10)); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="empty-state" style="text-align:center;padding:40px;">
              <p>No grades recorded yet. Your teacher will add your grades once they are calculated.</p>
            </div>
          <?php endif; ?>
        </div>
        
        <div class="student-stats-section">
          <h3>Performance Overview</h3>
          <div class="stats-card">
            <p class="stat-label">Overall GPA</p>
            <p class="stat-value"><?php echo $gpa; ?></p>
          </div>
          <div class="stats-card">
            <p class="stat-label">Average Percentage</p>
            <p class="stat-value"><?php echo $avgPercentage; ?>%</p>
          </div>
          
          <?php if ($totalGrades > 0): ?>
            <div class="grade-breakdown">
              <h4>Grade Distribution</h4>
              <?php
                $gradeCount = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'F' => 0];
                foreach ($studentGrades as $grade) {
                    $gradeCount[$grade['grade']]++;
                }
              ?>
              <?php foreach (['A', 'B', 'C', 'D', 'F'] as $g): ?>
                <div class="grade-bar">
                  <span class="grade-letter"><?php echo $g; ?></span>
                  <div class="grade-progress">
                    <div class="grade-fill" style="width: <?php echo ($gradeCount[$g] / $totalGrades * 100); ?>%"></div>
                  </div>
                  <span class="grade-count"><?php echo $gradeCount[$g]; ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          
          <p style="margin-top:20px;font-size:0.9rem;color:#475569;">
            <strong>Note:</strong> Grades are calculated by your instructors and displayed here. Contact your teacher for grade inquiries.
          </p>
        </div>
      </div>
    </section>
    
    <section class="card">
      <p><a href="logout.php?role=student">Logout</a></p>
      <p>Quick links:</p>
      <ul>
        <li><a href="admin_login.php">Admin login</a></li>
        <li><a href="teacher_login.php">Teacher login</a></li>
      </ul>
    </section>
  </main>
</body>
</html>
