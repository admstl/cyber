<div class="container contact-container">
    <div class="contact-card shadow">
        <h1 class="text-center">Contact</h1>
        <p class="text-center subtitle">Une question ? Notre équipe vous répond rapidement.</p>
        <form id="formContact" method="post" action="index.php?page=contact" onsubmit="return verifierFormulaireContact();">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control custom-input" id="nom" name="nom" placeholder="Votre nom" maxlength="50">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control custom-input" id="prenom" name="prenom" placeholder="Votre prénom" maxlength="50">
                </div>
            </div>
            <div class="mb-3">
                <label for="mail" class="form-label">E-mail</label>
                <input type="email" class="form-control custom-input" id="mail" name="mail" placeholder="exemple@mail.com" maxlength="100">
            </div>
            <div class="mb-3">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="tel" class="form-control custom-input" id="telephone" name="telephone" placeholder="06 12 34 56 78">
            </div>
            <div class="mb-3">
                <label for="texte" class="form-label">Message</label>
                <textarea class="form-control custom-input" id="texte" name="texte" rows="4" maxlength="2000" placeholder="Votre message..."></textarea>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" id="newsletter" name="newsletter">
                <label class="form-check-label" for="newsletter">
                    S’inscrire à la newsletter
                </label>
            </div>
            <div class="captcha-container">
                <canvas id="captchaCanvas" width="200" height="70"></canvas>
                <button id="refreshBtn" type="button" title="Nouveau captcha">↻</button>
                <input type="text" id="userInput" placeholder="Entrez le texte" autocomplete="off" />
                <button id="validateBtn" type="button">Valider</button>
                <p id="message"></p>
            </div>
            <button type="submit" class="btn btn-cta w-100">
                Envoyer le message
            </button>
            <div id="messageErreur" class="text-danger text-center mt-3"></div>
        </form>
    </div>
</div>

<script src="script.js"></script>