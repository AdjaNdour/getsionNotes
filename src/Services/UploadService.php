<?php

namespace App\Services;

class UploadService
{
  
    public static function uploadFichier(array $fichier, ?string $dossier = null, array $extensionsAutorisees = []): ?string
    {
        if (!isset($fichier['tmp_name']) || !isset($fichier['error']) || $fichier['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($dossier === null) {
            $dossier = PATHBASE . '/public/uploads';
        }

        if (!is_dir($dossier)) {
            mkdir($dossier, 0777, true);
        }

        $originalName = $fichier['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!empty($extensionsAutorisees) && !in_array($extension, $extensionsAutorisees)) {
            return null;
        }

        $safeName = preg_replace('/[^a-zA-Z0-9_-]/', '_', pathinfo($originalName, PATHINFO_FILENAME));
        $nomFichier = time() . '_' . uniqid() . '_' . $safeName . ($extension ? '.' . $extension : '');
        $chemin = rtrim($dossier, '/') . '/' . $nomFichier;

        if (!move_uploaded_file($fichier['tmp_name'], $chemin)) {
            return null;
        }

        $webRoute = defined('WEB_ROUTE') ? WEB_ROUTE : '';
        return rtrim($webRoute, '/') . '/uploads/' . $nomFichier;
    }

    
    public static function uploadMultiple(array $fichiers, ?string $dossier = null, array $extensionsAutorisees = []): array
    {
        $chemins = [];

        if (!isset($fichiers['name'])) {
            return $chemins;
        }

        if (!is_array($fichiers['name'])) {
            $uploaded = self::uploadFichier($fichiers, $dossier, $extensionsAutorisees);
            if ($uploaded !== null) {
                $chemins[] = $uploaded;
            }
            return $chemins;
        }

        $count = count($fichiers['name']);
        for ($i = 0; $i < $count; $i++) {
            if (isset($fichiers['error'][$i]) && $fichiers['error'][$i] === UPLOAD_ERR_OK) {
                $singleFile = [
                    'name' => $fichiers['name'][$i],
                    'type' => $fichiers['type'][$i] ?? '',
                    'tmp_name' => $fichiers['tmp_name'][$i],
                    'error' => $fichiers['error'][$i],
                    'size' => $fichiers['size'][$i] ?? 0,
                ];
                $uploaded = self::uploadFichier($singleFile, $dossier, $extensionsAutorisees);
                if ($uploaded !== null) {
                    $chemins[] = $uploaded;
                }
            }
        }

        return $chemins;
    }
}