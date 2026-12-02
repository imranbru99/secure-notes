<?php

namespace App\Filament\Desk\SecureNoteResource\Pages;

use App\Filament\Desk\SecureNoteResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = SecureNoteResource::class;
}
