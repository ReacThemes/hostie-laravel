<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Models\Post;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PostForm
{
    /** Image upload that keeps the template's bundled image when nothing new is uploaded. */
    public static function image(string $name, string $label, string $dir): FileUpload
    {
        return FileUpload::make($name)
            ->label($label)
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
            ->maxSize(4096)
            ->disk('public')
            ->directory($dir)
            ->visibility('public')
            ->imageEditor()
            // bundled template images live in /public/assets, not in storage
            ->formatStateUsing(fn ($state) => str_starts_with((string) $state, 'assets/') ? null : $state)
            ->dehydrateStateUsing(fn ($state, ?Model $record) => filled($state) ? $state : $record?->getAttribute($name))
            ->helperText(fn (?Model $record) => $record && str_starts_with((string) $record->getAttribute($name), 'assets/')
                ? 'Currently using the template image: ' . basename($record->getAttribute($name)) . '. Upload to replace it.'
                : 'JPG, PNG, WebP or GIF, up to 4 MB.');
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Post')->schema([
                TextInput::make('title')->required()->maxLength(255)->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, $set, $get) => filled($get('slug')) ? null : $set('slug', Str::slug((string) $state))),
                TextInput::make('slug')->required()->maxLength(255)->alphaDash()
                    ->unique(Post::class, 'slug', ignoreRecord: true)
                    ->helperText('The address of the post: /blog/your-slug'),
                Textarea::make('excerpt')->rows(3)->maxLength(500)
                    ->helperText('Short summary shown on blog lists. Leave empty to use the first words of the content.'),
                RichEditor::make('content')->columnSpanFull()->required()
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('blog')->fileAttachmentsVisibility('public'),
            ])->columnSpan(2),

            Grid::make(1)->schema([
                Section::make('Publish')->schema([
                    Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required()->native(false),
                    DateTimePicker::make('published_at')->label('Publish date')->helperText('Future dates schedule the post.'),
                ]),
                Section::make('Organize')->schema([
                    TextInput::make('category')->maxLength(100)
                        ->datalist(fn () => Post::query()->whereNotNull('category')->distinct()->pluck('category')->all()),
                    TagsInput::make('tags'),
                    self::image('image', 'Featured image', 'blog'),
                ]),
                Section::make('Author')->collapsed()->schema([
                    TextInput::make('author_name')->maxLength(100),
                    TextInput::make('author_role')->maxLength(100),
                    self::image('author_image', 'Author photo', 'authors'),
                ]),
                Section::make('SEO')->collapsed()->schema([
                    TextInput::make('meta_title')->maxLength(255),
                    Textarea::make('meta_description')->rows(2)->maxLength(300),
                ]),
            ])->columnSpan(1),
        ])->columns(3);
    }
}
