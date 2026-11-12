<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use App\Models\CustomPage;
use Filament\Forms\Components\RichEditor\RichContentRenderer;
use Illuminate\Http\Request;

class CustomPageController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $page = CustomPage::where('slug', $slug)->firstOrFail();

        abort_unless($page->status === 'published' || $request->user()?->isAdmin(), 404);

        return view('Frontend.Pages.custom', [
            'page' => $page,
            'pageHtml' => RichContentRenderer::make((string) $page->content)->fileAttachmentsDisk('public')->toHtml(),
            'bodyClass' => '',
        ]);
    }
}
