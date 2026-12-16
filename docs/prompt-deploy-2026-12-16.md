# Prompt para o Claude da VPS: deploy do site em espanhol e inglês (16/12/2026)

Cole o bloco abaixo no Claude Code rodando na VPS. O deploy publica o topo de `main`:

- o site público em três idiomas: português na raiz (como sempre), espanhol em `/es` e inglês em `/en`, com caminhos traduzidos (`/es/origen`, `/en/store`);
- seletor **PT · ES · EN** no menu, no menu do celular e no rodapé, e uma sugestão de idioma na primeira visita (sem redirecionar);
- tela nova **/painel/traducoes** (só admin) e o capítulo "Conteúdo" do manual atualizado;
- e-mails no idioma de quem usa o site; sitemap e `hreflang` com as três versões.

Esta versão **tem 3 migrations novas, todas aditivas**:

1. `2026_12_16_000100`: coluna `locale` (padrão `pt-BR`) em `members`, `sightings`, `newsletter_subscribers` e `research_collaborators`;
2. `2026_12_16_000200`: tabela nova `translations`;
3. `2026_12_16_000300`: importa as traduções iniciais (`database/data/translations.json`). Ela só grava a tradução de um texto quando o português no banco ainda é o mesmo que foi traduzido; o que a equipe reescreveu fica "sem tradução" no painel.

Nenhuma variável de ambiente nova, mas o `.env` de produção precisa ter `APP_LOCALE=pt_BR` e `APP_FALLBACK_LOCALE=pt_BR`.

---

