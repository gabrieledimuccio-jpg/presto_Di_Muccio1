<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container-fluid">
    
    <div class="d-flex align-items-center gap-3">
      <a href="{{ route('homepage') }}" class="nav-link p-0">
        <img src="/media/presto-icon-128x128.png" alt="logo" class="logo-custom">
      </a>
      
      <a href="{{ route('article.index') }}" class="btn-nav-login">Annunci</a>
      
      <div class="dropdown">
        
        <a href="#" class="btn-nav-login dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Categorie
        </a>
        
        
        <ul class="dropdown-menu dropdown-c">
          @foreach ($categories as $category)
          <li>
            <a class="dropdown-item" href="{{ route('byCategory', ['category' => $category]) }}">
              {{ $category->name }}
            </a>
          </li>
          @if (!$loop->last)
          <li><hr class="dropdown-divider"></li>
          @endif
          @endforeach
        </ul>
      </div>
      

      <div class="dropdown">
        <button class="btn-nav-login d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="search">
          <i class="fa-brands fa-sistrix"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end dropdown-c search-dropdown-custom p-2">
          <form action="{{ route('article.search') }}" method="GET" role="search" class="d-flex w-100 ms-auto">
            <div class="input-group">
              <input type="search" name="query" class="form-control" placeholder="Search" aria-label="search">
              <button type="submit" class="btn-search-custom" id="basic-addon2">
                Search
              </button>
            </div>
          </form>
        </div>
      </div>
      
    </div>
    
    
    <a href="{{ route('homepage') }}" class="brand-title font-family">
      <span class="letter-p">P</span>RESTO
    </a>
    
    
    @auth
    <div class="d-flex align-items-center gap-3">
      
      @if (Auth::user()->is_revisor)
      <a href="{{ route('revisor.index') }}" class="btn-nav-login position-relative">
        Area revisore
        @if(\App\Models\Article::toBeRevisedCount() > 0)
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          {{ \App\Models\Article::toBeRevisedCount() }}
        </span>
        @endif
        
      </a>
      @endif
      
      <div class="dropdown">
        <a class="nav-link dropdown-toggle user-link-custom font-family fs-5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          Ciao, {{ Auth::user()->name }}
        </a>
        <ul class="dropdown-menu dropdown-menu-end dropdown-c">
          <li>
            <a href="{{ route('article.create') }}" class="dropdown-item">Crea articolo</a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a href="#" class="dropdown-item text-danger"
            onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">Logout</a>
          </li>
        </ul>
        <form action="{{ route('logout') }}" method="POST" id="form-logout" class="d-none">@csrf</form>
      </div>
      
    </div>
    @else
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('login') }}" class="btn-nav-login ms-2">Login</a> 
      <a href="{{ route('register') }}" class="btn-nav-register">Registrati</a> 
    </div>
    @endauth
  </div>
</nav>
