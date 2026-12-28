<?php

require_once dirname(__DIR__) . '/Auth/session.php';

require_once dirname(__DIR__) . '/Validation/StudentLoginValidator.php';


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

        require_once dirname(__DIR__, 2) . '/config/database.php';

        # Si l'utilisateur ne figure pas en base, redirect vers inscription avec un flash error. Sinon continuer la vérif avec le password
        $studentQuery = 'SELECT id_etudiant, mot_de_passe FROM etudiant WHERE email_etudiant = :email';
        $stmt_student = $pdo->prepare($studentQuery);
        $stmt_student->execute(
            [
                'email' => $_POST['email']
            ]
        );

        $student = $stmt_student->fetch(PDO::FETCH_ASSOC);

        if ($student === false) {
            $_SESSION['flash'] = [
                'type' => 'error',
                'message' => 'Vous n\'êtes pas étudiant à l\'Université des Rives. Remplissez le formulaire ci dessous pour finaliser votre inscription.'
            ];
            header('Location: /inscription.php');
            exit();
        } else {

            $hashedPassword = $student['mot_de_passe'];

            if (password_verify($_POST['password'], $hashedPassword)) {
                session_regenerate_id(true);
                $_SESSION['student_id'] = $student['id_etudiant'];
                $_SESSION['flash'] = [
                    'type' => 'connect',
                    'message' => 'Vous êtes connecté(e).'
                ];
                header('Location: /student.php');
                exit();
            } else {
                $_SESSION['errors']['password'] = 'Mot de passe incorrect.';
                header('Location: /login.php');
                exit();
            }
        }
    }
}
