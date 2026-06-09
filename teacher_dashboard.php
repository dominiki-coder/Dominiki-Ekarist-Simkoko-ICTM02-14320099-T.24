<?php
require_once __DIR__ . '/common.php';
requireLogin('teacher');
$recordsPath = __DIR__ . '/data/records.json';
$records = [];
if (file_exists($recordsPath)) {
    $json = file_get_contents($recordsPath);
    $records = json_decode($json, true);
    if (!is_array($records)) {
        $records = [];
    }
}
$accounts = loadAccounts();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Teacher Dashboard - Student Grade Calculation System</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <h1>Teacher Dashboard</h1>
    <p>Welcome, <?php echo escape($_SESSION['user']['name']); ?>. Manage student grades and view academic records below.</p>
    
    <section class="card teacher-panel">
      <div class="panel-heading">
        <div>
          <h2>Calculate & Manage Student Grades</h2>
          <p>Enter or update a student's academic information and calculate their grade.</p>
        </div>
        <div class="panel-summary">
          <div class="summary-card">
            <div>
              <h3><?php echo count($accounts['student']); ?></h3>
              <p>Total students</p>
            </div>
          </div>
          <div class="summary-card">
            <div>
              <h3><?php echo count($records); ?></h3>
              <p>Grade records</p>
            </div>
          </div>
        </div>
      </div>
      <div class="panel-grid">
        <div class="grade-form-section">
          <h3>Enter Student Grade</h3>
          <form id="gradeForm">
            <label for="student_name">Student Name</label>
            <input type="text" id="student_name" placeholder="e.g., John Doe" required>
            
            <label for="subject">Subject</label>
            <input type="text" id="subject" placeholder="e.g., Mathematics" required>
            
            <label for="marks_obtained">Marks Obtained</label>
            <input type="number" id="marks_obtained" min="0" max="100" placeholder="e.g., 85" required>
            
            <label for="total_marks">Total Marks</label>
            <input type="number" id="total_marks" min="1" value="100" required>
            
            <button type="button" onclick="calculateGrade()">Calculate Grade</button>
          </form>
          
          <div id="result" style="display:none;margin-top:20px;padding:16px;border-radius:10px;border:1px solid #cbd5e1;background:#eff6ff;">
            <p><strong>Calculated Grade:</strong> <span id="calculated_grade"></span></p>
            <p><strong>Percentage:</strong> <span id="calculated_percentage"></span>%</p>
            <button type="button" onclick="saveGrade()" style="margin-top:12px;background:#16a34a;width:100%;">Save Grade Record</button>
          </div>
        </div>
        
        <div class="records-section">
          <h3>Student Grade Records</h3>
          <?php if (count($records) > 0): ?>
            <div id="records" style="max-height:400px;overflow-y:auto;">
              <table class="record-list">
                <thead>
                  <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Grade</th>
                    <th>Percentage</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($records as $record): ?>
                    <tr>
                      <td><?php echo escape($record['student_name'] ?? ''); ?></td>
                      <td><?php echo escape($record['subject'] ?? ''); ?></td>
                      <td><?php echo escape($record['grade'] ?? ''); ?></td>
                      <td><?php echo escape($record['percentage'] ?? '0'); ?>%</td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php else: ?>
            <div class="empty-state" style="text-align:center;padding:40px;">
              <p>No grade records yet. Calculate and save grades using the form on the left.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>
    
    <section class="card">
      <h2>Assigned Students</h2>
      <p>View all students in the system:</p>
      <ul>
        <?php foreach ($accounts['student'] as $student): ?>
          <li><?php echo escape($student['name'] . ' (' . $student['username'] . ')'); ?></li>
        <?php endforeach; ?>
      </ul>
    </section>
    
    <section class="card">
      <p><a href="logout.php?role=teacher">Logout</a></p>
      <p>Quick links:</p>
      <ul>
        <li><a href="admin_login.php">Admin login</a></li>
        <li><a href="student_login.php">Student login</a></li>
      </ul>
    </section>
  </main>

  <script>
    let gradeData = {};
    
    function calculateGrade() {
      const marksObtained = parseFloat(document.getElementById('marks_obtained').value);
      const totalMarks = parseFloat(document.getElementById('total_marks').value);
      
      if (isNaN(marksObtained) || isNaN(totalMarks) || totalMarks <= 0) {
        alert('Please enter valid marks.');
        return;
      }
      
      const percentage = (marksObtained / totalMarks * 100).toFixed(2);
      let grade = '';
      
      if (percentage >= 90) grade = 'A';
      else if (percentage >= 80) grade = 'B';
      else if (percentage >= 70) grade = 'C';
      else if (percentage >= 60) grade = 'D';
      else grade = 'F';
      
      gradeData = {
        student_name: document.getElementById('student_name').value,
        subject: document.getElementById('subject').value,
        marks_obtained: marksObtained,
        total_marks: totalMarks,
        percentage: percentage,
        grade: grade
      };
      
      document.getElementById('calculated_grade').textContent = grade;
      document.getElementById('calculated_percentage').textContent = percentage;
      document.getElementById('result').style.display = 'block';
    }
    
    function saveGrade() {
      if (!gradeData.student_name) {
        alert('Please calculate a grade first.');
        return;
      }
      
      fetch('api/calculate.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(gradeData),
        credentials: 'same-origin'
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Grade saved successfully!');
          location.reload();
        } else {
          alert('Error saving grade: ' + (data.error || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error('Save error:', err);
        alert('Failed to save grade: ' + err.message);
      });
    }
  </script>
</body>
</html>
