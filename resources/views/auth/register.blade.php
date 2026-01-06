<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="utf-8">
        <title>Travela - Tourism Website Template</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

        <!-- Icon Font Stylesheet -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="{{asset('lib/owlcarousel/assets/owl.carousel.min.css')}}" rel="stylesheet">
        <link href="{{asset('lib/lightbox/css/lightbox.min.css')}}" rel="stylesheet">


        <!-- Customized Bootstrap Stylesheet -->
        <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- Template Stylesheet -->
        <link href="{{asset('css/style.css')}}" rel="stylesheet">
        <style>
            .modal-content {
                border: none;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                overflow: hidden;
            }

            .modal-header {
                background: linear-gradient(135deg, #0062cc, #0096ff);
                padding: 20px;
                border: none;
                color: white;
            }

            .modal-title {
                font-weight: 600;
            }

            .modal-body {
                padding: 30px;
            }

            .btn-close {
                filter: brightness(0) invert(1);
            }

            .form-control {
                padding: 12px 15px;
                border-radius: 10px;
                border: 2px solid #eee;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                border-color: #0062cc;
                box-shadow: none;
            }

            .input-group-text {
                border: none;
                background: transparent;
                position: absolute;
                right: 15px;
                top: 50%;
                transform: translateY(-50%);
                z-index: 4;
                color: #666;
            }

            .input-group {
                position: relative;
            }

            .btn-login {
                padding: 12px 20px;
                background: linear-gradient(135deg, #0062cc, #0096ff);
                border: none;
                border-radius: 10px;
                font-weight: 500;
                width: 100%;
                transition: all 0.3s ease;
            }

            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(0, 98, 204, 0.3);
            }

            .social-login {
                display: flex;
                gap: 10px;
                margin-top: 20px;
            }

            .btn-social {
                flex: 1;
                padding: 12px;
                border-radius: 10px;
                border: 2px solid #eee;
                background: white;
                transition: all 0.3s ease;
            }

            .btn-social:hover {
                background: #f8f9fa;
                transform: translateY(-2px);
            }

            .btn-social i {
                margin-right: 10px;
            }

            .divider {
                text-align: center;
                margin: 20px 0;
                position: relative;
            }

            .divider::before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                width: 45%;
                height: 1px;
                background: #eee;
            }

            .divider::after {
                content: '';
                position: absolute;
                right: 0;
                top: 50%;
                width: 45%;
                height: 1px;
                background: #eee;
            }

            .divider span {
                background: white;
                padding: 0 10px;
                color: #666;
                font-size: 0.9rem;
            }

            .form-check {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin: 15px 0;
            }

            .password-toggle {
                cursor: pointer;
            }

            .register-link {
                text-align: center;
                margin-top: 20px;
                font-size: 0.9rem;
            }
        </style>
    </head>

    <body>
        <div class="container mt-5">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Welcome Back!</h5>
                        <a href="/" class="btn btn-outline-danger">Retoure</a>

                    </div>
                    <div class="modal-body">
                    @if ($errors->any())
                        <div style="color: red; margin-bottom: 10px;">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    <form method="post" action="{{ route('register.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nomd'utilisateur </label>
                            <div class="input-group">
                                <input type="text" name="name" class="form-control" placeholder="nom d'utilisateur">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Addresse email </label>
                            <div class="input-group">
                                <input type="email" name="email" class="form-control" placeholder="name@exemple.com">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control" placeholder="Entrer un mot de passe">
                                <span class="input-group-text password-toggle">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmer votre Mot de passe</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" class="form-control" autocomplete="new-password" placeholder="Confirmer votre mot de passe">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-login text-white">Connexion</button>

                        <!--<div class="divider">
                        <span>or continue with</span>
                        </div>

                        <div class="social-login">
                        <button type="button" class="btn btn-social">
                            <i class="fab fa-google"></i>Google
                            </button>
                        <button type="button" class="btn btn-social">
                            <i class="fab fa-facebook-f"></i>Facebook
                            </button>
                        </div>

                        <div class="register-link">
                        Don't have an account? <a href="#" class="text-decoration-none">Register now</a>
                        </div>-->
                    </form>
                    </div>
                </div>
            </div>
        </div>
        


        <!-- JavaScript Libraries -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="{{asset('lib/easing/easing.min.js')}}"></script>
        <script src="{{asset('lib/waypoints/waypoints.min.js')}}"></script>
        <script src="{{asset('lib/owlcarousel/owl.carousel.min.js')}}"></script>
        <script src="{{asset('lib/lightbox/js/lightbox.min.js')}}"></script>
        

        <!-- Template Javascript -->
        <script src="{{asset('js/main.js')}}"></script>
    </body>

</html>