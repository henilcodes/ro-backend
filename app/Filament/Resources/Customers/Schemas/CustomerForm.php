<?php

namespace App\Filament\Resources\Customers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer Details')->schema([
                    TextInput::make('name')->maxLength(255)->required(),
                    TextInput::make('email')->label('Email address')->email()->maxLength(255),
                    TextInput::make('phone')->tel()->maxValue(10)->minValue(10)->prefix('+91')
                        ->unique(ignoreRecord: true, modifyRuleUsing: fn($rule) => $rule->whereNull('deleted_at'))->label('Primary Phone')->required(),
                    TextInput::make('secondary_phone')->tel()->maxValue(10)->minValue(10)->prefix('+91')->placeholder('Not Enter if same as primary phone'),
                    Textarea::make('remark')->default(null)->maxLength(255)->columnSpanFull()->trim()->autosize()->helperText('Optional internal notes'),
                    ToggleButtons::make('status')->label('Active')->boolean()->inline()->default(true)->helperText('Inactive Customer or stop reminder of all order'),
                    // Fieldset::make('Preferences')->schema([
                    //     Toggle::make('email_notifications')->label('Email Notifications')->default(true),
                    //     Toggle::make('sms_notifications')->label('SMS Notifications')->default(true),
                    //     Toggle::make('whatsapp_notifications')->label('WhatsApp Notifications')->default(true),
                    // ])->statePath('preferences.0')->columns(1)->columnSpan(2),
                ])->columns(['default' => 1, 'md' => 4])->columnSpan(2),
            ]);
    }
}
