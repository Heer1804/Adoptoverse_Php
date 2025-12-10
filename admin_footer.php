      </main>

      <!-- Footer -->
      <footer class="footer d-flex flex-column flex-md-row justify-content-between align-items-center px-4 py-3 mt-auto"
              style="background:#1a4504; color:#F2F0E6; font-size:14px; border-top:3px solid #448202ff;">
        <!-- Left -->
        <div>
          © <strong>Adoptoverse</strong> | Admin Panel
        </div>

        <!-- Center -->
        <div class="text-center my-2 my-md-0">
          <strong class="text-secondary">Project Members:</strong>
          Heer Parikh, Nishtha Patel, Prachi
        </div>

        <!-- Right -->
        <div>
          <a href="#" class="text-light text-decoration-none me-3">Privacy Policy</a>
          <a href="#" class="text-light text-decoration-none">Terms</a>
        </div>
      </footer>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/main.js"></script>
<script src="assets/js/fullscreen.js"></script>
<script src="assets/js/chart.js"></script>
<script src="assets/js/counter.js"></script>
<script src="assets/js/progress.js"></script>

<!-- Fullscreen Toggle -->
<script>
  function toggleFullScreen() {
    if (!document.fullscreenElement) {
      document.documentElement.requestFullscreen();
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
      }
    }
  }
</script>

<!-- Example Dropdown Handler -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const socialBtn = document.getElementById("socialBtn");
    const dropdown = document.querySelector(".dropdown-social");

    if (socialBtn && dropdown) {
      socialBtn.addEventListener("click", function (e) {
        e.preventDefault();
        dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
      });

      document.addEventListener("click", function (e) {
        if (!socialBtn.contains(e.target) && !dropdown.contains(e.target)) {
          dropdown.style.display = "none";
        }
      });
    }
  });
</script>

</body>
</html>
