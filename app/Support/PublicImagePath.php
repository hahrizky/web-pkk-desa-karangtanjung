<?php

namespace App\Support;

class PublicImagePath
{
    private static function basePublicDirectory(): string
    {
        $cpanelPublicHtml = dirname(base_path()).DIRECTORY_SEPARATOR.'public_html';

        if (! app()->runningInConsole() && isset($_SERVER['SCRIPT_FILENAME'])) {
            $scriptDir = dirname((string) $_SERVER['SCRIPT_FILENAME']);
            if (basename($scriptDir) === 'public_html' && is_dir($cpanelPublicHtml)) {
                return $cpanelPublicHtml;
            }

            return public_path();
        }

        if (app()->environment('production') && is_dir($cpanelPublicHtml)) {
            return $cpanelPublicHtml;
        }

        return public_path();
    }

    public static function directory(string $subdirectory = ''): string
    {
        $path = self::basePublicDirectory().DIRECTORY_SEPARATOR.'images';

        return $subdirectory === ''
            ? $path
            : $path.DIRECTORY_SEPARATOR.trim($subdirectory, '/\\');
    }

    public static function file(string $relativePath): string
    {
        return self::basePublicDirectory().DIRECTORY_SEPARATOR
            .str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($relativePath, '/\\'));
    }
}
