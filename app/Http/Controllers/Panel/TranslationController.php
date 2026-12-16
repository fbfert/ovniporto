<?php

namespace App\Http\Controllers\Panel;

use App\Application\Localization\UseCases\ManageTranslations;
use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\TranslatableSubject;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

/** /painel/traducoes (admin, content area): Spanish and English versions of the editable texts. */
class TranslationController extends Controller
{
    public function index(ManageTranslations $translations): Response
    {
        return Inertia::render('Panel/Content/Translations', ['records' => $translations->page()]);
    }

    public function update(Request $request, ManageTranslations $translations, string $subject, int $id): RedirectResponse
    {
        $kind = TranslatableSubject::tryFrom($subject);
        abort_if($kind === null, 404);
        $data = $request->validate([
            'field' => ['required', 'string', Rule::in($kind->fields())],
            'locale' => ['required', Rule::in([SiteLocale::Es->value, SiteLocale::En->value])],
            'value' => ['nullable', 'string', 'max:60000'],
        ]);

        try {
            $translations->save((int) $request->user()?->getAuthIdentifier(), $kind, $id, $data['field'], SiteLocale::from($data['locale']), (string) ($data['value'] ?? ''));
        } catch (InvalidArgumentException) {
            abort(404);
        }

        return back()->with('toast', 'Tradução salva.');
    }
}
