<?php

namespace App\Services;

use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Illuminate\Support\Facades\Storage;

class GoogleDriveService
{
    private $client;

    private $service;

    private $folderId;

    private $isConfigured;

    public function __construct()
    {
        $this->isConfigured = $this->checkConfiguration();

        if (! $this->isConfigured) {
            return;
        }

        try {
            $this->client = new Client;
            $this->client->setClientId(config('services.google.client_id'));
            $this->client->setClientSecret(config('services.google.client_secret'));
            $this->client->setScopes([
                Drive::DRIVE_FILE,
                Drive::DRIVE_METADATA,
            ]);
            $this->client->setAccessType('offline');

            $accessToken = [
                'refresh_token' => config('services.google.refresh_token'),
            ];

            if (! empty(config('services.google.access_token'))) {
                $accessToken['access_token'] = config('services.google.access_token');
            }

            $this->client->setAccessToken($accessToken);

            if ($this->client->isAccessTokenExpired()) {
                $refreshResult = $this->client->fetchAccessTokenWithRefreshToken();
                if (isset($refreshResult['error'])) {
                    logger()->error('Google Drive refresh token error', ['error' => $refreshResult]);
                    $this->isConfigured = false;
                }
            }

            if ($this->isConfigured) {
                $this->service = new Drive($this->client);
                $this->folderId = $this->resolveFolderId(config('services.google.folder_id'));

                if (! $this->folderId) {
                    logger()->error('Google Drive folder resolution failed', ['folder' => config('services.google.folder_id')]);
                    $this->isConfigured = false;
                }
            }
        } catch (\Exception $e) {
            logger()->error('Google Drive initialization failed', ['message' => $e->getMessage()]);
            $this->isConfigured = false;
        }
    }

    private function checkConfiguration(): bool
    {
        return ! empty(config('services.google.client_id'))
            && ! empty(config('services.google.client_secret'))
            && ! empty(config('services.google.refresh_token'))
            && ! empty(config('services.google.folder_id'));
    }

    public function isConfigured(): bool
    {
        return $this->isConfigured;
    }

    private function resolveFolderId(string $folderValue): ?string
    {
        if (empty($folderValue)) {
            return null;
        }

        // Try treating the value as a folder ID first when it looks like one.
        if (preg_match('/^[a-zA-Z0-9_-]{25,}$/', $folderValue)) {
            try {
                $folder = $this->service->files->get($folderValue, [
                    'fields' => 'id',
                    'supportsAllDrives' => true,
                ]);
                return $folder->getId();
            } catch (\Exception $e) {
                // Continue and treat it as a folder name if ID lookup fails.
            }
        }

        $safeName = str_replace("'", "\\'", $folderValue);
        $query = "mimeType='application/vnd.google-apps.folder' and name='{$safeName}' and trashed=false";

        $response = $this->service->files->listFiles([
            'q' => $query,
            'spaces' => 'drive',
            'fields' => 'files(id,name)',
            'supportsAllDrives' => true,
        ]);

        if (! empty($response->getFiles())) {
            return $response->getFiles()[0]->getId();
        }

        try {
            $folder = new DriveFile();
            $folder->setName($folderValue);
            $folder->setMimeType('application/vnd.google-apps.folder');

            $created = $this->service->files->create($folder, [
                'fields' => 'id',
                'supportsAllDrives' => true,
            ]);

            return $created->getId();
        } catch (\Exception $e) {
            logger()->error('Google Drive folder create failed', ['folder' => $folderValue, 'error' => $e->getMessage()]);
            return null;
        }
    }

    public function upload($file): array
    {
        if (! $this->isConfigured) {
            return [
                'success' => false,
                'error' => 'Integración incompleta. Contacte a su desarrollador para configurar Google Drive.',
                'local_only' => true,
            ];
        }

        try {
            if ($this->client->isAccessTokenExpired()) {
                $refreshResult = $this->client->fetchAccessTokenWithRefreshToken();
                if (isset($refreshResult['error'])) {
                    return [
                        'success' => false,
                        'error' => 'Invalid Google Drive credentials: '.json_encode($refreshResult),
                        'local_only' => true,
                    ];
                }
            }

            $fileName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            $tempPath = $file->store('temp', 'local');
            $fullPath = Storage::disk('local')->path($tempPath);

            $driveFile = new DriveFile;
            $driveFile->setName($fileName);
            $driveFile->setParents([$this->folderId]);

            $result = $this->service->files->create(
                $driveFile,
                [
                    'data' => file_get_contents($fullPath),
                    'mimeType' => $mimeType,
                    'uploadType' => 'media',
                    'fields' => 'id,webViewLink',
                    'supportsAllDrives' => true,
                ]
            );

            $permission = new Permission;
            $permission->setType('anyone');
            $permission->setRole('reader');
            $this->service->permissions->create($result->getId(), $permission);

            unlink($fullPath);
            Storage::disk('local')->delete($tempPath);

            return [
                'success' => true,
                'file_id' => $result->getId(),
                'web_view_link' => $result->getWebViewLink(),
                'file_name' => $fileName,
                'file_type' => $mimeType,
                'file_size' => $fileSize,
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Error al subir a Google Drive: '.$e->getMessage(),
                'local_only' => true,
            ];
        }
    }

    public function delete($fileId): bool
    {
        if (! $this->isConfigured) {
            return false;
        }

        try {
            $this->service->files->delete($fileId);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
