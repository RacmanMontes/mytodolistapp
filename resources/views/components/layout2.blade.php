<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>hello world</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/layout.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/todolist.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/create.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/particles.css') }}" />
 
  
</head>
<body>
<nav class="navbar" id="navbar">
  <div class="nav-left">
    
    <a href="#" class="logo">
      <img src="{{ asset('images/logo.png') }}" height="80" alt="Logo" />
    </a>
  </div>

  
  <div class="nav-actions">
    @auth
     <span class="nav-link text-white">Hi there, {{ Auth::user()->name }}</span>
      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" id="logout" onclick="return confirmLogout()">Logout</button>
      </form>
    @endauth

    @guest
      <button class="btn" onclick="window.location.href='{{ route('show.login') }}'">Login</button>
      <button class="btn" onclick="window.location.href='{{ route('show.register') }}'">Sign Up</button>
    @endguest
  </div>
</nav>

  <main>
    {{ $slot }}
  </main>

  <script>
    function confirmLogout() {
        return confirm('Are you sure you want to logout?');
    }
  </script>
   <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
  <script src="{{asset('js/particles.js')}}"></script>
</body>
</html>