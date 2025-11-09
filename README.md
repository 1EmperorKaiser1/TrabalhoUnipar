Gerador de Currículos
Descrição do Projeto
Este é um sistema web para criação e geração de currículos profissionais. Desenvolvido em PHP, HTML, CSS e JavaScript, o sistema permite que usuários preencham um formulário completo com suas informações profissionais e gerem um currículo bem estruturado e visualmente atraente.

Funcionalidades
Formulário Completo: Coleta de dados pessoais, objetivo profissional, formação acadêmica, experiência profissional, habilidades e idiomas

Interface Dinâmica: Possibilidade de adicionar múltiplas formações, experiências, habilidades e idiomas

Upload de Foto: Opção para incluir foto profissional no currículo

Visualização em Tempo Real: Geração instantânea do currículo após preenchimento do formulário

Design Responsivo: Interface adaptável para diferentes tamanhos de tela

Opção de Impressão: Funcionalidade para imprimir o currículo gerado

Estrutura do Projeto
Arquivos Principais
index.php: Página principal com o formulário de entrada de dados

processar.php: Script PHP que processa os dados do formulário e armazena na sessão

visualizar_curriculo.php: Página que exibe o currículo gerado a partir dos dados processados

style.css: Arquivo de estilos para o formulário (não utilizado na versão atual)

script.js: Arquivo JavaScript com funcionalidades dinâmicas (não utilizado na versão atual)

Tecnologias Utilizadas
Frontend: HTML5, CSS3, JavaScript (Vanilla)

Backend: PHP

Armazenamento: Sessões PHP

Upload de Arquivos: Sistema de upload para fotos

Como Usar
Acesse a página index.php

Preencha todas as seções do formulário:

Dados Pessoais (obrigatório)

Objetivo Profissional (obrigatório)

Formação Acadêmica (pelo menos uma)

Experiência Profissional (pelo menos uma)

Habilidades (pelo menos uma)

Idiomas (pelo menos um)

Clique em "Gerar Currículo" para visualizar o resultado

Na página do currículo, você pode:

Visualizar todas as informações formatadas

Imprimir o currículo

Criar um novo currículo

Estrutura de Dados
O sistema armazena as seguintes informações:

Dados Pessoais: Nome, e-mail, telefone, endereço, LinkedIn e foto

Objetivo Profissional: Texto descritivo

Formação Acadêmica: Curso, instituição, ano e nível

Experiência Profissional: Cargo, empresa, período e descrição

Habilidades: Nome da habilidade e nível de proficiência

Idiomas: Idioma e nível de fluência

Requisitos do Sistema
Servidor web com suporte a PHP (versão 7.0 ou superior)

Permissão de escrita para o diretório de uploads

JavaScript habilitado no navegador

Sessões PHP habilitadas

Características Técnicas
Validação de formulário no frontend e backend

Proteção contra XSS usando htmlspecialchars()

Upload seguro de imagens

Design responsivo e acessível

Código modular e de fácil manutenção

Personalização
O sistema permite personalizar:

Estilos CSS para alterar a aparência do currículo

Estrutura HTML do currículo gerado

Campos do formulário conforme necessidades específicas

Opções de níveis para habilidades e idiomas

Segurança
Sanitização de dados de entrada

Validação de tipos de arquivo para upload

Proteção contra injeção de código

Uso de sessões para armazenamento temporário
