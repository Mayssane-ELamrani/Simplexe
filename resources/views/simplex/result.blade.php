<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('https://png.pngtree.com/background/20211215/original/pngtree-mathematics-books-gray-simplicity-picture-image_1473550.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            color: #f8f9fa;
        }

        .result-card {
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            animation: fadeIn 0.6s ease;
            color: #212529;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .variable-list li {
            font-size: 1.1rem;
            border: none;
            border-bottom: 1px solid #eee;
            background: transparent;
        }

        .header-icon {
            font-size: 3rem;
            color: #0d6b6b;
        }

        .btn-home {
            background-color: #3a506b;
            border-color: #3a506b;
            color: #fff;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 500;
        }

        .btn-home:hover {
            background-color: #2e3e55;
            border-color: #2e3e55;
        }

        .alert {
            border-radius: 15px;
            font-size: 1.1rem;
            background-color: rgba(255, 99, 71, 0.9); /* rouge clair transparent */
            color: #fff;
        }

        h1, h3, h5 {
            color: #0d6b6b;
        }

        h4 {
            color: #3a506b; /* bleu-gris foncé pour valeur optimale */
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: rgba(13, 107, 107, 0.7);
            color: #fff;
            border-radius: 10px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="text-center mb-5">
        <div class="header-icon mb-3">⚙️</div>
        <h1 class="fw-bold">Résultat du Simplexe</h1>
        <p class="text-muted" style="color: #f8f9fa;">Analyse et affichage de la solution optimale</p>
    </div>

    @if ($x === null)
        <div class="alert text-center shadow-sm">
            <strong>⚠️ Problème non borné ou sans solution.</strong><br>
            Vérifiez vos coefficients et contraintes.
        </div>
    @else
        <div class="result-card mx-auto" style="max-width: 650px;">
            <h3 class="text-success fw-bold mb-3 text-center">✅ Résultat Optimal</h3>

            <div class="text-center mb-4">
                <h4 class="mb-2">La valeur de l'optimum :</h4>
                <p class="fs-2 fw-bold">{{ $z }}</p>
                <hr>
            </div>

            <h5 class="mb-3">🔹 Valeurs des variables :</h5>
            <ul class="variable-list list-group list-group-flush">
                @foreach ($x as $i => $val)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>x<sub>{{ $i + 1 }}</sub></span>
                        <strong>{{ $val }}</strong>
                    </li>
                @endforeach
            </ul>

            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="btn btn-home shadow-sm">↩️ Retour à l'accueil</a>
            </div>
        </div>
    @endif
</div>

<!-- Footer -->
<div class="footer">
    Créé par le groupe : Missan El Amrani-- Aya Bihi-- Hiba Chafir-- Aya Er-Rouidi
</div>

</body>
</html>
