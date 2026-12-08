<?php
session_start();
require_once dirname(__DIR__) . '/Validation/StudentLoginValidator.php';
require_once dirname(__DIR__, 2) . '/config/database.php';

if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $_POST = \App\Validation\StudentLoginValidator::sanitizeInput($_POST);
    $errors = \App\Validation\StudentLoginValidator::validateData($_POST);

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Le formulaire contient des erreurs. Vérifiez les champs signalés.'
        ];
        header('Location: /login.php');
        exit();
    } else {
        # Si l'utilisateur ne figure pas en base, redirect vers inscription avec un flash error. Sinon continuer la vérif avec le password
        $existenceQuery = "SELECT EXISTS (
        SELECT 1
        FROM etudiant 
        WHERE email_etudiant = :email)
        ";
    }
    $stmt_existence = $pdo->prepare($existenceQuery);
    $stmt_existence->execute(
        [
            'email' => $_POST['email']
        ]
    );

    $studentExist = (bool) $stmt_existence->fetchColumn();

    if (!$studentExist) {
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Vous n\'êtes pas étudiant à l\'Université des Rives. Remplissez le formulaire ci dessous pour finaliser votre inscription.'
        ];
        header('Location: /inscription.php');
        exit();
    }else {
        $passwordQuery = 'SELECT mot_de_passe FROM etudiant WHERE email_etudiant = :email';
        $stmt_password = $pdo->prepare($passwordQuery);
        $stmt_password->execute(
            [
                'email' => $_POST['email']
            ]
        );

        $hashedPassword = $stmt_password->fetchColumn();

        if ($hashedPassword !== false && password_verify($_POST['password'], $hashedPassword)) {
            $_SESSION['flash'] = [
                'type' => 'connect',
                'message'=> 'Vous êtes connecté(e).'
            ];
            header('Location: /student.php');
            exit();
        }else {
            $_SESSION['errors']['password'] = 'Mot de passe incorrect.';
            header('Location: /login.php');
        }
    }
}
