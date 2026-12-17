<?php

use App\Domain\Localization\SiteLocale;
use App\Domain\Localization\TranslatableSubject;
use App\Http\Localization\LocalizedPaths;
use App\Infrastructure\Localization\SeedTranslationImporter;
use App\Mail\AccountDeletedMail;
use App\Mail\CollaboratorThanksMail;
use App\Mail\ConfirmWaitlistMail;
use App\Mail\InactivityNoticeMail;
use App\Mail\MemberDataExportMail;
use App\Mail\SightingApprovedMail;
use App\Mail\SightingChangesRequestedMail;
use App\Mail\SightingReceivedMail;
use App\Mail\SightingRejectedMail;
use App\Models\ContentBlock;
use App\Models\Faq;
use App\Models\Member;
use App\Models\PlaceSpace;
use App\Models\Product;
use App\Models\Sighting;
use App\Models\Translation;
use Illuminate\Support\Facades\Mail;
use Inertia\Testing\AssertableInertia as Assert;

/** Public pages without parameters, as their Portuguese paths. */
const LOCALIZED_PAGES = [
    '/', '/origem', '/origem/cachi', '/origem/relato', '/origem/atlas', '/faq', '/comunidade', '/postal',
    '/privacidade', '/termos', '/o-lugar', '/apoie', '/regiao', '/obra', '/loja', '/mapa',
];

beforeEach(fn () => config(['inertia.ssr.enabled' => false]));

it('serves every public page in Spanish and English, with its language and the other versions', function (string $locale) {
    foreach (LOCALIZED_PAGES as $page) {
        $path = LocalizedPaths::localize($page, SiteLocale::from($locale));
        expect($path)->toStartWith("/{$locale}");

        $this->get($path)
            ->assertOk()
            ->assertSee("<html lang=\"{$locale}\">", false)
            ->assertSee('hreflang="x-default"', false)
            ->assertInertia(fn (Assert $p) => $p
                ->where('locale', $locale)
                ->where('seo.alternates', fn ($alternates) => collect($alternates)->pluck('locale')->all() === ['pt-BR', 'es', 'en']));
    }
})->with(['es', 'en']);

it('keeps the Portuguese pages where they always were', function () {
    $this->get('/origem')->assertOk()->assertSee('<html lang="pt-BR">', false)
        ->assertInertia(fn (Assert $p) => $p->where('locale', 'pt-BR'));
    expect(route('origin', absolute: false))->toBe('/origem')
        ->and(route('es.origin', absolute: false))->toBe('/es/origen')
        ->and(route('en.origin', absolute: false))->toBe('/en/origin');
});

it('keeps the returns page and the panel in Portuguese, with no other versions', function () {
    $admin = Member::factory()->role('admin')->create();
    $this->actingAs($admin)->get('/es/origen');

    $this->get('/painel')->assertInertia(fn (Assert $p) => $p->where('locale', 'pt-BR'));
    $this->get('/devolucao')->assertInertia(fn (Assert $p) => $p->where('locale', 'pt-BR')->where('seo.alternates', []));
});

it('sends visitors who read in Spanish to the Spanish version of a redirect', function () {
    $this->get('/es/cuenta')->assertRedirect('/es/entrar');
    $this->get('/en/account')->assertRedirect('/en/sign-in');
    $this->get('/conta')->assertRedirect('/entrar');
});

it('answers form errors in the language of the page the visitor came from', function () {
    $this->get('/es/apoya');
    $this->from('/es/apoya')->post('/avise-me', ['email' => 'nao-e-email', 'consent' => '1'])
        ->assertSessionHasErrors(['email' => json_decode((string) file_get_contents(lang_path('es.json')), true)['Esse e-mail não parece certo.']]);

    $this->get('/apoie');
    $this->from('/apoie')->post('/avise-me', ['email' => 'nao-e-email', 'consent' => '1'])
        ->assertSessionHasErrors(['email' => 'Esse e-mail não parece certo.']);
});

