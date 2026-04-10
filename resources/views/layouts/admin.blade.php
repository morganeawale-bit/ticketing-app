<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Espace Admin' }}</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="blob-anime"></div>
    <div class="blob-anime-2"></div>

    <header>
        <div class="logo">
            <a href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/logo1.png') }}" alt="Logo">
            </a>
        </div>

        <div class="barrecherche">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Rechercher...">
        </div>

        <nav class="entete">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="fa-solid fa-users"></i> Utilisateurs
            </a>
            <a href="{{ route('admin.roles') }}" class="{{ request()->routeIs('admin.roles') ? 'active' : '' }}">
                <i class="fa-solid fa-shield"></i> Rôles
            </a>
            <a href="{{ route('admin.clients') }}" class="{{ request()->routeIs('admin.clients') ? 'active' : '' }}">
                <i class="fa-solid fa-building"></i> Clients
            </a>
            <a href="{{ route('admin.projets') }}" class="{{ request()->routeIs('admin.projets*') ? 'active' : '' }}">
                <i class="fa-solid fa-folder-open"></i> Projets
            </a>
            <a href="{{ route('admin.tickets') }}" class="{{ request()->routeIs('admin.tickets*') ? 'active' : '' }}">
                <i class="fa-solid fa-ticket"></i> Tickets
            </a>
            <a href="{{ route('admin.validation.clients') }}" class="{{ request()->routeIs('admin.validation.clients') ? 'active' : '' }}">
                <i class="fa-solid fa-user-check"></i> Validation clients
            </a>
            {{-- Menu profil --}}
            <div class="profil-section">
                <button class="profil-btn" onclick="toggleAdminMenu()">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom ?? 'A').'+'.(Auth::user()->nom ?? '') }}&background=b35a00&color=fff&size=32"
                         style="width:28px; height:28px; border-radius:50%; margin-right:6px;">
                    {{ Auth::user()->prenom ?? 'Admin' }}
                    <i class="fa-solid fa-chevron-down" style="font-size:10px; margin-left:4px;"></i>
                </button>

                <div id="adminMenu" class="mini-page">
                    <div class="mini-page-content">
                        <div style="text-align:center; padding: 10px 0;">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom ?? 'A').'+'.(Auth::user()->nom ?? '') }}&background=b35a00&color=fff&size=60"
                                 style="width:50px; height:50px; border-radius:50%; margin-bottom:8px;">
                            <p style="font-weight:700; color:#4b2c20; font-size:14px;">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                            <p style="font-size:12px; color:#888;">{{ Auth::user()->email }}</p>
                            <span class="badge-role admin" style="font-size:11px;">Administrateur</span>
                        </div>
                        <hr style="margin: 10px 0;">
                        <a href="{{ route('admin.profil') }}" class="logout-link">
                            <i class="fa-solid fa-user"></i> Mon profil
                        </a>
                        <a href="{{ route('admin.parametres') }}" class="logout-link">
                            <i class="fa-solid fa-gear"></i> Paramètres
                        </a>
                        <hr style="margin: 10px 0;">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-link" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:#dc2626; font-family:'Poppins',sans-serif; font-size:14px; padding:8px 0;">
                                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <script>
        function toggleAdminMenu() {
            const menu = document.getElementById("adminMenu");
            if (menu) menu.classList.toggle("show");
        }
        window.addEventListener('click', function(e) {
            const menu = document.getElementById("adminMenu");
            const btn = document.querySelector('.profil-btn');
            if (!menu || !btn) return;
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.remove('show');
            }
        });
    </script>
</body>
</html>