<?php

use function PHPSTORM_META\type;


require_once dirname(__DIR__) . '/Auth/session.php';

require_once dirname(__DIR__) . '/Validation/RegistrationValidator.php';



if (isset($_POST['submit']) && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $_POST = \App\Validation\RegistrationValidator::sanitizeInput($_POST);
    $errors = array_merge(
        \App\Validation\RegistrationValidator::validateData($_POST),
        \App\Validation\RegistrationValidator::validateFiles($_FILES)
    );


    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['old_data'] = $_POST;
        // Le flash traverse la redirection et sera affiché une seule fois sur le formulaire.
        $_SESSION['flash'] = [
            'type' => 'error',
            'message' => 'Le formulaire contient des erreurs. Vérifiez les champs signalés.'
        ];
        header('Location: /inscription.php');
        exit();
    } else {


        function moveFiles(array $type, string $dir): array
        {
            $fileDirnames = [];

            foreach ($type as $field) {
                if (!mkdir($dir, 0750, true) && !is_dir($dir)) {
                    throw new RuntimeException(
                        'Impossible de créer le dossier de stockage.'
                    );
                }
                $docPath = $_FILES[$field]['tmp_name'];
                $ext = \App\Validation\RegistrationValidator::getSafeExtention($docPath);
                $docName = bin2hex(random_bytes(16)) . '.' . $ext;
                $uploadDir = $dir . $docName;

                if (!move_uploaded_file($docPath, $uploadDir)) {
                    throw new RuntimeException(
                        'Impossible d\'enregistrer les fichiers.'
                    );
                };

                $fileDirnames[$field] = $uploadDir;
            }
            return $fileDirnames;
        }

        $fileDirnames = [];

        //Traitement des données et insertion dans la base de données

        require_once dirname(__DIR__, 2) . '/config/database.php';

        $existenceQuery = 'SELECT EXISTS (
            SELECT 1
            FROM etudiant
            WHERE num_piece_etudiant = :num_piece
            OR email_etudiant = :email
        )';
        $email_etudiant = $_POST["email"];
        $num_piece_etudiant = $_POST["piece_identite"];
        $stmt_existence = $pdo->prepare($existenceQuery);
        $stmt_existence->execute(
            [
                'num_piece' => $num_piece_etudiant,
                'email' => $email_etudiant,
            ]
        );
        $studentExist = (bool) $stmt_existence->fetchColumn();

        if ($studentExist) {
            $_SESSION['flash'] = [
                'type' => 'redirect',
                'message' => 'Il semble que vous soyez déjà inscrit. Si tel est le cas, veuillez vous connecter à votre compte étudiant. Sinon, contactez l\'adresse en bas de page pour une éventuelle vérification de votre dossier.'
            ];
            header('Location: /login.php');
            exit();
        } else {
            try {

                $picturesDir = dirname(__DIR__, 2) . '/storage/student/pictures/';
                $docsDir = dirname(__DIR__, 2) . '/storage/student/documents/';
                // Regrouper les chemins pour les enregistrer dans les tables correspondantes.
                $docs = ['releve_bac', 'piece_scan'];
                $pics = ['photo', 'acte_naissance'];

                $fileDirnames = array_merge(
                    moveFiles($docs, $docsDir),
                    moveFiles($pics, $picturesDir)
                );

                if (count($fileDirnames) !== 4) {
                    throw new RuntimeException('Le nombre de fichiers enregistrés est incorrect.');
                }


                $pdo->beginTransaction();
                $pays = $_POST["pays"];
                $query_pays = "INSERT INTO pays (nom_pays) VALUES (:pays)";
                $stmt_pays = $pdo->prepare($query_pays);
                $stmt_pays->execute(
                    [
                        'pays' => $pays
                    ]
                );

                $id_pays = $pdo->lastInsertId();

                $code_postal = $_POST["code_postal"];
                $ville = $_POST["ville"];
                $query_ville = "INSERT INTO ville (nom_ville, code_postal_ville, id_pays) VALUES (:ville, :cp, :id_pays)";
                $stmt_ville = $pdo->prepare($query_ville);
                $stmt_ville->execute(
                    [
                        'ville' => $ville,
                        'cp' => $code_postal,
                        'id_pays' => $id_pays
                    ]
                );

                $id_ville = $pdo->lastInsertId();

                $nom_prenom_responsable = $_POST["tuteur_nom"];
                $profession_responsable = $_POST["tuteur_profession"];
                $tel_responsable = $_POST["tuteur_tel"];
                $lien_parente_responsable = $_POST["tuteur_lien"];
                $query_responsable = "INSERT INTO responsable (nom_prenom_responsable, profession_responsable, tel_responsable, lien_parente_responsable) VALUES (:nom, :profession, :tel, :lien_parente)";
                $stmt_responsable = $pdo->prepare($query_responsable);
                $stmt_responsable->execute(
                    [
                        'nom' => $nom_prenom_responsable,
                        'profession' => $profession_responsable,
                        'tel' => $tel_responsable,
                        'lien_parente' => $lien_parente_responsable
                    ]
                );

                $id_responsable = $pdo->lastInsertId();

                $nom_etudiant = $_POST["nom"];
                $prenom_etudiant = $_POST["prenom"];
                $naissance_etudiant = $_POST["date_naissance"];
                $lieu_naissance_etudiant = $_POST["lieu_naissance"];
                $tel_etudiant = $_POST["telephone"];
                $nationalite_etudiant = $_POST["nationalite"];
                $adresse_etudiant = $_POST["adresse"];
                $id_civilite = $_POST["civilite"];
                $id_situation = $_POST["situation_familiale"];
                $password = $_POST['mot_de_passe'];
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_ARGON2ID
                );
                $query_etudiant = "INSERT INTO etudiant (nom_etudiant, prenoms_etudiant, naissance_etudiant, lieu_naissance_etudiant, num_piece_etudiant, email_etudiant, tel_etudiant, nationalite_etudiant, adresse_etudiant, id_civilite, id_ville, id_situation, id_responsable, photo_identite_etudiant, piece_identite_etudiant, acte_naissance_etudiant, mot_de_passe) VALUES (:nom, :prenom, :naissance, :lieu_naissance, :num_piece, :email, :tel, :nationalite, :adresse, :civilite, :ville, :situation, :responsable, :photo, :carte, :acte_naissance, :mot_de_passe)";
                $stmt_etudiant = $pdo->prepare($query_etudiant);
                $stmt_etudiant->execute(
                    [
                        'nom' => $nom_etudiant,
                        'prenom' => $prenom_etudiant,
                        'naissance' => $naissance_etudiant,
                        'lieu_naissance' => $lieu_naissance_etudiant,
                        'num_piece' => $num_piece_etudiant,
                        'email' => $email_etudiant,
                        'tel' => $tel_etudiant,
                        'nationalite' => $nationalite_etudiant,
                        'adresse' => $adresse_etudiant,
                        'civilite' => $id_civilite,
                        'ville' => $id_ville,
                        'situation' => $id_situation,
                        'responsable' => $id_responsable,
                        'photo' => $fileDirnames['photo'],
                        'carte' => $fileDirnames['piece_scan'],
                        'acte_naissance' => $fileDirnames['acte_naissance'],
                        'mot_de_passe' => $hashedPassword,
                    ]
                );

                $id_etudiant = $pdo->lastInsertId();

                $derniere_ecole = $_POST["etablissement_precedent"];
                $annee_bac = $_POST["annee_bac"];
                $moyenne_bac = $_POST["moyenne"];
                $id_baccalaureat = $_POST["type_bac"];
                $id_mention = $_POST["mention"];
                $query_parcours_bac = "INSERT INTO parcours_baccalaureat (derniere_ecole_parcours_baccalaureat, annee_bac_parcours_baccalaureat, moyenne_bac_parcours_baccalaureat, id_baccalaureat, id_mention, id_etudiant, releve_bac_parcours_baccalaureat) VALUES (:dernier_ets, :annee, :moyenne, :bac, :mention, :etudiant, :releve)";
                $stmt_parcours_bac = $pdo->prepare($query_parcours_bac);
                $stmt_parcours_bac->execute(
                    [
                        'dernier_ets' => $derniere_ecole,
                        'annee' => $annee_bac,
                        'moyenne' => $moyenne_bac,
                        'bac' => $id_baccalaureat,
                        'mention' => $id_mention,
                        'etudiant' => $id_etudiant,
                        'releve' => $fileDirnames['releve_bac']
                    ]
                );

                $id_parcours_bac = $pdo->lastInsertId();

                $id_niveau = $_POST["niveau"];
                $id_filiere = $_POST["filiere"];
                $annee_academique = $_POST["annee_academique"];
                $options = $_POST["options"] ?? [];
                $logement = in_array('logement', $options) ? 1 : 0;
                $restauration = in_array('restauration', $options) ? 1 : 0;
                $transport = in_array('transport', $options) ? 1 : 0;
                $bourse = in_array('bourse', $options) ? 1 : 0;
                $query_parcours_campus = "INSERT INTO parcours_universitaire (residence_parcours_universitaire, restaurant_parcours_universitaire, transport_parcours_universitaire, demande_bourse_parcours_universitaire, annee_academique_parcours_universitaire, id_niveau_entree, id_filiere, id_etudiant) VALUES (:residence, :restaurant, :transport, :bourse, :annee, :niveau, :filiere, :etudiant)";
                $stmt_parcours_campus = $pdo->prepare($query_parcours_campus);
                $stmt_parcours_campus->execute(
                    [
                        'residence' => $logement,
                        'restaurant' => $restauration,
                        'transport' => $transport,
                        'bourse' => $bourse,
                        'annee' => $annee_academique,
                        'niveau' => $id_niveau,
                        'filiere' => $id_filiere,
                        'etudiant' => $id_etudiant
                    ]
                );

                $id_parcours_campus = $pdo->lastInsertId();

                $pdo->commit();

                // La confirmation n'est affichée qu'après la validation des écritures en base.
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Votre demande d’inscription a bien été enregistrée.'
                ];
                header('Location: /confirmation.php');
                exit();
            } catch (Throwable $exception) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                foreach ($fileDirnames as $value) {
                    if (is_file($value)) {
                        unlink($value);
                    }
                }

                error_log($exception->getMessage());
                $_SESSION['flash'] = [
                    'type' => 'error',
                    'message' => 'Une erreur est survenue pendant l’enregistrement. Veuillez réessayer.'
                ];
                header('Location: /inscription.php');
                exit();
            }
        }
    }
}
