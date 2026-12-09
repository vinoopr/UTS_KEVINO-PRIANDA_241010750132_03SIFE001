<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Throwable;

class CatalogImages
{
    public static function save(Model $record, array $values, string $field = 'image'): void
    {
        $upload = $values[$field] ?? null;
        unset($values[$field]);
        $filename = null;
        if ($upload instanceof UploadedFile) {
            $basename = Str::uuid().'.'.$upload->extension();
            $upload->move(public_path('assets/images/uploads'), $basename);
            $filename = 'uploads/'.$basename;
            $values[$field] = $filename;
        }

        try {
            $previous = DB::transaction(function () use ($record, $values, $field) {
                if ($record->exists) {
                    $record = $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
                }
                $previous = $record->getAttribute($field);
                $record->fill($values)->save();
                return $previous;
            });
        } catch (Throwable $exception) {
            self::removeUpload($filename);
            throw $exception;
        }

        if ($filename) {
            self::removeUpload($previous);
        }
    }

    public static function delete(Model $record, string $field = 'image'): void
    {
        $filename = DB::transaction(function () use ($record, $field) {
            $record = $record->newQuery()->lockForUpdate()->findOrFail($record->getKey());
            $record->delete();
            return $record->getAttribute($field);
        });
        self::removeUpload($filename);
    }

    private static function removeUpload(?string $filename): void
    {
        if ($filename && preg_match('~^uploads/[0-9a-f-]{36}\.(jpe?g|png|webp)$~D', $filename)) {
            File::delete(public_path('assets/images/'.$filename));
        }
    }
}
