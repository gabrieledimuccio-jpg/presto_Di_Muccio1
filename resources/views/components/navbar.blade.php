<!-- Navbar -->
<nav class="navbar navbar-expand-lg presto-navbar">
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
        <ul class="dropdown-menu presto-dropdown">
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
    </div>
    
    
    <a href="{{ route('homepage') }}" class="brand-title font-family">
      <span class="letter-p">P</span>RESTO
    </a>
    
    
    @auth
    <div class="dropdown">
      <a class="nav-link dropdown-toggle presto-user-link font-family fs-5" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        Ciao, {{ Auth::user()->name }}
      </a>
      <ul class="dropdown-menu dropdown-menu-end presto-dropdown">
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
    @else
    <div class="d-flex align-items-center gap-2">
      <a href="{{ route('login') }}" class="btn-nav-login">Login</a> 
      <a href="{{ route('register') }}" class="btn-nav-register">Registrati</a> 
    </div>
    @endauth
    
  </div>
</nav>
