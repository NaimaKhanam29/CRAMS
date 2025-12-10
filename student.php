<?php  
    session_start();
    if(isset($_SESSION['user_type']) && $_SESSION['user_type'] != 'student'){
        header("Location: login.php");
    }
    require 'php/dbFiles/database_connection.php';
?>


<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRAMS | Student Dashboard</title>
  <style>
    .status-circle {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        display: inline-block;
        position: relative;
        cursor: pointer;
    }

    .status-circle:hover::after {
        content: attr(data-status);
        position: absolute;
        top: -28px;
        left: 50%;
        transform: translateX(-50%);
        background: #000;
        color: #fff;
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        z-index: 10;
    }
</style>
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-blue-50 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
    <div class="font-bold text-2xl tracking-wide">CRAMS</div>
    <div class="hidden md:flex space-x-6 text-sm md:text-base">
      <a href="index.php" class="hover:text-gray-200">Home</a>
      <a href="student.php" class="hover:text-gray-200 underline font-semibold">Student</a>
      <!-- <a href="advisor.php" class="hover:text-gray-200">Advisor</a>
      <a href="courses.php" class="hover:text-gray-200">Courses</a> -->
    </div>
    <div>
      <a href="php/logout.php" class="btn btn-sm bg-red-500 border-none">Logout</a>
    </div>
  </nav>

  <!-- Dashboard -->
  <main class="p-8 space-y-8 flex-1">
    <h2 class="text-2xl font-semibold text-blue-700 mb-4">Student Dashboard</h2>

    <?php if(isset($_SESSION['course_success'])): ?>
      <div id="successToast" class="toast toast-top toast-end">
        <div class="alert alert-success shadow-lg">
          <div>
            <span>✅ <?php echo $_SESSION['course_success']; ?></span>
          </div>
        </div>
      </div>
      <?php unset($_SESSION['course_success']); ?>
    <?php endif; ?>

    <?php if(isset($_SESSION['course_error'])): ?>
      <div id="errorToast" class="toast toast-top toast-end">
        <div class="alert alert-error shadow-lg">
          <div>
            <span>❌ <?php echo $_SESSION['course_error']; ?></span>
          </div>
        </div>
      </div>
      <?php unset($_SESSION['course_error']); ?>
    <?php endif; ?>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-lg font-bold mb-3 text-blue-700">Registered Courses</h3>
        <?php
          $student_id = $_SESSION['user_id'];
          $query = $conn->prepare("
              SELECT 
                  c.id,
                  c.course_name,
                  c.course_code,
                  c.course_credit,
                  c.course_year,
                  c.course_teacher_id,
                  c.course_department,
                  sc.status
              FROM student_courses_table AS sc
              INNER JOIN courses AS c
                  ON sc.course_id = c.id
              WHERE sc.student_id = ?
                AND sc.status IN (1, 2, 3)
          ");

          $query->bind_param("i", $student_id);
          $query->execute();
          $result = $query->get_result();

          if ($result->num_rows > 0) {
              echo "<table border='1' cellpadding='10' style='width:70%; margin:20px auto; text-align:center; border-collapse:collapse;'>
                      <tr>
                          <th>Course Name</th>
                          <th>Code</th>
                          <th>Credit</th>
                          <th>Year</th>
                          <th>Status</th>
                      </tr>";
              
              while ($row = $result->fetch_assoc()) {

                $status = "";
                $statusText = "";
                $statusColor = "";

                if ($row['status'] == 1) {
                    $statusText = "Waiting for Approval";
                    $statusColor = "orange";
                } elseif ($row['status'] == 2) {
                    $statusText = "Approved";
                    $statusColor = "green";
                } elseif ($row['status'] == 3) {
                    $statusText = "Rejected";
                    $statusColor = "red";
                }

                $status = "<span class='status-circle' style='background-color: $statusColor;' data-status='$statusText'></span>";

                  echo "<tr>
                          <td>{$row['course_name']}</td>
                          <td>{$row['course_code']}</td>
                          <td>{$row['course_credit']}</td>
                          <td>{$row['course_year']}</td>
                          <td>{$status}</td>
                      </tr>";
              }

              echo "</table>";
          } else {
              echo "<p>No courses registered yet!</p>";
          }
        ?>
        
        <!-- <ul id="registeredList" class="list-disc list-inside text-gray-700">
          
        </ul> -->
      </div>

      <div class="bg-white p-6 rounded-xl shadow-lg">
        <h3 class="text-lg font-bold mb-3 text-blue-700">Completed Courses</h3>
        <?php
              $student_id = $_SESSION['user_id'];

              // Fetch student courses
              $query = $conn->prepare("
                  SELECT 
                      c.id AS course_id,
                      c.course_name,
                      c.course_code,
                      c.course_credit,
                      c.course_year,
                      sc.status
                  FROM student_courses_table AS sc
                  INNER JOIN courses AS c
                      ON sc.course_id = c.id
                  WHERE sc.student_id = ?
                    AND sc.status IN (4, 5)
              ");
              $query->bind_param("i", $student_id);
              $query->execute();
              $result = $query->get_result();

              if ($result->num_rows > 0) {
                  echo "<table border='1' cellpadding='10' style='width:70%; margin:20px auto; text-align:center; border-collapse:collapse;'>
                          <thead>
                              <tr>
                                  <th>Course Name</th>
                                  <th>Code</th>
                                  <th>Credit</th>
                                  <th>Year</th>
                                  <th>Status</th>
                              </tr>
                          </thead>
                          <tbody>";

                  while ($row = $result->fetch_assoc()) {

                      // Map status 4=Passed,5=Failed
                      $statusText = ($row['status'] == 4) ? "Passed" : "Failed";
                      $statusColor = ($row['status'] == 4) ? "green" : "red";

                      // Main course row
                      echo "<tr class='course-row' data-course-id='{$row['course_id']}' style='cursor:pointer;'>
                              <td>{$row['course_name']}</td>
                              <td>{$row['course_code']}</td>
                              <td>{$row['course_credit']}</td>
                              <td>{$row['course_year']}</td>
                              <td><span style='display:inline-block;width:14px;height:14px;border-radius:50%;background-color:{$statusColor};'></span></td>
                          </tr>";

                      // Fetch feedback for this student/course
                      $feedbackQuery = $conn->prepare("
                          SELECT progress, feedback 
                          FROM feedback 
                          WHERE student_id = ? AND course_id = ?
                      ");
                      $feedbackQuery->bind_param("ii", $student_id, $row['course_id']);
                      $feedbackQuery->execute();
                      $feedbackResult = $feedbackQuery->get_result();

                      if ($feedbackResult->num_rows > 0) {
                          echo "<tr class='feedback-row' data-course-id='{$row['course_id']}' style='display:none; background-color:#f9f9f9;'>
                                  <td colspan='5'>";
                          while ($f = $feedbackResult->fetch_assoc()) {
                              echo "<strong>Progress:</strong> {$f['progress']}<br>";
                              echo "<strong>Feedback:</strong> {$f['feedback']}<hr>";
                          }
                          echo "</td></tr>";
                      }

                      $feedbackQuery->close();
                  }

                  echo "</tbody></table>";
              } else {
                  echo "<p style='text-align:center;'>No courses registered yet!</p>";
              }

              $query->close();
              ?>

      </div>
    </div>


    <?php
          $course_options = "";
          $stmt = $conn->prepare("SELECT * FROM courses WHERE course_department = ? and course_year = ?");
          $stmt->bind_param("ss", $_SESSION['user_department'], $_SESSION['year']);
          $stmt->execute();
          $result = $stmt->get_result();

          if($result->num_rows > 0){
              while($row = $result->fetch_assoc()){
                  $course_options .= "<option value='".$row['id']."' data-year='".$row['course_year']."' data-dept='".$row['course_department']."'>".$row['course_name']." (".$row['course_code'].")</option>";
              }
          } else {
              $course_options = "<option disabled selected>No courses available</option>";
          }
    ?>

    <div class="bg-white p-6 rounded-xl shadow-lg">
      <h3 class="text-lg font-bold mb-3 text-blue-700">Apply for New Course Registration</h3>
      <form method="post" action="php/register_course_by_student.php">
      <select id="courseSelect" class="select select-bordered w-full max-w-xs" name="course_id" required>
        <option value="" selected disabled>--select a course--</option>
        <?php echo $course_options; ?>
      </select>
      <button class="btn btn-primary mt-4" type="submit">Submit to Advisor</button>
      </form>
      <p id="message" class="mt-4 font-medium"></p>
    </div>


    <?php
        $student_id = $_SESSION['user_id'];

        $query = $conn->prepare("
            SELECT status 
            FROM student_courses_table
            WHERE student_id = ? AND status IN (4,5)
        ");
        $query->bind_param("i", $student_id);
        $query->execute();
        $result = $query->get_result();

        $passed = 0;
        $failed = 0;

        while ($row = $result->fetch_assoc()) {
            if ($row['status'] == 4) {
                $passed++;
            } elseif ($row['status'] == 5) {
                $failed++;
            }
        }

        $conn->close();
    ?>

    <div class="bg-white p-4 rounded-xl shadow-lg max-w-xs mx-auto">
      <h3 class="text-md font-bold mb-3 text-blue-700 text-center">Course Completion Overview</h3>
      <div class="w-40 h-40 mx-auto">
          <canvas id="courseChart"></canvas>
      </div>
  </div>
  </main>

  <!-- Footer -->
  <footer class="bg-blue-700 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-6 py-8 grid md:grid-cols-3 gap-8 text-center md:text-left">
      <div>
        <h3 class="text-xl font-bold mb-3">CRAMS</h3>
        <p class="text-sm text-blue-100">Course Registration and Advising Management System — designed to simplify academic planning and communication between students and advisors.</p>
      </div>
      <div>
        <h4 class="text-lg font-semibold mb-3">Quick Links</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="student.php" class="hover:underline hover:text-gray-200">Student Dashboard</a></li>
          <li><a href="advisor.php" class="hover:underline hover:text-gray-200">Advisor Panel</a></li>
          <li><a href="courses.php" class="hover:underline hover:text-gray-200">Available Courses</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-lg font-semibold mb-3">Contact Us</h4>
        <p class="text-sm text-blue-100">Email: support@crams.edu</p>
        <p class="text-sm text-blue-100">Phone: +880 1234 567890</p>
        <p class="text-sm text-blue-100">Dhaka, Bangladesh</p>
      </div>
    </div>
    <div class="bg-blue-800 py-3 text-center text-sm text-blue-200">
      © 2025 CRAMS — All Rights Reserved
    </div>
  </footer>

  <script>
    document.querySelectorAll('.course-row').forEach(row => {
        row.addEventListener('click', () => {
            const courseId = row.getAttribute('data-course-id');
            const feedbackRow = document.querySelector(`.feedback-row[data-course-id='${courseId}']`);
            if (feedbackRow) {
                feedbackRow.style.display = (feedbackRow.style.display === 'none') ? 'table-row' : 'none';
            }
        });
    });
</script>

<script>
const ctx = document.getElementById('courseChart').getContext('2d');

// PHP variables to JS
const passed = <?= $passed ?>;
const failed = <?= $failed ?>;
const total = passed + failed;

const courseChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Passed', 'Failed'],
        datasets: [{
            data: [passed, failed],
            backgroundColor: ['#22c55e', '#ef4444'], // green for passed, red for failed
            borderColor: ['#16a34a', '#b91c1c'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let value = context.parsed;
                        let percent = ((value / total) * 100).toFixed(1);
                        return `${context.label}: ${value} (${percent}%)`;
                    }
                }
            }
        }
    }
});
</script>

</body>
</php>
