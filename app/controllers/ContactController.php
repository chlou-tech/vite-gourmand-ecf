<?php

class ContactController
{
    // Adresse de l'entreprise : destinataire des messages
    private const DESTINATAIRE = 'contact@vite-gourmand.fr';

    public function index()
    {
        $errors = [];
        $success = false;
        $old = ['titre' => '', 'description' => '', 'email' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $old = [
                'titre'       => trim($_POST['titre'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'email'       => trim($_POST['email'] ?? '')
            ];

            $errors = $this->validate($old);

            if (empty($errors)) {
                if ($this->sendMail($old)) {
                    $success = true;
                    $old = ['titre' => '', 'description' => '', 'email' => ''];
                } else {
                    $errors[] = "Votre message n'a pas pu être envoyé. Merci de réessayer plus tard.";
                }
            }
        }

        require __DIR__ . '/../views/contact.php';
    }

    // Vérifie le formulaire et renvoie la liste des erreurs
    private function validate(array $form): array
    {
        $errors = [];

        if ($form['titre'] === '' || $form['description'] === '' || $form['email'] === '') {
            $errors[] = "Tous les champs sont obligatoires.";
        }

        // Un retour à la ligne dans le titre ou l'email permettrait d'ajouter de faux
        // en-têtes au mail (« injection d'en-têtes »), par exemple pour l'envoyer à d'autres destinataires.
        if (preg_match('/[\r\n]/', $form['titre'] . $form['email'])) {
            $errors[] = "Le titre et l'email ne peuvent pas contenir de retour à la ligne.";
        }

        if ($form['email'] !== '' && !filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "L'adresse email n'est pas valide.";
        }

        if (mb_strlen($form['titre']) > 150) {
            $errors[] = "Le titre ne peut pas dépasser 150 caractères.";
        }

        if (mb_strlen($form['description']) > 5000) {
            $errors[] = "Le message ne peut pas dépasser 5000 caractères.";
        }

        return $errors;
    }

    // Envoie le mail à l'entreprise. Renvoie false si l'envoi échoue.
    private function sendMail(array $form): bool
    {
        // Sujet encodé en UTF-8 pour garder les accents
        $subject = '=?UTF-8?B?' . base64_encode('Nouveau message : ' . $form['titre']) . '?=';

        $message = "Email de l'expéditeur : " . $form['email'] . "\n\n"
                 . "Message :\n" . $form['description'];

        // From = adresse de l'entreprise ; la réponse partira vers le visiteur grâce à Reply-To
        $headers = [
            'From'         => self::DESTINATAIRE,
            'Reply-To'     => $form['email'],
            'Content-Type' => 'text/plain; charset=UTF-8'
        ];

        $sent = mail(self::DESTINATAIRE, $subject, $message, $headers);

        if (!$sent) {
            error_log("Contact : l'envoi du mail a échoué (serveur mail non configuré ?)");
        }

        return $sent;
    }
}
