<?php
require "config.php";
include "partials/header.php";
?>

<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h2 class="mb-3 text-center">About Mini Blog ✨</h2>
        <p class="lead">
          Welcome to <strong>Mini Blog</strong> – a simple CRUD-based blogging platform built with <b>PHP & MySQL</b>.  
        </p>
        <p>
          Features include:
        </p>
        <ul>
          <li>✍️ Create, Edit, Delete blog posts</li>
          <li>🔍 Search and Pagination</li>
          <li>👤 User Authentication (Signup/Login)</li>
          <li>🔒 Role-based Access (Admin & User)</li>
        </ul>
        <p>
          This project is designed for learning full-stack development concepts and practicing secure coding.
        </p>
      </div>
    </div>
  </div>
</div>

<?php include "partials/footer.php"; ?>
