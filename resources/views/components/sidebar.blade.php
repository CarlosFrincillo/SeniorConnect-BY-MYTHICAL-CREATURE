<div class="sc-sidebar d-flex flex-column justify-content-between p-4 shadow-sm">
    <div>
        <div class="text-center mb-4 pb-3 border-bottom border-white border-opacity-10">
            <div class="rounded-circle bg-primary bg-opacity-50 border border-2 border-white d-inline-flex align-items-center justify-content-center mb-2" style="width:58px;height:58px;">
                <i class="fa-solid {{ session('logged_user.role') === 'admin' ? 'fa-user-shield' : 'fa-user' }} fs-4"></i>
            </div>
            <div class="fw-bold">{{ session('logged_user.name') }}</div>
            <small class="text-white-50">{{ session('logged_user.role') === 'admin' ? 'Administrator' : 'Senior Citizen' }}</small>
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>

            @if(session('logged_user.role') === 'admin')
            <a href="{{ route('admin.requests.index') }}" class="nav-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                <i class="fa-solid fa-inbox"></i> Manage Requests
            </a>
            <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i> Announcements
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Registered Users
            </a>
            @else
            <a href="{{ route('requests.index') }}" class="nav-link {{ request()->routeIs('requests.index') ? 'active' : '' }}">
                <i class="fa-solid fa-file-lines"></i> My Requests
            </a>
            <a href="{{ route('requests.create') }}" class="nav-link {{ request()->routeIs('requests.create') ? 'active' : '' }}">
                <i class="fa-solid fa-circle-plus"></i> New Request
            </a>
            <a href="{{ route('announcements.index') }}" class="nav-link {{ request()->routeIs('announcements.*') ? 'active' : '' }}">
                <i class="fa-solid fa-bullhorn"></i> Announcements
            </a>
            @endif

            <a href="{{ route('profile') }}" class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i> Profile
            </a>
            </form>
        </nav>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-3 border-top border-white border-opacity-10">
        @csrf
        <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </button>
    </form>
</div>
