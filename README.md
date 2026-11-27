Hemerich Makeup & Skincare

Sobre o projeto

A Hemerich Makeup & Skincare é uma loja virtual desenvolvida como projeto escolar, com o objetivo de simular o funcionamento de um e-commerce de produtos de beleza.

O site oferece produtos de maquiagem, skincare e acessórios de marcas conhecidas, com uma proposta visual feminina, elegante e sofisticada.

O sistema permite que os usuários naveguem pela loja, pesquisem produtos, adicionem itens ao carrinho, realizem cadastro e login e finalizem compras.

Tecnologias utilizadas

HTML5 – Estrutura das páginas.

CSS3 – Estilização e identidade visual.

Bootstrap – Organização e responsividade.

JavaScript – Funcionalidades e interações.

PHP – Funcionamento do sistema.

MySQL – Armazenamento dos dados.

PDO – Comunicação entre PHP e banco de dados.

XAMPP – Ambiente de desenvolvimento local.

Funcionalidades do sistema

Página inicial com apresentação da loja.

Catálogo de produtos.

Pesquisa de produtos pelo nome.

Filtro por categorias.

Página individual de cada produto.

Cadastro e login de clientes.

Carrinho de compras.

Atualização e remoção de produtos do carrinho.

Cálculo automático do valor total.

Finalização de pedidos.

Simulação de formas de pagamento: PIX, boleto e cartão.

Confirmação de pedidos.

Área administrativa para gerenciamento de produtos.

Visualização dos pedidos realizados.

Formulário de contato com armazenamento das mensagens.

Passo a passo para executar o projeto

1. Instalar o XAMPP

Instale o XAMPP e abra o painel de controle.

Inicie os módulos:

Apache

MySQL

2. Colocar o projeto na pasta correta

Copie a pasta do projeto para dentro da pasta htdocs do XAMPP.

Exemplo:

C:\xampp\htdocs\Hemerich\hemerich

3. Criar o banco de dados

Acesse http://localhost/phpmyadmin.

Crie um banco de dados chamado hemerich_db.

Se necessário, importe o arquivo schema.sql para criar as tabelas do sistema.

4. Configurar a conexão

O arquivo conexao.php realiza a conexão entre o PHP e o banco de dados utilizando PDO.

As configurações ficam no arquivo .env, separado dos demais códigos do projeto.

Exemplo de configuração local:

DB_HOST=localhost
DB_NAME=hemerich_db
DB_USER=root
DB_PASS=

5. Acessar a loja

Com Apache e MySQL ligados, abra o navegador e acesse:

http://localhost/Hemerich/hemerich/

6. Navegar pelo site

Na loja, é possível:

Acessar a página inicial.

Visualizar os produtos disponíveis.

Pesquisar produtos pelo nome.

Filtrar produtos por categoria.

Consultar detalhes dos produtos.

Adicionar produtos ao carrinho.

Criar uma conta ou entrar com uma conta existente.

Finalizar uma compra.

Consultar a confirmação do pedido.

7. Acessar a área administrativa

A área administrativa permite cadastrar, editar e excluir produtos, além de visualizar os pedidos realizados.

O acesso é feito por uma conta com perfil de administrador.

Endereço:

http://localhost/Hemerich/hemerich/admin.php

Banco de dados

O banco de dados hemerich_db possui tabelas responsáveis por armazenar:

Usuários.

Categorias.

Produtos.

Pedidos.

Itens dos pedidos.

Mensagens enviadas pelo formulário de contato.

As operações são realizadas utilizando PHP e PDO, com consultas preparadas.

Identidade visual

A identidade visual da Hemerich foi desenvolvida com uma proposta elegante e delicada, utilizando tons de rosa nude, rosé, off-white, dourado e marrom.

O objetivo é transmitir beleza, sofisticação e cuidado pessoal.

Objetivo do projeto

O projeto tem como objetivo aplicar na prática os conhecimentos de desenvolvimento web, banco de dados, programação PHP, operações CRUD, controle de sessões e criação de sistemas de comércio eletrônico.

Hemerich Makeup & Skincare

Beauty • Elegance • Self-Care
