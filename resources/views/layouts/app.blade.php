<!DOCTYPE html>
<html>
<head>
    <style>
/* Scrollable dropdown with hidden scrollbar */
.notifications-dropdown {
    width: 300px;
    max-height: 400px;
    overflow-y: auto;
}

/* Hide scrollbar for Webkit browsers (Chrome, Safari, Edge) */
.notifications-dropdown::-webkit-scrollbar {
    display: none;
}

/* Hide scrollbar for Firefox */
.notifications-dropdown {
    scrollbar-width: none;
}
</style>
    <title>Laravel Student CRUD</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('students.index') }}">
            StudentCRUD
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <!-- Left menu -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('students_full.index') ? 'active' : '' }}" href="{{ route('students_full.index') }}">Students</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('students_full.create') ? 'active' : '' }}" href="{{ route('students_full.create') }}">Add Student</a>
                </li>
            </ul>

            <!-- Search form -->
            <form class="d-flex me-3" action="{{ route('students.index') }}" method="GET">
                <input class="form-control me-2" type="search" name="search" placeholder="Search Students" aria-label="Search">
                <button class="btn btn-light" type="submit">Search</button>
            </form>

            <!-- User dropdown & Notifications -->
            <ul class="navbar-nav mb-2 mb-lg-0">
                <!-- Notifications -->
              <li class="nav-item dropdown me-3">
    <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa fa-bell fa-lg"></i>
        <span id="notification-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            0
        </span>
    </a>
    <ul class="dropdown-menu dropdown-menu-end p-2 notifications-dropdown" id="notification-dropdown">
        <li class="text-center">No new notifications</li>
    </ul>
</li>

                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profile</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@yield('content')
@stack('scripts')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>



<script>
document.addEventListener("DOMContentLoaded", function () {

    function fetchNotifications() {
        fetch("/notifications/fetch")
            .then(res => res.json())
            .then(notifications => {
                const dropdown = document.getElementById('notification-dropdown');
                const count = document.getElementById('notification-count');

                // Stop if element not found
                if (!dropdown || !count) {
                    console.warn("Notification dropdown or count element not found.");
                    return;
                }

                dropdown.innerHTML = '';
                if (notifications.length === 0) {
                    dropdown.innerHTML = '<li class="text-center text-muted small">No new notifications</li>';
                    count.style.display = 'none';
                } else {
                    count.style.display = 'inline-block';
                    count.textContent = notifications.length;

                    notifications.forEach(note => {
                        const li = document.createElement('li');
                        li.classList.add('mb-2');

                        const card = document.createElement('div');
                        card.classList.add('p-2', 'rounded', 'shadow-sm');
                        card.style.backgroundColor = '#f8f9fa';
                        card.style.borderLeft = '4px solid #0d6efd';
                        card.style.fontSize = '0.85rem';
                        card.style.cursor = 'pointer';
                        card.textContent = note.message;

                        card.addEventListener('click', () => {
                            card.remove();
                            count.textContent = dropdown.children.length;
                            if (dropdown.children.length === 0) {
                                dropdown.innerHTML = '<li class="text-center text-muted small">No new notifications</li>';
                                count.style.display = 'none';
                            }
                          
                        });

                        li.appendChild(card);
                        dropdown.appendChild(li);
                    });
                }
            })
         
    }

    // Initial fetch + every 5 seconds
    fetchNotifications();
    setInterval(fetchNotifications, 5000);

});
</script>



</body>
</html>
