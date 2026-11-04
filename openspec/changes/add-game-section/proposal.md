# Proposal

## Why

Existe o jogo OVNIPORTO, uma ficção jogável no navegador em https://ovniporto.xiax.com.br/: dez alienígenas disputam a pista de Pedras Brancas numa noite na serra. Ele conversa com a marca e leva gente nova para a comunidade, mas o site não fala dele.

## What Changes

- Home: nova seção "OVNIPORTO, o jogo" depois do relato do carro amarelo, com um cartão-ingresso ("Admite 1 ET"), a premissa do jogo, o selo "ficção" e o botão "Jogar" que abre o jogo em outra aba.
- Menu: link "Jogo" no menu do topo, no menu do celular e no rodapé, abrindo o jogo em outra aba.
- O texto deixa claro que o jogo é ficção e que a pista de verdade ainda vai ser construída: o lugar nunca aparece como se já funcionasse.

## Capabilities

### New Capabilities
- `game-section`: a chamada para o jogo na home e no menu.

## Impact

- `Components/Home/GameSection.tsx`, `Components/Layout/nav.ts`, `Components/Layout/NavLink.tsx`, `Header.tsx`, `MobileMenu.tsx`, `Footer.tsx`, `Pages/Home.tsx`, `i18n/pt-BR.ts`, `resources/css/app.css`, testes `GameSection.test.tsx` e `Footer.test.tsx`.
