<div class="p-3 d-flex flex-column flex-shrink-0"
    style="width: 240px; min-height: 100vh; background-color: #285B4D;">

    <h5 class="text-center mb-4 mt-2 fw-bold" style="color: #F6F3EB;">
        <i class="bi bi-book-half me-2"></i>
        Book Library
    </h5>

    <hr style="border-color: #A8C4B7;">

    <ul class="nav nav-pills flex-column gap-2">

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                style="{{ request()->routeIs('dashboard') ? 'background-color: #F6F3EB; color: #285B4D;' : 'color: #F6F3EB;' }}">
                <i class="bi bi-grid me-2"></i>
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                style="{{ request()->routeIs('categories.*') ? 'background-color: #F6F3EB; color: #285B4D;' : 'color: #F6F3EB;' }}">
                <i class="bi bi-tags me-2"></i>
                Categories
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('books.index') }}"
                class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}"
                style="{{ request()->routeIs('books.*') ? 'background-color: #F6F3EB; color: #285B4D;' : 'color: #F6F3EB;' }}">
                <i class="bi bi-book me-2"></i>
                Books
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                style="{{ request()->routeIs('orders.*') ? 'background-color: #F6F3EB; color: #285B4D;' : 'color: #F6F3EB;' }}">
                <i class="bi bi-cart3 me-2"></i>
                Orders
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('categories.index') }}"
                class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                style="{{ request()->routeIs('reports.*') ? 'background-color: #F6F3EB; color: #285B4D;' : 'color: #F6F3EB;' }}">
                <i class="bi bi-bar-chart me-2"></i>
                Reports
            </a>
        </li>

    </ul>

    <div class="mt-auto pt-4">

        <hr style="border-color: #A8C4B7;">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="btn w-100"
                style="background-color: #F6F3EB; color: #285B4D;">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </button>

        </form>

    </div>

</div>
