# Proposal

## Why

O OVNIPORTO nasce da ligação com o Ovnipuerto de Cachi, na Argentina, e quer receber astroturistas de fora do Brasil. Hoje o site só existe em português. Esta mudança acrescenta espanhol (neutro) e inglês (americano), sem mudar nada para quem lê em português.

## What Changes

- O site público existe em três idiomas: português na raiz (como sempre), espanhol em `/es` e inglês em `/en`, com os caminhos traduzidos (`/es/origen`, `/en/store`). A tabela de caminhos é uma só, `resources/js/i18n/paths.json`, lida pelo PHP e pelo TypeScript.
- Os textos de interface ficam em `resources/js/i18n/{pt-BR,es,en}.ts`. O português é a fonte, e o TypeScript exige que o espanhol e o inglês tenham as mesmas chaves (só o painel fica fora).
- Seletor "PT · ES · EN" no menu em pílula, no menu do celular e no rodapé. Na primeira visita, um navegador em outro idioma do site recebe uma sugestão discreta, escrita nesse idioma. Nunca há redirecionamento automático.
- SEO: `<html lang>`, `og:locale`, `hreflang` com `x-default` em cada página, e sitemap com as três versões de cada página.
- Os textos editáveis no painel (blocos da home e do relato, textos legais, FAQ, regras, espaços e fotos do lugar, diário da obra, parceiros, produtos) ganham traduções em `/painel/traducoes`, com o estado "em dia", "desatualizada" ou "sem tradução", decidido pelo hash do português de origem. Sem tradução, o site mostra o português.
- A origem (Cachi e Atlas) e os casos históricos do mapa ganham arquivos irmãos `.es.json` e `.en.json`. Os fatos do Atlas carregam uma `key` em português para o código os encontrar em qualquer idioma.
- Os e-mails de membro, da lista e da conta saem no idioma em que a pessoa usava o site (`members.locale`, `sightings.locale`, `newsletter_subscribers.locale`, `research_collaborators.locale`).
- A loja em espanhol e inglês avisa que só entrega no Brasil. Carrinho, checkout, pedidos, devoluções e o painel continuam só em português.
- Os relatos da comunidade aparecem no idioma original, com uma etiqueta quando ele difere do idioma da página. Não há tradução automática.

## Capabilities

### New Capabilities
- `site-languages`: o site público em português, espanhol e inglês, com caminhos, textos, conteúdo editável, SEO e e-mails no idioma de quem lê.

## Impact

- Rotas públicas registradas por idioma (`LocalizedRoutes::group`), com middlewares `SetLocale`, `LocalizeRedirects` e `TranslateUserMessages`.
- Migrations: coluna `locale` em members, sightings, newsletter_subscribers e research_collaborators; tabela `translations`; importação das traduções iniciais (`database/data/translations.json`, comando `translations:import`).
- Painel: tela nova `/painel/traducoes` (só admin) e o capítulo "Conteúdo" do manual atualizado.
- O cache da home passa a ter uma cópia por idioma.
