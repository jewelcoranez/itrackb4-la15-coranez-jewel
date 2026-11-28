
<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">

        {{-- Application Brand --}}
        <a class="navbar-brand" href="{{ route('home') }}">
            ReadScape
        </a>

        {{-- Mobile Toggle Button --}}
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNav"
                aria-controls="mainNav"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Navigation Links --}}
        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav">

                {{-- Home Link --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                {{-- Books Link --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                       href="{{ route('books.index') }}">
                        Books
                    </a>
                </li>

            </ul>

            {{-- Guest Navigation --}}
            @guest
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            Log in
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            Register
                        </a>
                    </li>

                </ul>
            @endguest

            {{-- Authenticated User Navigation --}}
            @auth
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <span class="nav-link">
                            {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit" class="nav-link btn btn-link">
                                Log out
                            </button>
                        </form>
                    </li>

                </ul>
            @endauth

        </div>
    </div>
</nav>
