<?php
    require 'php/dbFiles/database_connection.php';
?>
<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRAMS | Home</title>

  <!-- Tailwind & DaisyUI -->
  <link href="https://cdn.jsdelivr.net/npm/daisyui@4.12.23/dist/full.min.css" rel="stylesheet" type="text/css" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex flex-col">

  <!--  Navbar -->
  <nav class="bg-blue-600 text-white p-4 flex justify-between items-center shadow-md">
    <div class="font-bold text-2xl tracking-wide">CRAMS</div>

    <div class="hidden md:flex space-x-6 text-sm md:text-base">
      <!-- <a href="index.php" class="hover:text-gray-300">Home</a> -->
      <!-- <a href="student.php" class="hover:text-gray-300">Student</a>
      <a href="advisor.php" class="hover:text-gray-300">Advisor</a>
      <a href="courses.php" class="hover:text-gray-300">Courses</a> -->
    </div>

    <div class="flex space-x-4 text-sm md:text-base">
      <a href="login.php" class="hover:text-gray-300 font-semibold">Login</a>
      <a href="register.php" class="hover:text-gray-300">Register</a>
    </div>
  </nav>

  <!--  Hero Section -->
  <main class="flex flex-1 flex-col items-center justify-center text-center px-6">
    <h1 class="text-4xl md:text-5xl font-bold text-blue-700 mb-4">Welcome to CRAMS</h1>
    <p class="text-lg text-gray-600 max-w-2xl mb-8 leading-relaxed">
      Course Registration and Advising Management System — simplifying student, advisor, and course coordination for a smooth academic experience.
    </p>
    <!-- Button now opens Register page -->
    <a href="register.php" class="btn btn-primary text-lg px-10">Get Started</a>
  </main>

  <!--  Footer -->
  <footer class="bg-blue-700 text-white mt-auto">
    <div class="max-w-7xl mx-auto px-6 py-8 grid md:grid-cols-3 gap-8 text-center md:text-left">

      <!-- CRAMS Info -->
      <div>
        <h3 class="text-xl font-bold mb-3">CRAMS</h3>
        <p class="text-sm text-blue-100">
          Course Registration and Advising Management System — designed to simplify academic planning and communication between students and advisors.
        </p>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-lg font-semibold mb-3">Quick Links</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="student.php" class="hover:underline hover:text-gray-200">Student Dashboard</a></li>
          <li><a href="advisor.php" class="hover:underline hover:text-gray-200">Advisor Panel</a></li>
          <li><a href="courses.php" class="hover:underline hover:text-gray-200">Available Courses</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="text-lg font-semibold mb-3">Contact Us</h4>
        <p class="text-sm text-blue-100">Email: support@crams.edu</p>
        <p class="text-sm text-blue-100">Phone: +880 1234 567890</p>
        <p class="text-sm text-blue-100">Dhaka, Bangladesh</p>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="bg-blue-800 py-3 text-center text-sm text-blue-200">
      © 2025 CRAMS — All Rights Reserved
    </div>
  </footer>

</body>
</php>
