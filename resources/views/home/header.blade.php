    <!-- Navbar -->
    <nav class="custom-navbar navbar navbar-expand-lg navbar-dark fixed-top" data-spy="affix" data-offset-top="10">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#homepage">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#aboutus">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#menu">Gallery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#book-table">Booking</a>
                </li>
            </ul>
            <a class="navbar-brand m-auto" href="#">
                <img src="assets/imgs/logo.svg" class="brand-img" alt="">
                <span class="brand-txt">Food Hut</span>
            </a>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="#blog">Blog<span class="sr-only">(current)</span></a>
                </li>

                @if (Route::has('login'))

                    @auth
            <form action="{{ route('logout') }}" method="POST">
                    @csrf 
                <input class = "btn btn-primary ml-xl-4" 
                type="Submit" value= "Logout">

            </form>

                @else 

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">Register</a>
                </li>
                    @endauth 
                @endif 

            </ul>
        </div>
    </nav>
    <!-- header -->
    <header id="home" class="header">
        <div class="overlay text-white text-center">
            <h1 class="display-2 font-weight-bold my-3">CaloyCioso</h1>
            <h2 class="display-4 mb-5">The Best In Capiz</h2>
            <a class="btn btn-lg btn-primary" href="#gallary">Mga Putahe</a>
        </div>
    </header>