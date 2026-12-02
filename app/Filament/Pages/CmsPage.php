<?php

namespace App\Filament\Pages;

use App\Cms\Cms;
use App\Cms\Pages\GlobalPage;
use App\Support\DemoMode;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Generic admin editor for any page registered in App\Cms\Cms::PAGES.
 * Subclasses only declare which CMS page they edit.
 */
abstract class CmsPage extends Page
{
    public ?array $data = [];

    protected static string $cmsPage;

    protected static string|\UnitEnum|null $navigationGroup = 'Content';

    /** Settings tabs only administrators can see or change (email, tracking, WHMCS...). */
    protected const ADMIN_ONLY = ['global' => ['email', 'tracking', 'whmcs', 'contact_form']];

    public static function canAccess(): bool
    {
        return auth()->user()?->canManage('content') ?? false;
    }

    /** Sections the current user is allowed to edit. */
    protected static function sections(): array
    {
        $all = Cms::definition(static::$cmsPage)['sections'];
        if (! auth()->user()?->isAdmin()) {
            foreach (self::ADMIN_ONLY[static::$cmsPage] ?? [] as $key) {
                unset($all[$key]);
            }
        }

        return $all;
    }

    public function getTitle(): string
    {
        return Cms::definition(static::$cmsPage)['label'];
    }

    public static function getNavigationLabel(): string
    {
        return Cms::definition(static::$cmsPage)['label'];
    }

    public function mount(): void
    {
        $state = [];
        foreach (array_keys(static::sections()) as $key) {
            $state[$key] = Cms::section(static::$cmsPage, $key);
            foreach (Cms::dataFields(Cms::definition(static::$cmsPage)['sections'][$key]['fields']) as $f) {
                if ($f['type'] === 'password') {
                    $state[$key][$f['name']] = '';
                }
            }
        }
        $this->form->fill($state);
    }

    public function defaultForm(Schema $schema): Schema
    {
        return $schema->statePath('data');
    }

    public function form(Schema $schema): Schema
    {
        $tabs = [];
        foreach (static::sections() as $key => $section) {
            $tabs[] = Tab::make($section['label'])
                ->key($key)
                ->statePath($key)
                ->schema(array_merge(
                    filled($section['description'] ?? '')
                        ? [Placeholder::make('desc_'.$key)->hiddenLabel()->content($section['description'])]
                        : [],
                    self::components($section['fields'])
                ));
        }

        return $schema->components([
            Tabs::make('sections')->tabs($tabs)->persistTabInQueryString()->columnSpanFull(),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save changes')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky()->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        if (DemoMode::active()) {
            DemoMode::notify();

            return;
        }

        $state = $this->form->getState();

        foreach (static::sections() as $key => $section) {
            Cms::save(static::$cmsPage, $key, self::prepare($section['fields'], $state[$key] ?? [], Cms::section(static::$cmsPage, $key)));
        }

        // Reload the saved values so image previews update and finished uploads are cleared.
        $this->mount();

        Notification::make()->title('Saved')->body('Your changes are live on the website.')->success()->send();
    }

    /** Turn field definitions into Filament components. */
    protected static function components(array $fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            if (($f['type'] ?? '') === 'heading') {
                $out[] = Placeholder::make('h_'.md5($f['title']))->hiddenLabel()
                    ->content(new HtmlString('<div style="font-size:1.35rem;font-weight:800;letter-spacing:-.01em">'.e($f['title']).'</div>'));

                continue;
            }
            if (($f['type'] ?? '') === 'section') {
                $out[] = Section::make($f['title'])
                    ->description($f['description'] ?? null)
                    ->columns($f['columns'] ?? 1)
                    ->schema(self::components($f['fields']))
                    ->extraAttributes(['class' => 'cms-block']);

                continue;
            }
            if (($f['type'] ?? '') === 'tabs') {
                $out[] = Tabs::make('tabs_'.md5(json_encode(array_column($f['tabs'], 'label'))))
                    ->tabs(array_map(
                        fn ($t) => Tab::make($t['label'])->schema(self::components($t['fields'])),
                        $f['tabs']
                    ))
                    ->columnSpanFull();

                continue;
            }

            $name = $f['name'];
            $label = $f['label'];

            $component = match ($f['type']) {
                'text', 'url' => TextInput::make($name)->label($label)
                    ->when(! empty($f['regex']), fn ($c) => $c->regex($f['regex'])->validationMessages(['regex' => 'This does not look like a valid ID.'])),
                'textarea' => Textarea::make($name)->label($label)->rows($f['rows'] ?? 3)
                    ->when(! empty($f['mono']), fn ($c) => $c->extraInputAttributes(['style' => 'font-family:ui-monospace,monospace;font-size:13px', 'spellcheck' => 'false'])),
                'password' => TextInput::make($name)->label($label)->password()->revealable()->autocomplete('new-password'),
                'hidden' => Hidden::make($name),
                'toggle' => Toggle::make($name)->label($label),
                'select' => Select::make($name)->label($label)->options($f['options'])->native(false),
                'image' => self::imageField($name, $label),
                'repeater' => Repeater::make($name)
                    ->label($label)
                    ->schema(self::components($f['fields']))
                    ->columns($f['columns'] ?? 1)
                    ->addActionLabel($f['add'] ?? null)
                    ->collapsible()
                    ->collapsed($f['collapsed'] ?? count($f['default'] ?? []) > 3)
                    ->cloneable()
                    ->reorderable()
                    ->reorderableWithButtons()
                    ->itemLabel(fn (array $state): ?string => self::itemLabel($state))
                    ->maxItems($f['max'] ?? null)
                    ->columnSpanFull(),
            };

            if (! empty($f['help']) && method_exists($component, 'helperText')) {
                $component->helperText($f['help']);
            }

            $out[] = $component;
        }

        return $out;
    }

