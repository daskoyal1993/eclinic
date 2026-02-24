<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">

        <a class="navbar-brand text-white" href="/">
            Smart eClinic
        </a>

        <div class="ms-auto">

            <a href="/"
               class="btn btn-sm me-2 {{ request()->is('/') ? 'btn-light text-dark' : 'btn-outline-light' }}">
               Home
            </a>

            <a href="/login"
               class="btn btn-sm me-2 {{ request()->is('login') ? 'btn-light text-dark' : 'btn-outline-light' }}">
               Login
            </a>

            <a href="/register"
               class="btn btn-sm {{ request()->is('register') ? 'btn-light text-dark' : 'btn-outline-light' }}">
               Register
            </a>

        </div>

    </div>
</nav>