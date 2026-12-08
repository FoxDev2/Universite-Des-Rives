<?php

namespace App\Validation;

final class StudentLoginValidator
{
    public static function sanitizeInput(array $data): array
    {
        $fields = [
            'email',
        ];
        foreach ($fields as $field) {
            if (isset($data[$field])) {
                $data[$field] = trim($data[$field]);
                $data[$field] = stripcslashes($data[$field]);
                $data[$field] = htmlspecialchars($data[$field]);
            }
        }
        return $data;
    }

    public static function validateData(array $data): array 
    {
        $errors = [];
        $requiredFields = [
            'email' => 'Adresse E-mail',
            'password' => 'Mot de passe',
        ];
        foreach ($requiredFields as $field => $label) {
            if (empty($data[$field])) {
                $errors[$field] = "$label est requis(e).";
            }
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Adresse E-mail invalide.";
        }
        return $errors;
    }
}

