<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'eco_bazar')</title>
    <!-- Bootstrap Link -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- FontAwesome Link -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS Link -->
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

          <header class="header-area">
        <div class="header-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="header-top-left">
                            <a href="">
                                <p class="contact-info">
                                    <i class="icon fa-solid fa-location-dot"></i>
                                    Store Location:
                                    Lincoln-344,illinois,Chicago,USA
                                </p>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="header-top-right">
                            <!-- Language Switcher -->
                            <div class="lang-switcher">
                                <button class="lang-btn">
                                <img src="{{asset('images/language/en.png')}}" alt="English">
                                <span class="lang-text">English</span>
                                <i class="fas fa-angle-down"></i>
                                </button>
                                <ul class="lang-list">
                                <li><a href="/locale/en"><span class="flag"><img src="{{asset('images/language/en.png')}}" alt="English"> <span class="lang-text">English</span></a></li>
                                <li><a href="/locale/fr"><span class="flag"><img src="{{asset('images/language/fr.png')}}" alt="Arabic"> <span class="lang-text">Arabic</span></a></li>
                                <li><a href="/locale/es"><span class="flag"><img src="{{asset('images/language/fr-1.png')}}" alt="india"> <span class="lang-text">Spanish</span></a></li>
                                </ul>
                            </div>

                            <!-- Currency Switcher -->
                            <div class="currency-switcher">
                                <button class="currency-btn">
                                <i class="fas fa-dollar-sign"></i>
                                <span class="currency-text">USD</span>
                                <i class="fas fa-angle-down"></i>
                                </button>
                                <ul class="currency-list">
                                <li><a href="#" data-currency="USD"><i class="fas fa-dollar-sign"></i> USD</a></li>
                                <li><a href="#" data-currency="EUR"><i class="fas fa-euro-sign"></i> EUR</a></li>
                                <li><a href="#" data-currency="GBP"><i class="fas fa-pound-sign"></i> GBP</a></li>
                                </ul>
                            </div>
                            <span class="divider">|</span>
                              <!-- Sign In / Sign Up Buttons -->
                            <div class="auth-buttons">
                                @auth
                                    <a href="/dashboard">{{ Auth::user()->name }}</a>
                                    <span class="divider">\</span>
                                    <form method="POST"
                                        action="{{ route('logout') }}"
                                        style="display:inline;">
                                        @csrf
                                        <button type="submit" style="color: red">
                                            Logout
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}">Login</a>
                                    <span class="divider">/</span>
                                    <a href="{{ route('register') }}">Register</a>
                                @endauth
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

    <main>
        @yield('content')
    </main>



<!-- Bootstrap Link -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


<script>
function setupDropdown(switcherClass, btnClass, listClass, textClass) {
  const switcher = document.querySelector(switcherClass);
  const btn = switcher.querySelector(btnClass);
  const list = switcher.querySelector(listClass);

  btn.addEventListener('click', e => {
    e.stopPropagation();
    list.style.display = list.style.display === 'block' ? 'none' : 'block';
    switcher.classList.toggle('active');
  });

  document.addEventListener('click', () => {
    list.style.display = 'none';
    switcher.classList.remove('active');
  });

  list.querySelectorAll('li a').forEach(link => {
    link.addEventListener('click', e => {
      e.preventDefault();
      const selectedText = link.querySelector(textClass)?.textContent || link.textContent;
      switcher.querySelector(textClass).textContent = selectedText;
      list.style.display = 'none';
      switcher.classList.remove('active');
      // Optional: trigger redirect or currency/language change
      if(link.href && link.href !== "#") window.location.href = link.href;
    });
  });
}

// Setup both language and currency dropdowns
setupDropdown('.lang-switcher', '.lang-btn', '.lang-list', '.lang-text');
setupDropdown('.currency-switcher', '.currency-btn', '.currency-list', '.currency-text');
</script>



</body>
</html>