it('shows editable content in the page language and falls back to Portuguese', function () {
    $faq = Faq::query()->create(['question' => 'O OVNIPORTO já existe?', 'answer' => 'Ainda não.', 'sort_order' => 0]);
    Translation::query()->create(['subject_type' => 'faq', 'subject_id' => $faq->id, 'field' => 'question', 'locale' => 'es', 'value' => '¿Ya existe el OVNIPORTO?', 'source_hash' => sha1('O OVNIPORTO já existe?')]);

    $this->get('/es/preguntas-frecuentes')->assertInertia(fn (Assert $p) => $p
        ->where('faqs.0.question', '¿Ya existe el OVNIPORTO?')
        ->where('faqs.0.answerHtml', fn ($html) => str_contains($html, 'Ainda não.')));
    $this->get('/faq')->assertInertia(fn (Assert $p) => $p->where('faqs.0.question', 'O OVNIPORTO já existe?'));
    expect($faq->fresh()->question)->toBe('O OVNIPORTO já existe?');
});

it('reads the origin dossier in each language and still finds each fact by its Portuguese key', function () {
    $this->get('/en/origin/atlas')->assertOk()
        ->assertInertia(fn (Assert $p) => $p->where('cases.0.category', fn ($category) => is_string($category) && $category !== ''));
    $this->get('/es/origen/cachi')->assertOk();
});

it('remembers the language of a member, and their e-mails follow it', function () {
    Mail::fake();
    $author = Member::factory()->create(['email' => 'ana@example.com']);
    $this->actingAs($author)->get('/en/origin');
    expect($author->fresh()->locale)->toBe('en');

    $sighting = Sighting::factory()->for($author)->create();
    $this->actingAs(Member::factory()->role('moderator')->create())->post("/painel/relatos/{$sighting->id}/aprovar");

    Mail::assertQueued(SightingApprovedMail::class, fn ($mail) => $mail->locale === 'en'
        && $mail->url === route('en.sightings.show', $sighting->id));
});

it('labels a sighting written in another language', function () {
    $sighting = Sighting::factory()->approved()->create(['locale' => 'es']);

    $this->get("/en/sightings/{$sighting->id}")->assertInertia(fn (Assert $p) => $p->where('sighting.locale', 'es'));
});

it('imports the bundled translations only for texts that still hold the translated Portuguese', function () {
    $file = tempnam(sys_get_temp_dir(), 'tr');
    file_put_contents($file, json_encode([
        ['subject' => 'content_block', 'key' => 'home_store', 'field' => 'value', 'source' => 'Adesivo na mão, pista no céu.', 'es' => 'Sticker en mano, pista en el cielo.', 'en' => 'Sticker in hand, strip in the sky.'],
        ['subject' => 'content_block', 'key' => 'home_place', 'field' => 'value', 'source' => 'Texto antigo.', 'es' => 'Texto viejo.', 'en' => 'Old text.'],
    ]));
    $store = ContentBlock::query()->updateOrCreate(['key' => 'home_store'], ['value' => 'Adesivo na mão, pista no céu.']);
    Translation::query()->whereIn('subject_id', [$store->id])->where('subject_type', 'content_block')->delete();
    $place = ContentBlock::query()->updateOrCreate(['key' => 'home_place'], ['value' => 'Texto que a equipe reescreveu.']);

    $importer = app(SeedTranslationImporter::class);
    expect($importer->import($file))->toBe(2)
        ->and($importer->import($file))->toBe(0)
        ->and(Translation::query()->where('subject_type', TranslatableSubject::ContentBlock->value)->whereIn('subject_id', [$store->id, $place->id])->pluck('subject_id')->unique()->values()->all())->toBe([$store->id]);
});