    /**
     * Image = hidden "current path" (bundled asset or earlier upload) + optional new upload.
     * The upload wins on save; leaving it empty keeps the current image.
     */
    protected static function imageField(string $name, string $label)
    {
        return Section::make($label)
            ->compact()
            ->schema([
                Hidden::make($name),
                Placeholder::make("{$name}_preview")
                    ->hiddenLabel()
                    ->content(fn (Get $get): HtmlString => new HtmlString(
                        $get($name)
                            ? '<img src="'.e(Cms::image($get($name))).'" style="max-height:70px;max-width:220px;background:#eee;border-radius:6px;padding:4px">'
                            : '<em>No image</em>'
                    )),
                FileUpload::make("{$name}__upload")
                    ->label('Upload new image')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                    ->maxSize(4096)
                    ->disk('public')
                    ->directory('cms')
                    ->visibility('public')
                    ->dehydrated(true),
            ]);
    }

    protected static function itemLabel(array $state): ?string
    {
        foreach (['title', 'name', 'label', 'text', 'quote', 'author'] as $k) {
            if (! empty($state[$k]) && is_string($state[$k])) {
                return Str::limit(strip_tags($state[$k]), 60);
            }
        }
        // social links: show the platform name
        if (is_string($state['icon'] ?? null) && isset(GlobalPage::SOCIAL_PLATFORMS[$state['icon']])) {
            return GlobalPage::SOCIAL_PLATFORMS[$state['icon']].(filled($state['url'] ?? null) ? ' – '.Str::limit((string) $state['url'], 50) : '');
        }

        return null;
    }

    /** Merge uploads into their image fields and strip helper keys before saving. */
    protected static function prepare(array $fields, array $values, array $existing = []): array
    {
        $clean = [];
        foreach (Cms::dataFields($fields) as $f) {
            $name = $f['name'];
            $value = $values[$name] ?? ($f['default'] ?? null);

            if ($f['type'] === 'password') {
                // encrypt a newly typed password, otherwise keep the one already stored
                $value = filled($values[$name] ?? null)
                    ? Crypt::encryptString($values[$name])
                    : ($existing[$name] ?? '');
            } elseif ($f['type'] === 'image') {
                $upload = $values["{$name}__upload"] ?? null;
                $upload = is_array($upload) ? (reset($upload) ?: null) : $upload;
                $value = $upload ?: ($values[$name] ?? $f['default'] ?? '');
            } elseif ($f['type'] === 'repeater') {
                $value = array_values(array_map(
                    fn ($item) => self::prepare($f['fields'], (array) $item),
                    (array) ($values[$name] ?? [])
                ));
            }

            $clean[$name] = $value;
        }

        return $clean;
    }
}
