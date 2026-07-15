<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Connexion - Backbone IP Manager</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f4f6f8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            padding: 20px;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .login-header {
            text-align: center;
            padding: 30px 30px 20px;
        }

        .login-logo {
            max-width: 180px;
            max-height: 90px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .application-name {
            font-size: 24px;
            font-weight: 700;
            color: #212529;
            margin-bottom: 5px;
        }

        .application-description {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 0;
        }

        .login-body {
            padding: 10px 30px 30px;
        }

        .form-label {
            font-weight: 600;
            color: #212529;
        }

        .form-control {
            min-height: 45px;
        }

        .btn-login {
            min-height: 45px;
            font-weight: 600;
        }

        .footer-text {
            text-align: center;
            color: #6c757d;
            font-size: 12px;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-card">

        <div class="login-header">

            <img
                src="{{ asset('images/tunisie.png') }}"
                alt="Tunisie Telecom"
                class="login-logo">

            <h1 class="application-name">
                Backbone IP Manager
            </h1>

            <p class="application-description">
                Gestion des routeurs, blocs IPv4 et liaisons Backbone
            </p>

        </div>

        <div class="login-body">

            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    Identifiants incorrects. Veuillez vérifier votre email et votre mot de passe.
                </div>
            @endif

            <form method="POST"
                  action="{{ route('login') }}">

                @csrf

                <div class="mb-3">

                    <label for="email"
                           class="form-label">
                        Adresse email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="exemple@backbone.local"
                        required
                        autofocus
                        autocomplete="username">

                </div>

                <div class="mb-3">

                    <label for="password"
                           class="form-label">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Votre mot de passe"
                        required
                        autocomplete="current-password">

                </div>

                <div class="form-check mb-4">

                    <input
                        type="checkbox"
                        id="remember_me"
                        name="remember"
                        class="form-check-input">

                    <label
                        for="remember_me"
                        class="form-check-label">
                        Se souvenir de moi
                    </label>

                </div>

                <button
                    type="submit"
                    class="btn btn-dark btn-login w-100">

                    Se connecter

                </button>

            </form>

        </div>

    </div>

    <div class="footer-text">
        Backbone IP Manager — Tunisie Telecom
    </div>

</div>

</body>
</html>
