<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrincipalProfileResource\Pages;
use App\Models\PrincipalProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PrincipalProfileResource extends Resource
{
    protected static ?string $model = PrincipalProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?string $navigationLabel = 'Principal Profile';

    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Principal Details')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->placeholder('e.g., Prof. John Doe'),
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->placeholder('e.g., Principal, LGIHE'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Photo')
                    ->schema([
                        Forms\Components\FileUpload::make('photo')
                            ->disk('public')
                            ->label('Principal Photo')
                            ->image()
                            ->imageEditor()
                            ->directory('principal')
                            ->helperText('Upload a professional portrait photo.'),
                    ]),

                Forms\Components\Section::make('Bio')
                    ->schema([
                        Forms\Components\RichEditor::make('bio')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'link',
                                'blockquote',
                                'undo',
                                'redo',
                            ])
                            ->helperText('Background, qualifications, and career history of the principal.'),
                    ]),

                Forms\Components\Section::make('Message from the Principal')
                    ->schema([
                        Forms\Components\RichEditor::make('message')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'link',
                                'blockquote',
                                'undo',
                                'redo',
                            ])
                            ->helperText('The principal\'s personal message displayed on the website.'),
                    ]),

                Forms\Components\Hidden::make('updated_by')
                    ->default(auth()->id()),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('updater.name')
                    ->label('Last Updated By')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->paginated(false);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrincipalProfile::route('/'),
            'create' => Pages\CreatePrincipalProfile::route('/create'),
            'edit' => Pages\EditPrincipalProfile::route('/{record}/edit'),
        ];
    }

    public static function canViewAny(): bool
    {
        return auth()->user()->can('view_principal_profile');
    }

    public static function canCreate(): bool
    {
        // Only allow creating if no record exists yet
        return auth()->user()->can('create_principal_profile')
            && PrincipalProfile::count() === 0;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()->can('update_principal_profile');
    }

    public static function canDelete($record): bool
    {
        return false;
    }
}
