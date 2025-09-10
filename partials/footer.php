</div> <!-- container -->

<footer class="bg-dark text-white mt-5 py-4">
  <div class="container text-center">

    <p class="mb-2">&copy; <?= date("Y") ?> 📝 Mini Blog. All rights reserved.</p>

    <!-- Navigation Links -->
    <div class="mb-3">
      <a href="index.php" class="text-white text-decoration-none me-3 footer-link">Home</a>
      <a href="about.php" class="text-white text-decoration-none me-3 footer-link">About</a>
      <a href="contact.php" class="text-white text-decoration-none footer-link">Contact</a>
    </div>

    <!-- Social Media -->
    <div class="mb-3">
      <a href="https://twitter.com" target="_blank" class="text-white me-3 footer-icon"><i class="fab fa-twitter"></i></a>
      <a href="https://github.com" target="_blank" class="text-white me-3 footer-icon"><i class="fab fa-github"></i></a>
      <a href="https://linkedin.com" target="_blank" class="text-white footer-icon"><i class="fab fa-linkedin"></i></a>
    </div>

   
  </div>
</footer>

<!-- Back to Top Button -->
<button onclick="window.scrollTo({top:0, behavior:'smooth'});" 
        class="btn btn-primary rounded-circle shadow back-to-top">
  ↑
</button>

<!-- Font Awesome for Icons -->
<script src="https://kit.fontawesome.com/your-kit-id.js" crossorigin="anonymous"></script>

<style>
  .footer-link:hover {
    color: #0d6efd;
    text-decoration: underline;
  }
  .footer-icon {
    font-size: 1.2rem;
    transition: color 0.3s;
  }
  .footer-icon:hover {
    color: #0d6efd;
  }
  .back-to-top {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: none;
    width: 45px;
    height: 45px;
    font-size: 18px;
    padding: 0;
  }
</style>

<script>
  // Show back-to-top button on scroll
  window.addEventListener("scroll", function() {
    const btn = document.querySelector(".back-to-top");
    if (window.scrollY > 200) {
      btn.style.display = "block";
    } else {
      btn.style.display = "none";
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
