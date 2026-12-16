# Spec Delta

## Purpose

O site público em português do Brasil, espanhol e inglês, sem mudar nada para quem lê em português.

## ADDED Requirements

### Requirement: Cada página pública em três idiomas
Cada página pública SHALL existir em português na raiz, em espanhol sob `/es` e em inglês sob `/en`, com os caminhos traduzidos. Cada versão MUST declarar o próprio idioma (`<html lang>`) e apontar para as outras com `hreflang`, incluindo `x-default` para o português.

#### Scenario: A origem em espanhol
- **WHEN** alguém abre `/es/origen`
- **THEN** a página vem em espanhol, com `lang="es"` e links `hreflang` para `/origem` e `/en/origin`

#### Scenario: O português continua onde estava
- **WHEN** alguém abre `/origem`
- **THEN** a página vem em português, no mesmo endereço de antes

### Requirement: Escolha do idioma sem redirecionar
O site SHALL oferecer um seletor de idioma que leva à mesma página no outro idioma. Na primeira visita, um navegador em outro idioma do site MAY receber uma sugestão de troca, escrita nesse idioma. O site MUST NOT redirecionar sozinho pelo idioma do navegador.

#### Scenario: Navegador em espanhol na home em português
- **WHEN** alguém com o navegador em espanhol abre `/` pela primeira vez
- **THEN** a home aparece em português, com a sugestão "¿Prefieres leer en español?" levando a `/es`

### Requirement: Conteúdo editável traduzido, com o português como reserva
Os textos editáveis no painel SHALL aparecer traduzidos quando houver tradução, e em português quando não houver. Uma tradução feita sobre um português que mudou depois MUST aparecer como "desatualizada" no painel, e o site continua mostrando essa tradução até alguém revisar.

#### Scenario: Pergunta do FAQ sem tradução em inglês
- **WHEN** uma pergunta do FAQ só tem versão em espanhol e alguém abre `/en/faq`
- **THEN** a pergunta aparece em português

#### Scenario: O português mudou depois da tradução
- **WHEN** a equipe edita uma pergunta do FAQ já traduzida
- **THEN** `/painel/traducoes` marca a tradução como "desatualizada"

### Requirement: E-mails no idioma de quem lê
Os e-mails de membro, da lista Avise-me e dos colaboradores SHALL sair no idioma em que a pessoa usava o site, com os links para as páginas nesse idioma.

#### Scenario: Relato aprovado de quem lê em inglês
- **WHEN** a moderação aprova o relato de um membro que usa o site em inglês
- **THEN** o e-mail de aprovação sai em inglês, com o link para `/en/sightings/{id}`

### Requirement: Loja, checkout e painel em português
A vitrine e as páginas de produto SHALL existir nos três idiomas, e em espanhol e inglês MUST avisar que a loja só entrega no Brasil. Carrinho, checkout, pedidos, devoluções e o painel SHALL continuar só em português.

#### Scenario: Produto em inglês
- **WHEN** alguém abre `/en/store/{slug}`
- **THEN** o produto aparece em inglês, com o aviso de que só entregamos no Brasil

### Requirement: Relatos no idioma original
Os relatos da comunidade SHALL aparecer no idioma em que foram escritos, sem tradução automática, com uma etiqueta quando esse idioma difere do idioma da página.

#### Scenario: Relato em espanhol visto em inglês
- **WHEN** alguém abre em inglês um relato escrito em espanhol
- **THEN** o texto aparece em espanhol, com a etiqueta "report in Spanish"
