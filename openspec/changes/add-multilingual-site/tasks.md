# Tasks

## 1. Base de idiomas

- [x] 1.1 `SiteLocale`, tabela de caminhos `resources/js/i18n/paths.json`, `LocalizedPaths` e `LocalizedRoutes` (rotas públicas registradas por idioma)
- [x] 1.2 Middlewares `SetLocale` (rota, sessão, membro; antes da autenticação), `LocalizeRedirects` e `TranslateUserMessages`
- [x] 1.3 Dicionários `pt-BR.ts`, `es.ts` e `en.ts` com a mesma forma; `t` por idioma ativo, no SSR e no navegador

## 2. Interface

- [x] 2.1 Links públicos com `localizePath`; seletor no menu em pílula, no menu do celular e no rodapé
- [x] 2.2 Sugestão de idioma na primeira visita, sem redirecionar
- [x] 2.3 Aviso "só entregamos no Brasil" na loja em espanhol e inglês; aviso de tradução de cortesia nas páginas legais; etiqueta de idioma nos relatos

## 3. Conteúdo

- [x] 3.1 Tabela `translations`, `TranslationOverlay` nos repositórios públicos e importação das traduções iniciais
- [x] 3.2 Tela `/painel/traducoes` com os estados em dia, desatualizada e sem tradução; capítulo do manual
- [x] 3.3 Origem, Atlas e casos históricos em `.es.json` e `.en.json`, com `key` nos fatos do Atlas

## 4. SEO e e-mail

- [x] 4.1 `og:locale`, `hreflang`, `x-default` e sitemap com as três versões
- [x] 4.2 E-mails no idioma da pessoa (`locale` em membros, relatos, lista e colaboradores)
- [x] 4.3 Cache da home separado por idioma

## 5. Verificação

- [x] 5.1 `tests/Feature/LocalizationTest.php`, `resources/js/i18n/i18n.test.ts`
- [x] 5.2 Suíte completa (Pest, Vitest), lint, tipos, PHPStan, Pint e build com SSR
