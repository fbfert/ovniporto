# Multilingual site (pt-BR, es, en): design

Date: 2026-12-16. Status: draft for approval.

## Intent

OVNIPORTO is written only in Brazilian Portuguese. We add **Spanish** and **English** so visitors
from abroad (Argentina, by the Cachi connection, and astrotourists in general) can read the site,
follow the origin story, read and send sightings, and join the community.

Claude writes every Spanish and English text (interface, origin dossier, the yellow car relato,
products, legal texts, editable blocks). There is no external translator and no machine translation
at runtime.

## Decisions taken with the owner

- Languages: pt-BR (default, unchanged), **neutral Spanish** ("tú"/"ustedes", no regionalisms,
  no voseo), **American English**. "OVNIPORTO" stays as is in every language.
- The store does **not** sell outside Brazil for now. Store showcase and product pages are
  translated, with a clear note that delivery is only in Brazil. Cart, checkout and order e-mails
  stay in Portuguese.
- Implementation approach: **one typed dictionary file per language** (approach 1 below).
- Editable content (panel) gets ES/EN versions, pre-filled by Claude, with a "translation outdated"
  flag when the Portuguese source changes afterwards.

## Goals

- Every public page readable in pt-BR, es and en, rendered by SSR in the chosen language.
- Language lives in the URL, so shared links open in the right language and search engines index
  each version.
- A missing string is a build error, never a hole on screen.
- The panel lets the team keep ES/EN versions of editable content and see which ones are stale.

## Non-goals

- Translating the panel (`/painel`) and the panel manual: the team is local.
- Translating cart, checkout, order pages and order e-mails; international shipping or payment.
- Translating sightings sent by the community.
- More languages now (the structure must allow a fourth one without rework, but nothing more).

## Anti-goals (failure even if it "works")

- A page that mixes languages without saying so.
- Translations that flatten the tone: the relato and the humor must survive in ES/EN.
- Breaking the project's content rules in another language: the place is never described as
  existing; the site's own texts never use "leyenda"/"legend" (the relato is "el relato" /
  "the story"; the word only appears in historical Cachi/Atlas data, as in Portuguese);
  "concepto"/"concept" and "ilustración"/"illustration" seals keep their meaning; confidence
  grades A–F and source types stay attached to every origin fact.
- Sending any user text or visitor data to a third-party service; adding third-party cookies.
- Auto-redirecting visitors by browser language.

## Constraints

- Stack unchanged (Laravel 11, Inertia, React 18 + TS, SSR, Tailwind 4). No i18n library.
- Clean Architecture rules from CLAUDE.md; Pest tests for every use case and public route.
- OpenSpec: the work is a change `openspec/changes/add-multilingual-site/`.
- Every panel change updates the matching manual chapter and its `reviewedAt` in the same commit.
- CLAUDE.md rule "interface texts centralized in resources/js/i18n/pt-BR.ts" is rewritten to
  "interface texts in resources/js/i18n/{pt-BR,es,en}.ts; pt-BR is the source".

## Approaches considered

1. **Typed dictionary per language (chosen).** `pt-BR.ts` stays the source; `es.ts` and `en.ts`
   are typed against its shape, so the compiler fails on a missing or extra key. Components read
   strings through a `useT()` hook fed by the locale shared by Inertia. Server-side texts (SEO,
   e-mails, validation) use Laravel `lang/{pt_BR,es,en}`. Keeps type safety and the existing file;
   cost is touching the 127 components that import `t` directly.
2. **All strings in Laravel lang files, shared to each page.** One source for server and client,
   but loses compile-time key checking and requires migrating ~1,800 lines to another format.
3. **i18next / react-i18next.** Handles plurals and formats, but adds a dependency and a new
   idiom for no real gain with three languages.

Chosen: 1, by the owner.

## How it works (decided)

### URLs and language choice

- pt-BR keeps today's paths at the root (`/origem`, `/loja`, …). Nothing existing changes.
- es and en live under a prefix with **translated path segments**: `/es/origen`, `/en/origin`,
  `/es/libro-de-avistamientos` style. Record slugs (Atlas cases, products, diary posts, region
  partners) stay the same in all languages.
- A language switcher "PT · ES · EN" in the pill menu, the mobile menu and the footer, linking to
  the same page in the other language.
- On first visit, if `navigator.language` is es/en and the page is pt-BR, a discreet suggestion
  offers the other version. No redirect. Dismissal is stored in `localStorage` (no cookie).
- SSR sets `<html lang>`, `og:locale` + `og:locale:alternate`, `hreflang` alternates for the three
  versions plus `x-default` (pt-BR), and the sitemap lists all three.

### Interface strings

- `resources/js/i18n/pt-BR.ts` (source), `es.ts`, `en.ts`, each typed to the same shape.
- The page receives only its locale's dictionary (no shipping all three to every visitor).
- Dates, numbers and relative times are formatted with `Intl` in the page's locale. Prices stay in
  BRL.

### Editable content (database)

Translatable fields today live in: `content_blocks`, `faqs`, `community_rules`, `place_spaces`,
`region_partners`, `construction_posts`, `products` (name, short description, description),
`product_images.alt`, `site_photos` (alt/caption), `campaign_settings` texts.

- The Portuguese value stays where it is. ES/EN versions are stored per record, field and locale,
  together with a hash of the Portuguese text they were translated from.
- When the Portuguese text changes and the translation's hash no longer matches, the panel marks it
  "tradução desatualizada"; the public site keeps showing the old translation.
- When a translation is missing, the site shows the Portuguese text with `lang="pt-BR"` on that
  block.
- Panel editing forms for those fields gain ES and EN inputs next to the Portuguese one, plus a
  list of outdated translations on the content hub.
- Initial ES/EN texts are written by Claude and loaded by data migrations, like the existing
  `fill_*` migrations.

### Origin dossier and static content

- `resources/content/origin/*.json` and `resources/content/sightings/historical-cases.json` get
  sibling files per locale with the same structure (ids, sources, confidence grades, image
  references and credits identical; only prose translated). A test fails if ids or non-prose fields
  diverge from the pt-BR file.

### Sightings, members and e-mails

- Sightings keep the language they were written in; a new `locale` on each sighting (existing
  ones = pt-BR). When it differs from the page, a small label says "relato en portugués" /
  "report in Portuguese".
- The whole report flow (form, consent text, confirmation) is translated: consent must be in a
  language the person understands.
- Members get a `locale`, updated from the language of their visits; account e-mails (data
  export, account deleted, inactivity notice, collaborator e-mails) go out in that language.
  Order e-mails stay pt-BR.
- Legal pages (privacy, terms) are translated.

### Store

- Showcase and product pages translated; a visible note on store pages in es/en: delivery only in
  Brazil. Cart and checkout in es/en show the same note and continue in Portuguese.

## Left to the builder

- Route registration mechanics for localized paths and how route names map across locales.
- Exact shape of the translations table and of the `useT()` hook / dictionary loading in SSR.
- How the language suggestion looks, within the visual identity rules (CLAUDE.md).
- How member `locale` is captured (sign-in, each visit, account page).
- Ordering of tasks; the translation of ~1,800 interface lines, ~2,600 lines of origin JSON and
  the editable content is part of the work.

## Tests

- TypeScript build fails on dictionary key mismatch.
- Feature test: every public route answers 200 in the three locales with the right `lang`,
  `hreflang` and canonical.
- Parity test for localized JSON content.
- Unit tests for translation lookup, fallback and staleness.
- Panel manual test keeps passing; chapters for edited panel screens updated.
