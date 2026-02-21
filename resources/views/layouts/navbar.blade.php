<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Smart eClinic</a>

        <div class="ms-auto text-white">
            {{ auth()->user()->name }} ({{ auth()->user()->role }})
        </div>
    </div>
</nav>
