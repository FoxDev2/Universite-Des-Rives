<?php

namespace App\Validation;

final class RegistrationValidator
{
    public static function sanitizeInput(array $data): array
    {
        $fields = [
            'civilite',
            'nom',
            'prenom',
            'lieu_naissance',
            'nationalite',
            'situation_familiale',
            'piece_identite',
            'email',
            'telephone',
            'adresse',
            'code_postal',
            'ville',
            'pays',
            'type_bac',
            'annee_bac',
            'etablissement_precedent',
            'moyenne',
            'mention',
            'faculte',
            'filiere',
            'niveau',
            'annee_academique',
        ];

        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = trim($data[$field]);
                $data[$field] = stripslashes($data[$field]);
                $data[$field] = htmlspecialchars($data[$field]);
            }
        }

        return $data;
    }

    public static function validateData(array $data): array
    {
        $errors = [];
        $requiredFields = [
            'civilite' => 'Civilité',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'date_naissance' => 'Date de naissance',
            'lieu_naissance' => 'Lieu de naissance',
            'nationalite' => 'Nationalité',
            'situation_familiale' => 'Situation familiale',
            'piece_identite' => 'Numéro de pièce d’identité',
            'email' => 'Adresse e-mail',
            'telephone' => 'Numéro de téléphone',
            'adresse' => 'Adresse',
            'code_postal' => 'Code postal',
            'ville' => 'Ville',
            'pays' => 'Pays',
            'type_bac' => 'Type de baccalauréat',
            'annee_bac' => 'Année d\'obtention du baccalauréat',
            'etablissement_precedent' => 'Établissement précédent',
            'moyenne' => 'Moyenne',
            'mention' => 'Mention',
            'faculte' => 'Faculté',
            'filiere' => 'Filière',
            'niveau' => 'Niveau',
            'annee_academique' => 'Année académique',
        ];

        foreach ($requiredFields as $field => $label) {
            if (empty($data[$field])) {
                $errors[$field] = "$label est requis(e).";
            }
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresse e-mail invalide.';
        }
        if (!empty($data['telephone']) && strlen($data['telephone']) > 8) {
            $errors['telephone'] = '8 caractères maximum pour numéro de téléphone.';
        }

        return $errors;
    }

    public static function validateFiles(array $files): array
    {
        $filesErrors = [];
        $requiredFields = [
            'photo' => 'Photo d\'identité',
            'releve_bac' => 'Relevé du Bac',
            'piece_scan' => 'Pièce d\'identité',
            'acte_naissance' => 'Acte de naissance',
        ];
        $maxSize = 2 * 1024 * 1024;
        $allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
        $pdfOnly = ['releve_bac', 'piece_scan'];
        $pdfOrPicture = ['photo', 'acte_naissance'];

        foreach ($requiredFields as $field => $label) {
            if (!isset($files[$field]) || !is_array($files[$field])) {
                $filesErrors[$field] = "$label est requis(e).";
                continue;
            }

            $file = $files[$field];
            $uploadError = $file['error'] ?? UPLOAD_ERR_NO_FILE;
            if ($uploadError === UPLOAD_ERR_NO_FILE) {
                $filesErrors[$field] = "$label est requis(e).";
                continue;
            }
            if ($uploadError !== UPLOAD_ERR_OK) {
                $filesErrors[$field] = "Le téléversement de $label a échoué.";
                continue;
            }
            if (($file['size'] ?? 0) > $maxSize) {
                $filesErrors[$field] = "Taille de $label trop élevée (2Mo maximum).";
                continue;
            }

            $extension = strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION));
            if (in_array($field, $pdfOnly, true) && $extension !== 'pdf') {
                $filesErrors[$field] = 'Format de fichier incorrect, veuillez charger un PDF.';
                continue;
            }

            if (in_array($field, $pdfOrPicture, true) && !in_array($extension, $allowedExtensions, true)) {
                $filesErrors[$field] = 'Format de fichier incorrect.';
            }
        }

        return $filesErrors;
    }
}
