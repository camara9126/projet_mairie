<!-- Header avec navbar blanche -->
    <header>
        <div class="header-container">
            <a href="/" class="logo">
                <div class="logo-image">
                    <img src="images/logomairi2.png" alt="Logo Mairie de Saint-Louis" class="logo-img">
                </div>
                <div class="logo-text">
                    <h1>Mairie de <span>Saint-Louis</span></h1>
                    <p>Sénégal - Patrimoine UNESCO</p>
                </div>
            </a>
            
            <!-- Navbar Desktop - Texte réduit -->
            <nav class="desktop-nav">
                <ul>
                    <li><a href="/" class="active">Accueil</a></li>
                    <li><a href="{{ route('patrimoine') }}">Patrimoine</a></li>
                    <li><a href="{{ route('ville') }}">La Ville</a></li>
                    
                    <li><a href="{{ route('demarches') }}">Démarches</a></li>
                    <li><a href="{{ route('blog') }}"><i class="fas fa-newspaper"></i> Blog</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
            
            <!-- Bouton menu mobile -->
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        
        <!-- Menu mobile (caché sur desktop) -->
        <div class="mobile-menu" id="mobileMenu">
            <ul>
                <li><a href="/" class="active">Accueil</a></li>
                <li><a href="{{ route('patrimoine') }}">Patrimoine</a></li>
                <li><a href="{{ route('ville') }}">La Ville</a></li>
                
                <li><a href="{{ route('demarches') }}">Démarches</a></li>
                <li><a href="{{ route('blog') }}"><i class="fas fa-newspaper"></i> Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </header>
