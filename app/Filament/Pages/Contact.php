<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Contact extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact';

    protected static ?string $title = 'Contact';

    protected static ?int $navigationSort = 100;

    protected static string $view = 'filament.pages.contact';
}
