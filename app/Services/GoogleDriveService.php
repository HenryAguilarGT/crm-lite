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

        if ($this->isConfigured) {
            $this->client = new Client;
            $this->client->setClientId(config('services.google.client_id'));
            $this->client->setClientSecret(config('services.google.client_secret'));

            $accessToken = [
                'access_token' => config('services.google.access_token'),
                'refresh_token' => config('services.google.refresh_token'),
                'expires_in' => 3600,
                'created' => time(),
            ];
            $this->client->setAccessToken($accessToken);

            if ($this->client->isAccessTokenExpired()) {
                $this->client->fetchAccessTokenWithRefreshToken();
            }

            $this->service = new Drive($this->client);
            $this->folderId = config('services.google.folder_id');
        }
    }

    private function checkConfiguration(): bool
    {
        return ! empty(config('services.google.client_id'))
            && ! empty(config('services.google.client_secret'))
            && ! empty(config('services.google.access_token'))
            && ! empty(config('services.google.folder_id'));
    }

    public function isConfigured(): bool
    {
        return $this->isConfigured;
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
                $this->client->fetchAccessTokenWithRefreshToken();
            }

            $fileName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();

            $tempPath = $file->store('temp');
            $fullPath = storage_path('app/'.$tempPath);

            $driveFile = new DriveFile;
            $driveFile->setName($fileName);
            $driveFile->setParents([$this->folderId]);

            $result = $this->service->files->create(
                $driveFile,
                [
                    'data' => file_get_contents($fullPath),
                    'mimeType' => $mimeType,
                    'uploadType' => 'media',
                ]
            );

            $permission = new Permission;
            $permission->setType('anyone');
            $permission->setRole('reader');
            $this->service->permissions->create($result->getId(), $permission);

            unlink($fullPath);
            Storage::delete($tempPath);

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
