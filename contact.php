<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $commande = htmlspecialchars($_POST['commande']);
    $message = htmlspecialchars($_POST['message']);

    if (empty($nom) || empty($email) || empty($message)) {
        echo "Champs obligatoires manquants.";
        exit;
    }

    $file = "messages.txt";

    $data = "Nom: $nom\nEmail: $email\nCommande: $commande\nMessage: $message\n---\n";

    file_put_contents($file, $data, FILE_APPEND);

    echo "Message envoyé avec succès !";
}
?>