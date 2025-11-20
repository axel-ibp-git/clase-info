<?php

namespace App\Filament\Resources\Clientes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ClienteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nombre')
                    ->required(),
                    TextInput::make('telefono')
                    ->required(),
                    TextInput::make('estatus')
                    ->required(),

                
                TextInput::make('correo')
                    ->required(),
            ]);
    }
}
