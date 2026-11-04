# Prompt para o Claude da VPS: deploy do jogo na home (04/11/2026)

Cole o bloco abaixo no Claude Code rodando na VPS. O deploy publica o topo de `main`:

- seção **OVNIPORTO, o jogo** na home, depois do relato do carro amarelo, com o botão **Jogar** para https://ovniporto.xiax.com.br/;
- link **Jogo** no menu do topo, no menu do celular e no rodapé, abrindo o jogo em outra aba.

Esta versão **não tem migrations nem variáveis de ambiente novas**: só código do front (React, CSS e textos).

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
- No topo de origin/main fica o commit deste prompt (docs/prompt-deploy-2026-11-04.md),
  só documentação; logo abaixo dele, o commit "Add the game section and menu link".
- O que muda: só o front. Nova seção do jogo na home e link "Jogo" no menu (externo, abre
  em outra aba). Sem migrations, sem variáveis novas, sem mudança no painel.

## Regras

1. Não altere código nem arquivos versionados no servidor. Se algo precisar de correção
   no projeto, DESCREVA no relatório final; eu corrijo no repositório.
2. Nunca mostre segredos na saída (.env, senhas, tokens, e-mails de membros).
3. Não rode seeders, `make seed-demo`, `migrate:fresh`, `migrate:rollback`, nem apague volumes.
4. Antes de qualquer ação destrutiva ou fora do roteiro, peça confirmação.

## Fase 1: Conferência antes (somente leitura)

- `cd /srv/ovniporto && git fetch origin && git log --oneline -5 origin/main`:
  confirme o commit deste prompt no topo e "Add the game section and menu link" logo abaixo.
- Versão em produção agora: `cat .deploy/current`. Diga qual é.
- Estado dos containers: `docker compose -f docker-compose.prod.yml ps`.
- Migrations pendentes (esperado: nenhuma, antes e depois):
  `docker compose -f docker-compose.prod.yml exec -T app php artisan migrate:status | grep -i pending`

## Fase 2: Deploy

- `./deploy.sh`
- Mostre o fim do log. Se ele tiver voltado para a versão anterior, pare, mostre o erro
  e os logs (`docker compose -f docker-compose.prod.yml logs --tail=150 app ssr worker`)
  e não tente de novo sem falar comigo.

## Fase 3: Verificação

1. Versão: `cat .deploy/current` deve ser o commit do topo de origin/main.
2. Saúde: `curl -fsS https://ovniporto.tars.art.br/up`.
3. Seção do jogo renderizada pelo SSR (cada número deve ser 1 ou mais):
   `curl -s https://ovniporto.tars.art.br/ | grep -c "OVNIPORTO, o jogo"`
   `curl -s https://ovniporto.tars.art.br/ | grep -c "ovniporto.xiax.com.br"`
   Se der 0, diga se o HTML veio sem SSR (só o `<div id="app">`) e mostre
   `docker compose -f docker-compose.prod.yml logs --tail=50 ssr`.
4. Outra página também com o link no menu:
   `curl -s https://ovniporto.tars.art.br/loja | grep -c "ovniporto.xiax.com.br"` deve ser 1 ou mais.
5. Logs sem erro novo:
   `docker compose -f docker-compose.prod.yml logs --since=10m app worker ssr | grep -i -E "error|exception" | head`.

## Relatório final

1. Versão anterior e versão publicada.
2. Resultado de cada item da Fase 3 (ok / falhou, com a saída relevante).
3. Problemas encontrados, com arquivo e sugestão de correção para eu levar ao repositório.
4. Lembrete para mim: as conferências no navegador listadas no fim deste arquivo.
```

---

## Depois do deploy: o que você faz no navegador

1. **Home em 390px e 1440px:** a seção "OVNIPORTO, o jogo" aparece depois do relato do carro amarelo, com o ingresso inclinado e as 16 balizas acendendo em sequência. No celular, o ingresso fica embaixo do texto.
2. **Botão Jogar:** abre https://ovniporto.xiax.com.br/ em outra aba.
3. **Menu do topo (1280px ou mais):** "Jogo ↗" aparece depois de "Loja" e cabe na pílula do menu sem quebrar a linha.
4. **Menu do celular e rodapé:** "Jogo" aparece nas listas e abre o jogo em outra aba.
5. Com tudo ok, me avise para eu marcar a conferência visual (tarefa 1.6) e arquivar a change `add-game-section`.
