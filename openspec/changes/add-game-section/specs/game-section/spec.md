# Spec Delta

## ADDED Requirements

### Requirement: Chamada para o jogo
A home SHALL ter uma seção do jogo OVNIPORTO com a premissa do jogo, o selo "ficção" e um link para https://ovniporto.xiax.com.br/ que abre em outra aba com `rel="noopener noreferrer"`. O texto MUST dizer que o jogo é ficção e que a pista de verdade ainda vai ser construída.

#### Scenario: Home com o jogo
- **WHEN** alguém abre a home
- **THEN** vê a seção "OVNIPORTO, o jogo" com o botão "Jogar" apontando para https://ovniporto.xiax.com.br/ em outra aba

#### Scenario: Ficção identificada
- **WHEN** alguém lê a seção do jogo
- **THEN** vê o selo "ficção" e a frase de que a pista de verdade ainda vai ser construída

### Requirement: Jogo no menu
O menu do topo, o menu do celular e o rodapé SHALL ter o link "Jogo" para https://ovniporto.xiax.com.br/, abrindo em outra aba com `rel="noopener noreferrer"` e avisando o leitor de tela de que abre em outra aba. Os demais links do menu continuam navegando dentro do site.

#### Scenario: Link do jogo no menu
- **WHEN** alguém abre o menu do topo
- **THEN** vê "Jogo" depois de "Loja" e, ao clicar, o jogo abre em outra aba
