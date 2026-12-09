<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Akun Staf';
    protected static ?string $modelLabel = 'akun staf';
    protected static ?string $pluralModelLabel = 'akun staf';
    protected static ?int $navigationSort = 2;

    public static function peran(): array
    {
        return config('kreato.peran');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')
                ->label('Nama')
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            TextInput::make('id_login')
                ->label('ID login')
                ->placeholder('Otomatis, mis. KSR002')
                ->helperText('Bisa dipakai untuk login selain email. Kosongkan agar dibuat otomatis.')
                ->maxLength(30)
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->dehydrateStateUsing(fn (?string $state) => filled($state) ? strtoupper(trim($state)) : null),

            Select::make('user_group')
                ->label('Peran')
                ->options(self::peran())
                ->default('kasir')
                ->required()
                ->native(false)
                // Cegah admin menurunkan perannya sendiri lalu terkunci dari panel
                ->disabled(fn (?User $record) => $record?->is(auth()->user()))
                ->helperText('Admin mengatur semuanya di panel ini. Kasir hanya bisa membuka halaman kasir: input pesanan, proses pesanan, dan pembayaran.'),

            TextInput::make('password')
                ->label('Password')
                ->password()
                ->revealable()
                ->minLength(8)
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state))
                ->helperText(fn (string $operation) => $operation === 'edit'
                    ? 'Kosongkan jika password tidak diganti.'
                    : 'Minimal 8 karakter.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('id_login')
                    ->label('ID login')
                    ->weight('bold')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('user_group')
                    ->label('Peran')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => self::peran()[$state] ?? ucfirst((string) $state))
                    ->color(fn (?string $state) => $state === 'kasir' ? 'gray' : 'primary'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_group')
                    ->label('Peran')
                    ->options(self::peran()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->hidden(fn (User $record) => $record->is(auth()->user())),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageUsers::route('/'),
        ];
    }
}
