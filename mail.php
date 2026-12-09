<?php
// 1. Adresse créée sur ton domaine hébergé chez o2switch (ex: contact@mg-carrelage.fr)
$expediteurDomaine = 'contact@mgcarrelage23.fr';

// 2. Adresse qui reçoit les demandes de devis
$destinataire = 'mgcarrelage23@gmail.com';

$resultatHtml = '';

$pageConfirmation = '
<section class="accueil">
    <h2>Votre message a bien été envoyé.</h2><br>
    <div class="button">
        <a href="index.html" class="btn-principal">Retour</a>
    </div>
</section>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim((string) filter_input(INPUT_POST, 'nom', FILTER_UNSAFE_RAW));
    $email    = trim((string) filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $date     = trim((string) filter_input(INPUT_POST, 'date', FILTER_UNSAFE_RAW));
    $message  = trim((string) filter_input(INPUT_POST, 'message', FILTER_UNSAFE_RAW));
    $honeypot = trim((string) filter_input(INPUT_POST, 'site_web_secours', FILTER_UNSAFE_RAW));

    // Protection contre l'injection d'en-têtes mail
    $nomClean   = preg_replace('/[\r\n]+/', ' ', $nom);
    $emailClean = preg_replace('/[\r\n]+/', '', $email);
    $dateClean  = preg_replace('/[\r\n]+/', ' ', $date);

    // Si le champ piège est rempli : c'est un bot -> on simule un succès sans envoyer de mail
    if ($honeypot !== '') {
        $resultatHtml = $pageConfirmation;
    } elseif ($nomClean === '' || $message === '' || !filter_var($emailClean, FILTER_VALIDATE_EMAIL)) {
        $resultatHtml = '
        <section class="accueil">
            <h2>Il faut un email, un nom et un message valides pour soumettre le formulaire.</h2><br>
            <div class="button">
                <a href="index.html" class="btn-principal">Retour</a>
            </div>
        </section>';
    } else {
        $sujet = '=?UTF-8?B?' . base64_encode('Nouveau message depuis le site MG Carrelage') . '?=';

        $entetes = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: MG Carrelage <' . $expediteurDomaine . '>',
            'Reply-To: ' . $nomClean . ' <' . $emailClean . '>',
            'X-Mailer: PHP/' . phpversion(),
        ];

        $corpsHtml = '
        <h1>Message envoyé depuis la page Contact</h1>
        <p>
            <b>Email : </b>' . htmlspecialchars($emailClean, ENT_QUOTES, 'UTF-8') . '<br>
            <b>Nom : </b>' . htmlspecialchars($nomClean, ENT_QUOTES, 'UTF-8') . '<br>
            <b>Date : </b>' . htmlspecialchars($dateClean, ENT_QUOTES, 'UTF-8') . '<br>
            <b>Message : </b><br>' . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . '
        </p>';

        $retour = mail(
            $destinataire,
            $sujet,
            $corpsHtml,
            implode("\r\n", $entetes),
            '-f' . $expediteurDomaine
        );

        if ($retour) {
            $resultatHtml = $pageConfirmation;
        } else {
            $resultatHtml = '
            <section class="accueil">
                <h2>Une erreur est survenue lors de l\'envoi du message.</h2><br>
                <div class="button">
                    <a href="index.html" class="btn-principal">Retour</a>
                </div>
            </section>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="style.css">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoi d'un message par formulaire</title>
</head>
<body>
<?php
if ($resultatHtml !== '') {
    echo $resultatHtml;
} else {
    echo '
    <section class="accueil">
        <h2>Aucune donnée reçue.</h2><br>
        <div class="button">
            <a href="index.html" class="btn-principal">Retour</a>
        </div>
    </section>';
}
?>
</body>
</html>
