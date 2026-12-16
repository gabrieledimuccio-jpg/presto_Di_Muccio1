<footer class="footer-custom text-white pt-5 pb-2 mt-auto">
    <div class="container text-center text-md-start">
        <div class="row g-4 justify-content-between align-items-center">
            <div class="col-12 col-md-5">
                <h4 class="font-family fw-bold mb-2">
                    <span class="text-info">P</span>RESTO
                </h4>
                <p class="text-white-50 mb-0">
                    {{ __('ui.footer text') }}
                </p>
            </div>
            <div class="col-12 col-md-4 text-center">
                <h6 class="text-uppercase fw-bold mb-2">{{ __('ui.work with us') }}</h6>
                <a href="{{ route('become.revisor') }}" class="btn btn-outline-light btn-sm px-4 py-2 rounded-pill">
                    {{ __('ui.become revisor') }}
                </a>
            </div>
            <div class="col-12 col-md-3 text-center text-md-end">
                <h6 class="text-uppercase fw-bold mb-2">{{ __('ui.contact') }}</h6>
                <p class="text-white-50 small mb-0">info@presto-ecommerce.it</p>
            </div>
        </div>
        <hr class="my-2 border-secondary">
        <div class="text-center text-white-50 small">
            © 2026 PRESTO
        </div>
    </div>
</footer>
