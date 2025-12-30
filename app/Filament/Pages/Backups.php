<?php

namespace App\Filament\Pages;

use ShuvroRoy\FilamentSpatieLaravelBackup\Pages\Backups as BaseBackups;

class Backups extends BaseBackups
{
    public function getHeading(): string
    {
        return 'Application Backups';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Settings';
    }

    public static function canAccess(): bool
    {
        return true;
    }

    public static function canDownloadBackup(): bool
    {
        return true;
    }

    public static function canDeleteBackup(): bool
    {
        return true;
    }

    public static function canCreateBackup(): bool
    {
        return true;
    }
}
