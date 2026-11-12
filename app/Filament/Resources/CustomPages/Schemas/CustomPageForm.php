<?php

namespace App\Filament\Resources\CustomPages\Schemas;

use App\Models\CustomPage;
use Closure;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CustomPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page')->schema([
                TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get) => filled($get('slug')) ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(120)->alphaDash()
                    ->unique(CustomPage::class, 'slug', ignoreRecord: true)
                    ->rules([fn (): Closure => function (string $attribute, $value, Closure $fail) {
                        if (in_array(Str::slug((string) $value), CustomPage::reservedSlugs(), true)) {
                            $fail('This address is used by the site already. Choose another one.');
                        }
                    }])
                    ->helperText('The address of the page: yoursite.com/your-slug'),
                TextInput::make('subtitle')->maxLength(255)->helperText('Shown under the page title in the banner.'),
                RichEditor::make('content')->columnSpanFull()->required()
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('pages')->fileAttachmentsVisibility('public'),
            ])->columnSpan(2),

            Grid::make(1)->schema([
                Section::make('Publish')->schema([
                    Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required()->native(false),
                    Toggle::make('show_in_menu')->label('Show in the Pages menu'),
                    TextInput::make('menu_order')->numeric()->default(0)->minValue(0)->helperText('Lower numbers appear first.'),
                ]),
                Section::make('SEO')->collapsed()->schema([
                    TextInput::make('meta_title')->maxLength(255),
                    Textarea::make('meta_description')->rows(2)->maxLength(300),
                ]),
            ])->columnSpan(1),
        ])->columns(3);
    }
}
