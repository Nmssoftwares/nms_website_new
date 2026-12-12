<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Shared image upload helpers for the admin controllers.
 */
trait HandlesUploads
{
    /**
     * @param array<string, array{?UploadedFile, string, string}> $uploads
     *        Model column => [file, storage directory, form field].
     */
    protected function saveWithUploads(Model $model, array $attributes, array $uploads): void
    {
        $connection = $model->getConnection();
        $newPaths = [];

        try {
            $connection->transaction(function () use ($connection, $model, $attributes, $uploads, &$newPaths) {
                $record = $model->exists ? $model->newQuery()->lockForUpdate()->findOrFail($model->getKey()) : $model;
                $oldPaths = [];

                foreach ($uploads as $column => [$file, $directory, $field]) {
                    if ($file) {
                        try {
                            $path = $file->store($directory, 'public');
                        } catch (\League\Flysystem\FilesystemException $exception) {
                            report($exception);
                            $path = false;
                        }

                        if ($path === false) {
                            throw ValidationException::withMessages([$field => 'The image could not be saved. Please try again.']);
                        }

                        $newPaths[] = $path;
                        $attributes[$column] = $path;
                    }

                    $oldPath = $record->getAttribute($column);
                    if (array_key_exists($column, $attributes) && $attributes[$column] !== $oldPath) {
                        $oldPaths[] = [$oldPath, $directory];
                    }
                }

                if (! $record->fill($attributes)->save()) {
                    throw new RuntimeException('The record could not be saved.');
                }

                $connection->afterCommit(function () use ($oldPaths) {
                    foreach ($oldPaths as [$path, $directory]) {
                        $this->deleteUpload($path, $directory);
                    }
                });
            });
        } catch (Throwable $exception) {
            foreach ($newPaths as $path) {
                $this->deleteUpload($path, dirname($path));
            }

            throw $exception;
        }
    }

    protected function deleteWithUpload(Model $model, string $column, string $directory): bool
    {
        $connection = $model->getConnection();

        return $connection->transaction(function () use ($connection, $model, $column, $directory) {
            $record = $model->newQuery()->lockForUpdate()->findOrFail($model->getKey());
            $path = $record->getAttribute($column);
            if (! $record->delete()) {
                return false;
            }

            $connection->afterCommit(fn () => $this->deleteUpload($path, $directory));

            return true;
        });
    }

    private function deleteUpload(?string $path, string $directory): void
    {
        if (! $path || ! str_starts_with($path, $directory.'/')) {
            return;
        }

        try {
            if (! Storage::disk('public')->delete($path)) {
                report(new RuntimeException('Could not delete upload: '.$path));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
