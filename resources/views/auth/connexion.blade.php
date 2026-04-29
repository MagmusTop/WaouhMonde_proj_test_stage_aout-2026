<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/auth/connexion.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Connexion</title>

    <script>window.addEventListener('pageshow', function(event) {
    // Vérifie si la page est chargée depuis le cache (persisted = true)
    if (event.persisted) {
        window.location.reload();
    }
    });
    
    </script>
</head>
<body>
    <h1>Connexion</h1>
    <form action="{{ route('connexion') }}" method="POST">
        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @csrf
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required autocomplete="off">
        </div>
        <div>
            <label for="password">Mot de passe:</label>
            <div class="password-container">
                <input type="password" id="password" name="password" required autocomplete="off" >
           <!--  pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*[^a-zA-Z0-9]).+$" title="Le mot de passe doit contenir au moins 6 charctere dont au moins une lettre minuscule, une lettre majuscule et un caractère spécial." -->
                <button type="button" id="monBouton" class="show-password-button">
                    <img class="show-password-icon" src="{{ asset('icon/show-svg-icon.svg') }}" alt="Afficher le mot de passe" id="monImagePWDSHOW">
                </button>
            </div>
        </div>
        <button type="submit">Se connecter</button>
        <p>Pas encore inscrit ? <a href="{{ route('inscription.show') }}">Inscrivez-vous ici</a></p>
    </form>

    <script>
        
        var monImagePWDSHOW = document.getElementById("monImagePWDSHOW");
        if (document.getElementById("password").getAttribute('type') == 'password') {
            monImagePWDSHOW.src="{{ asset('icon/show-svg-icon.svg') }}";
            monImagePWDSHOW.title = "Afficher le mot de passe";
        }
        else {
            monImagePWDSHOW.src="{{ asset('icon/hide-svg-icon.svg') }}";
            monImagePWDSHOW.title = "Cacher le mot de passe";
        }
        document.getElementById("monBouton").addEventListener("click", function() {
            var passwordInput = document.getElementById("password");
           attribut = passwordInput.getAttribute('type');
           if (attribut=='password'){
                passwordInput.setAttribute('type', 'text');
                monImagePWDSHOW.src="{{ asset('icon/hide-svg-icon.svg') }}";
                monImagePWDSHOW.title = "Cacher le mot de passe";
            } else {
                passwordInput.setAttribute('type', 'password');
                monImagePWDSHOW.src="{{ asset('icon/show-svg-icon.svg') }}";
                monImagePWDSHOW.title = "Afficher le mot de passe";
           }
        });
    </script>
    

</body>
</html>