it('lets the admin translate editable texts and flags them when the Portuguese changes', function () {
    $admin = Member::factory()->role('admin')->create();
    $faq = Faq::query()->create(['question' => 'É de graça?', 'answer' => 'Sim.', 'sort_order' => 0]);

    $this->actingAs($admin)->put("/painel/traducoes/faq/{$faq->id}", ['field' => 'question', 'locale' => 'en', 'value' => 'Is it free?'])
        ->assertRedirect();
    $statusOf = fn () => collect($this->get('/painel/traducoes')->viewData('page')['props']['records'])
        ->first(fn (array $r) => $r['subject'] === 'faq' && $r['id'] === $faq->id)['fields'][0]['translations']['en']['status'];
    expect($statusOf())->toBe('current');

    $faq->update(['question' => 'É de graça mesmo?']);
    expect($statusOf())->toBe('outdated');

    $this->get('/en/faq')->assertInertia(fn (Assert $p) => $p->where('faqs.0.question', 'Is it free?'));
});

it('keeps the translations screen to the admin', function () {
    $this->actingAs(Member::factory()->role('moderator')->create())->get('/painel/traducoes')->assertForbidden();
    $this->actingAs(Member::factory()->role('admin')->create())
        ->put('/painel/traducoes/faq/999', ['field' => 'question', 'locale' => 'es', 'value' => 'x'])
        ->assertNotFound();
});

it('caches the home once per language, and a saved translation refreshes it', function () {
    $space = PlaceSpace::query()->orderBy('phase')->orderBy('sort_order')->firstOrFail();
    $nameIn = fn (string $path) => collect($this->get($path)->viewData('page')['props']['spaces'])->firstWhere('slug', $space->slug)['name'];

    expect($nameIn('/'))->toBe($space->name);
    $spanish = $nameIn('/es');
    expect($spanish)->not->toBe($space->name);

    $admin = Member::factory()->role('admin')->create();
    $this->actingAs($admin)->put("/painel/traducoes/place_space/{$space->id}", ['field' => 'name', 'locale' => 'es', 'value' => 'Pista nueva'])
        ->assertRedirect();
    expect($nameIn('/es'))->toBe('Pista nueva');
});

it('writes every member e-mail in the language of the member', function (string $locale) {
    $mails = [
        new AccountDeletedMail('Ana'),
        new CollaboratorThanksMail('Ana', 'https://example.test/sair'),
        new ConfirmWaitlistMail('https://example.test/ok', 'https://example.test/sair'),
        new InactivityNoticeMail('Ana', '1 de março', 'https://example.test/entrar'),
        new MemberDataExportMail('{}'),
        new SightingApprovedMail('Ana', 'https://example.test/r/1'),
        new SightingChangesRequestedMail('Ana', 'Mais detalhes', 'https://example.test/r/1'),
        new SightingReceivedMail('Ana'),
        new SightingRejectedMail('Ana', 'Fora do escopo'),
    ];

    foreach ($mails as $mail) {
        $portuguese = [$mail->envelope()->subject, $mail->render()];
        app()->setLocale(SiteLocale::from($locale)->laravel());
        $translated = [$mail->envelope()->subject, (clone $mail)->locale($locale)->render()];
        app()->setLocale(SiteLocale::default()->laravel());

        expect($translated[0])->not->toBe($portuguese[0], $mail::class.': subject')
            ->and($translated[1])->not->toBe($portuguese[1], $mail::class.': body');
    }
})->with(['es', 'en']);

it('translates the product label shown on the store card', function () {
    $product = Product::query()->create(['name' => 'Kit 5 adesivos', 'slug' => 'kit-teste', 'description' => 'Cinco adesivos.', 'short_description' => 'Kit', 'price_cents' => 3000, 'kind' => 'stock', 'production_days' => 0, 'weight_grams' => 50, 'is_active' => true, 'label' => 'ADESIVOS', 'sort_order' => 1]);
    Translation::query()->create(['subject_type' => 'product', 'subject_id' => $product->id, 'field' => 'label', 'locale' => 'en', 'value' => 'STICKERS', 'source_hash' => sha1('ADESIVOS')]);

    $this->get('/en/store')->assertInertia(fn (Assert $p) => $p->where('products', fn ($products) => collect($products)->firstWhere('slug', 'kit-teste')['label'] === 'STICKERS'));
    $this->get('/loja')->assertInertia(fn (Assert $p) => $p->where('products', fn ($products) => collect($products)->firstWhere('slug', 'kit-teste')['label'] === 'ADESIVOS'));
});
