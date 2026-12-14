<footer class="bg-body-tertiary text-center text-lg-start">
  <!-- Grid container -->
  <div class="container p-2">
    <!--Grid row-->
    <div class="row">
      <!--Grid column-->
      <div class="col-lg-6 col-md-12 mb-4 mb-md-0">
        <h5 class="text-uppercase">{{ __('ui.footer text') }}</h5>
        
        <p>
          Lorem ipsum dolor sit amet consectetur, adipisicing elit. Iste atque ea quis
          molestias. Fugiat pariatur maxime quis culpa corporis vitae repudiandae aliquam
          voluptatem veniam, est atque cumque eum delectus sint!
        </p>
      </div>
      <!--Grid column-->
      
      
      <!--Grid column-->
      <div class="col-md-5 col-lg-5 col-xl-6 mx-auto mb-md-0 mb-4">
        <h6 class="text-uppercase fw-bold mb-4">{{ __('ui.contact') }}</h6>
        <!-- Links -->
        <div class="col-12 d-flex justify-content-around">
          <div class="col-5">
            <p><i class="fas fa-home me-3"></i> New York, NY 10012, US</p>
            <p>
              <i class="fas fa-envelope me-3"></i>
              info@example.com
            </p>
          </div>
          <div class="col-5">
            <p><i class="fas fa-phone me-3"></i> + 01 234 567 88</p>
            <p><i class="fas fa-print me-3"></i> + 01 234 567 89</p>
          </div>
        </div>
      </div>
      
      <hr class="w-75 mx-auto">

      <div class="col-md-5 offset-md-1 mb-3 mt-3 text-center mx-auto">
        <h6>{{ __('ui.work with us') }}</h6>
        <p>
          <a href="{{ route('become.revisor') }}" class="text-reset">{{ __('ui.become revisor') }}</a>
        </p>
      </div>

      <!--Grid column-->
    </div>
    <!--Grid row-->
  </div>
  <!-- Grid container -->
  
  <!-- Copyright -->
  <div class="text-center p-1" style="background-color: rgba(0, 0, 0, 0.05);">
    © 2020 Copyright:
    <a class="text-body" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
  <!-- Copyright -->
</footer>