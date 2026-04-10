<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Espace Client' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="blob-anime"></div>
    <div class="blob-anime-2"></div>

    <header>
        <div class="logo">
            <a href="{{ route('client.dashboard') }}">
                <img src="{{ asset('images/logo1.png') }}" alt="logo">
            </a>
        </div>

        <div class="barrecherche">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" placeholder="Rechercher un ticket, un projet...">
        </div>

        <nav class="entete">
            <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                Tableau de bord
            </a>
            <a href="{{ route('client.projets') }}" class="{{ request()->routeIs('client.projets*') ? 'active' : '' }}">
                Mes projets
            </a>
            <a href="{{ route('client.tickets') }}" class="{{ request()->routeIs('client.tickets*') ? 'active' : '' }}">
                Mes tickets
            </a>

            {{-- Menu profil --}}
            <div class="profil-section">
                <button class="profil-btn" onclick="toggleMenu()">
                    <i class="fa-solid fa-circle-user"></i>
                    {{ Auth::user()->prenom ?? 'Client' }}
                    <i class="fa-solid fa-chevron-down" style="font-size:10px; margin-left:4px;"></i>
                </button>

                <div id="monMenu" class="mini-page">
                    <div class="mini-page-content">
                        <div style="text-align:center; padding: 10px 0;">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->prenom ?? 'C').'+'.(Auth::user()->nom ?? '') }}&background=b35a00&color=fff&size=60"
                                 style="width:50px; height:50px; border-radius:50%; margin-bottom:8px;">
                            <p style="font-weight:700; color:#4b2c20; font-size:14px;">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</p>
                            <p style="font-size:12px; color:#888;">{{ Auth::user()->email }}</p>
                        </div>
                        <hr style="margin: 10px 0;">
                        <a href="{{ route('client.profil') }}" class="logout-link">
                            <i class="fa-solid fa-user"></i> Mon profil
                        </a>
                        <a href="{{ route('client.parametres') }}" class="logout-link">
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
        function toggleMenu() {
            const menu = document.getElementById("monMenu");
            if (menu) menu.classList.toggle("show");
        }
        window.addEventListener('click', function(e) {
            const menu = document.getElementById("monMenu");
            const btn = document.querySelector('.profil-btn');
            if (!menu || !btn) return;
            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.remove('show');
            }
        });
    </script>
</body>
</html>