```
Você vai publicar uma nova versão do OVNIPORTO Lages (ovniporto.tars.art.br) nesta VPS.
Fale comigo em português do Brasil. Trabalhe em fases, mostre o resultado de cada uma e
espere meu "ok" antes da próxima.

## Contexto

- Projeto em /srv/ovniporto (confirme o caminho; se for outro, me diga).
- O deploy do dia a dia é `./deploy.sh`, descrito no DEPLOY.md, seção "Deploy do dia a dia".
  Ele busca origin/main, constrói as imagens, sobe, roda as migrações, aquece os caches,
  reinicia SSR e workers e confere /up. Se /up falhar, volta sozinho para a versão anterior.
- No topo de origin/main fica o commit deste prompt (docs/prompt-deploy-2026-12-16.md),
  só documentação; logo abaixo, "Serve the public site in Spanish and English" e
  "Add the multilingual site change and language rules".
- O que muda: o site público passa a existir em português (raiz), espanhol (/es) e inglês (/en).
  Três migrations aditivas: coluna locale em members, sightings, newsletter_subscribers e
  research_collaborators; tabela translations; importação das traduções iniciais.
  Carrinho, checkout, pedidos, devoluções e painel continuam só em português.

## Regras

1. Não altere código nem arquivos versionados no servidor. Se algo precisar de correção
   no projeto, DESCREVA no relatório final; eu corrijo no repositório.
2. Nunca mostre segredos na saída (.env, senhas, tokens, e-mails de membros).
3. Não rode seeders, `make seed-demo`, `migrate:fresh`, `migrate:rollback`, nem apague volumes.
4. Antes de qualquer ação destrutiva ou fora do roteiro, peça confirmação.

## Fase 1: Conferência antes (somente leitura)

- `cd /srv/ovniporto && git fetch origin && git log --oneline -5 origin/main`:
  confirme o commit deste prompt no topo e os dois commits citados logo abaixo.
- Versão em produção agora: `cat .deploy/current`. Diga qual é.
- Estado dos containers: `docker compose -f docker-compose.prod.yml ps`.
- Migrations pendentes antes do deploy (esperado: nenhuma):
  `docker compose -f docker-compose.prod.yml exec -T app php artisan migrate:status | grep -i pending`
- Idioma padrão, SEM mostrar outros valores do .env:
  `grep -E "^APP_(LOCALE|FALLBACK_LOCALE)=" .env`
  O esperado é APP_LOCALE=pt_BR e APP_FALLBACK_LOCALE=pt_BR. Se estiver diferente, ou
  faltando, me diga e peça confirmação antes de mudar (só essas duas linhas).
- Backup do banco antes das migrations, pelo procedimento do DEPLOY.md (seção de backup).
  Diga onde o arquivo ficou e o tamanho dele.

## Fase 2: Deploy

- `./deploy.sh`
- Mostre o fim do log. Se ele tiver voltado para a versão anterior, pare, mostre o erro
  e os logs (`docker compose -f docker-compose.prod.yml logs --tail=150 app ssr worker`)
  e não tente de novo sem falar comigo. As migrations são aditivas: a versão anterior
  funciona com as colunas e a tabela novas.

## Fase 3: Verificação

1. Versão: `cat .deploy/current` deve ser o commit do topo de origin/main.
2. Migrations: as três de 2026_12_16 aparecem como "Ran" em `php artisan migrate:status`.
3. Traduções importadas (só a contagem, por tipo):
   `docker compose -f docker-compose.prod.yml exec -T app php artisan tinker --execute="echo json_encode(DB::table('translations')->selectRaw('subject_type, locale, count(*) n')->groupBy('subject_type','locale')->get());"`
   Se aparecer pouca coisa ou nada, rode `php artisan translations:import` (é idempotente,
   só grava o que falta) e mostre o número que ele imprimir.
4. Saúde: `curl -fsS https://ovniporto.tars.art.br/up`.
5. Idioma e SSR de cada versão (cada linha deve mostrar o lang certo e um número 1 ou mais):
   for u in / /es /en /es/origen /en/origin /es/tienda /en/store /es/preguntas-frecuentes; do
     h=$(curl -s "https://ovniporto.tars.art.br$u");
     echo "$u $(echo "$h" | grep -o '<html lang="[^"]*"') h1=$(echo "$h" | grep -c '<h1') hreflang=$(echo "$h" | grep -c 'hreflang=')";
   done
   Esperado: / com lang="pt-BR", /es... com lang="es", /en... com lang="en"; h1 e hreflang
   maiores que 0. h1=0 indica HTML sem SSR: mostre `docker compose -f docker-compose.prod.yml logs --tail=50 ssr`.
6. Textos de fato traduzidos:
   `curl -s https://ovniporto.tars.art.br/es | grep -c "Libro de avistamientos"` (1 ou mais)
   `curl -s https://ovniporto.tars.art.br/en | grep -c "Sightings Logbook"` (1 ou mais)
   `curl -s https://ovniporto.tars.art.br/en/store | grep -ci "brazil"` (1 ou mais: o aviso de que só entregamos no Brasil)
7. O português continua igual: `curl -s -o /dev/null -w "%{http_code}\n" https://ovniporto.tars.art.br/origem`
   deve dar 200, e `/checkout` e `/painel` continuam respondendo como antes (302 para o login é normal).
8. Sitemap com as três versões:
   `curl -s https://ovniporto.tars.art.br/sitemap.xml | grep -c "<loc>"` e
   `curl -s https://ovniporto.tars.art.br/sitemap.xml | grep -c 'hreflang="es"'` (este último maior que 0).
9. Logs sem erro novo:
   `docker compose -f docker-compose.prod.yml logs --since=10m app worker ssr | grep -i -E "error|exception" | head`.

## Relatório final

1. Versão anterior e versão publicada; onde ficou o backup.
2. Resultado de cada item da Fase 3 (ok / falhou, com a saída relevante).
3. Problemas encontrados, com arquivo e sugestão de correção para eu levar ao repositório.
4. Lembrete para mim: as conferências no navegador listadas no fim deste arquivo.
```

---

## Depois do deploy: o que você faz no navegador

1. **Seletor de idioma:** em `/origem`, toque em **PT** no menu em pílula e escolha **Español**. Você deve cair em `/es/origen`, com o texto em espanhol. No celular, o seletor fica no fim do menu; no rodapé, ao lado dos links legais.
2. **Sugestão na primeira visita:** numa janela anônima com o navegador em inglês, abra `/`. Aparece no canto "Would you rather read in English?". "No, thanks" faz o aviso sumir e não voltar.
3. **Loja:** `/en/store` e uma página de produto mostram o aviso de que só entregamos no Brasil. O carrinho e o checkout continuam em português.
4. **Painel → Conteúdo → Traduções** (`/painel/traducoes`): confira os pendentes. O que a equipe reescreveu depois da tradução aparece como "sem tradução" e precisa de revisão.
5. **Textos legais em espanhol e inglês** (`/es/privacidad`, `/en/terms`...): peça uma leitura jurídica antes de divulgar. O aviso "vale a versão em português" já aparece no topo.
6. **Google Search Console:** reenvie o `sitemap.xml` para o Google conhecer as versões `/es` e `/en`.
7. Com tudo ok, me avise para eu arquivar a change `add-multilingual-site`.
