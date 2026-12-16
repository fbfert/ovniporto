<?php

namespace App\Http\Controllers\Panel;

use App\Application\Localization\UseCases\ManageTranslations;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

/** /painel/conteudo: the way into each content screen. */
class ContentHubController extends Controller
{
    public function __invoke(ManageTranslations $translations): Response
    {
        return Inertia::render('Panel/Content/Hub', ['pendingTranslations' => $translations->pendingCount()]);
    }
}
