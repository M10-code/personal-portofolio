@php
  
  $myprofile = App\Models\Company::first();
@endphp

<!-- Footer Section -->
<footer class="footer-section bg-dark text-white pt-5 pb-4">
  <div class="container">
    <div class="row mb-5">

      <!-- About Widget -->
      <div class="col-md-3 col-sm-6">
        <h5 class="footer-heading mb-3">About</h5>
        <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia, there live the blind texts.</p>
        <div class="footer-social mt-3">
          <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-youtube"></i></a>
          <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

      <!-- Links Widget -->
      <div class="col-md-3 col-sm-6">
        <h5 class="footer-heading mb-3">Links</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Home</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>About</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Skill</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Services</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Projects</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Contact</a></li>
        </ul>
      </div>

      <!-- Services Widget -->
      <div class="col-md-3 col-sm-6">
        <h5 class="footer-heading mb-3">Services</h5>
        <ul class="list-unstyled">
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Web Design</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Web Development</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Business Strategy</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Data Analysis</a></li>
          <li><a href="#" class="text-white text-decoration-none"><i class="fas fa-angle-right me-2"></i>Graphic Design</a></li>
        </ul>
      </div>

      <!-- Contact Widget -->
      <div class="col-md-3 col-sm-6">
        <h5 class="footer-heading mb-3">Have a Questions?</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>{{$myprofile['address']}}</li>
          <li class="mb-2"><i class="fas fa-phone-alt me-2"></i>{{$myprofile['phone']}}</li>
          <li class="mb-2"><i class="fas fa-envelope me-2"></i>{{$myprofile['email']}}</li>
        </ul>
      </div>

    </div>

    <!-- Footer Bottom -->
    <div class="row">
      <div class="col-12 text-center mt-3">
        <p class="mb-0">&copy; 2025 by <i class="fas fa-heart text-danger"></i> Bikash Khati</p>
      </div>
    </div>
  </div>
</footer>



  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

  <!-- Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

  <!-- Bootstrap JS -->
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <script src="{{asset('frontend/js/jquery.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery-migrate-3.0.1.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.waypoints.min.js')}}"></script>
  <script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.stellar.min.js')}}"></script>
  <script src="{{asset('frontend/js/scrollax.min.js')}}"></script>
  <script src="{{asset('frontend/js/main.js')}}"></script>
  

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
  AOS.init({
    duration: 1200, 
    once: true,     
    offset: 100     
  });
</script>



</body>

</html>