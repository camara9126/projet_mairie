    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3>Mairie de Saint-Louis</h3>
                    <p>Première ville française d'Afrique de l'Ouest, classée au patrimoine mondial de l'UNESCO depuis l'an 2000.</p>
                </div>
                
                <div class="footer-links">
                    <h4>Liens utiles</h4>
                    <ul>
                        <li><a href="index.html">Accueil</a></li>
                        <li><a href="ville.html">Patrimoine</a></li>
                        <li><a href="mairie.html">La Ville</a></li>
                        <li><a href="blog.html">Blog</a></li>
                        <li><a href="demarches.html">Démarches</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h4>Contact rapide</h4>
                    <p><i class="fas fa-phone"></i> +221 33 961 10 10</p>
                    <p><i class="fas fa-envelope"></i> contact@mairie-saintlouis.sn</p>
                    <p><i class="fas fa-map-marker-alt"></i> Place Faidherbe, Île de Saint-Louis, Sénégal</p>
                    <p><i class="fas fa-clock"></i> Lundi-Vendredi: 8h-16h</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2025 Mairie de Saint-Louis - Tous droits réservés</p>
                <p style="margin-top: 5px; font-size: 0.8rem;">Site développé par BCM Groupe</p>
            </div>
        </div>
    </footer>

    <script>
        // Header Slider avec fluidité améliorée
        document.addEventListener('DOMContentLoaded', function() {
            // Header Slider
            const headerSliderTrack = document.getElementById('headerSliderTrack');
            const headerSlides = document.querySelectorAll('.header-slider .slider-slide');
            const headerDotsContainer = document.getElementById('headerSliderDots');
            
            let headerCurrentSlide = 0;
            const headerTotalSlides = headerSlides.length;
            
            // Créer les points pour le header slider
            for (let i = 0; i < headerTotalSlides; i++) {
                const dot = document.createElement('div');
                dot.classList.add('slider-dot');
                if (i === 0) dot.classList.add('active');
                dot.dataset.index = i;
                headerDotsContainer.appendChild(dot);
            }
            
            const headerDots = document.querySelectorAll('.slider-dot');
            
            function updateHeaderSlider() {
                headerSliderTrack.style.transform = `translateX(-${headerCurrentSlide * 100}%)`;
                
                // Mettre à jour les points actifs
                headerDots.forEach(dot => dot.classList.remove('active'));
                headerDots[headerCurrentSlide].classList.add('active');
            }
            
            // Navigation avec points pour le header
            headerDots.forEach(dot => {
                dot.addEventListener('click', () => {
                    headerCurrentSlide = parseInt(dot.dataset.index);
                    updateHeaderSlider();
                });
            });
            
            // Défilement automatique pour le header slider
            let headerAutoplay = setInterval(() => {
                headerCurrentSlide = (headerCurrentSlide + 1) % headerTotalSlides;
                updateHeaderSlider();
            }, 5000);
            
            // Pause au survol
            headerSliderTrack.addEventListener('mouseenter', () => clearInterval(headerAutoplay));
            headerSliderTrack.addEventListener('mouseleave', () => {
                headerAutoplay = setInterval(() => {
                    headerCurrentSlide = (headerCurrentSlide + 1) % headerTotalSlides;
                    updateHeaderSlider();
                }, 5000);
            });
            
            // NOUVEAU : Carrousel des Adjoints Ultra-Fluide et Automatique - MODIFIÉ POUR 1 SECONDE
            const adjointsTrack = document.getElementById('adjointsTrack');
            const adjointsCards = document.querySelectorAll('.adjoint-carousel-card');
            const adjointsDotsContainer = document.getElementById('adjointsDots');
            
            let adjointsCurrentSlide = 0;
            let adjointsCardsPerView = 1;
            let isAnimating = false;
            let adjointsAutoplay;
            
            // Déterminer le nombre de cartes visibles selon la largeur de l'écran
            function updateAdjointsCardsPerView() {
                if (window.innerWidth >= 1024) {
                    adjointsCardsPerView = 3;
                } else if (window.innerWidth >= 768) {
                    adjointsCardsPerView = 2;
                } else {
                    adjointsCardsPerView = 1;
                }
            }
            
            // Initialiser le carrousel des adjoints
            function initAdjointsCarousel() {
                updateAdjointsCardsPerView();
                
                // Créer les points de navigation
                adjointsDotsContainer.innerHTML = '';
                const totalDots = Math.ceil(adjointsCards.length / adjointsCardsPerView);
                
                for (let i = 0; i < totalDots; i++) {
                    const dot = document.createElement('div');
                    dot.classList.add('adjoints-dot');
                    if (i === 0) dot.classList.add('active');
                    dot.dataset.index = i;
                    
                    dot.addEventListener('click', () => {
                        if (!isAnimating) {
                            adjointsCurrentSlide = i;
                            updateAdjointsCarousel();
                            resetAutoplay();
                        }
                    });
                    
                    adjointsDotsContainer.appendChild(dot);
                }
                
                updateAdjointsCarousel();
                startAutoplay();
            }
            
            function updateAdjointsCarousel() {
                if (isAnimating) return;
                
                isAnimating = true;
                const cardWidth = 100 / adjointsCardsPerView;
                const translateX = adjointsCurrentSlide * cardWidth;
                
                // Animation fluide
                adjointsTrack.style.transition = 'transform 0.5s cubic-bezier(0.16, 1, 0.3, 1)';
                adjointsTrack.style.transform = `translateX(-${translateX}%)`;
                
                // Mettre à jour l'état des cartes
                adjointsCards.forEach((card, index) => {
                    card.classList.remove('active');
                });
                
                // Activer les cartes visibles
                const startIndex = adjointsCurrentSlide * adjointsCardsPerView;
                const endIndex = startIndex + adjointsCardsPerView;
                
                for (let i = startIndex; i < Math.min(endIndex, adjointsCards.length); i++) {
                    adjointsCards[i]?.classList.add('active');
                }
                
                // Mettre à jour les points actifs
                const dots = document.querySelectorAll('.adjoints-dot');
                dots.forEach(dot => dot.classList.remove('active'));
                if (dots[adjointsCurrentSlide]) {
                    dots[adjointsCurrentSlide].classList.add('active');
                }
                
                // Réinitialiser l'animation
                setTimeout(() => {
                    isAnimating = false;
                }, 500);
            }
            
            // Fonction pour passer à la slide suivante
            function nextAdjointsSlide() {
                if (!isAnimating) {
                    const maxSlide = Math.ceil(adjointsCards.length / adjointsCardsPerView) - 1;
                    adjointsCurrentSlide = adjointsCurrentSlide < maxSlide ? adjointsCurrentSlide + 1 : 0;
                    updateAdjointsCarousel();
                }
            }
            
            // MODIFIÉ : Défilement automatique toutes les 1 secondes
            function startAutoplay() {
                adjointsAutoplay = setInterval(() => {
                    nextAdjointsSlide();
                }, 1000); // Change toutes les 1 seconde
            }
            
            function resetAutoplay() {
                clearInterval(adjointsAutoplay);
                startAutoplay();
            }
            
            // Gérer le redimensionnement de la fenêtre
            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    updateAdjointsCardsPerView();
                    updateAdjointsCarousel();
                }, 250);
            });
            
            // Pause au survol
            adjointsTrack.addEventListener('mouseenter', () => clearInterval(adjointsAutoplay));
            adjointsTrack.addEventListener('mouseleave', () => startAutoplay());
            
            // Navigation au clavier
            document.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowLeft' && !isAnimating) {
                    const maxSlide = Math.ceil(adjointsCards.length / adjointsCardsPerView) - 1;
                    adjointsCurrentSlide = adjointsCurrentSlide > 0 ? adjointsCurrentSlide - 1 : maxSlide;
                    updateAdjointsCarousel();
                    resetAutoplay();
                } else if (e.key === 'ArrowRight' && !isAnimating) {
                    nextAdjointsSlide();
                    resetAutoplay();
                }
            });
            
            // Initialiser le carrousel des adjoints
            initAdjointsCarousel();
            
            // Animation au défilement
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Observer les éléments à animer
            document.querySelectorAll('.service-card, .maire-card, .blog-card, .stat-item').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                observer.observe(el);
            });
            
            // Animation pour les cartes du carrousel
            const carouselObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0) scale(1)';
                    }
                });
            }, observerOptions);
            
            adjointsCards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px) scale(0.95)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                carouselObserver.observe(card);
            });
        });

        // Mobile menu
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
            this.innerHTML = mobileMenu.classList.contains('active') ? 
                '<i class="fas fa-times"></i>' : 
                '<i class="fas fa-bars"></i>';
        });

        // Fermer le menu au clic sur un lien
        document.querySelectorAll('.mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                mobileMenuBtn.innerHTML = '<i class="fas fa-bars"></i>';
            });
        });

        // Smooth scroll pour les ancres
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>