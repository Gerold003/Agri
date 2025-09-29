<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Agrivet Supply System</a>
        
        @auth
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.sales-report') }}">Sales Report</a>
                    </li>
                @elseif(auth()->user()->isInventory())
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('inventory/dashboard') ? 'active' : '' }}" href="{{ route('inventory.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('inventory/products') ? 'active' : '' }}" href="{{ route('inventory.products') }}">
                            <i class="bi bi-box-seam"></i> All Products
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#stockInModal">
                            <i class="bi bi-arrow-down-circle"></i> Stock In
                        </a>
                    </li>
                @elseif(auth()->user()->isCashier())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cashier.dashboard') }}">Cashier Dashboard</a>
                    </li>
                @elseif(auth()->user()->isHelper())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('helper.dashboard') }}">Helper Dashboard</a>
                    </li>
                @endif
            </ul>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        @endauth
    </div>
</nav>