CRUD-PDO: Implementação Segura de CRUD com PHP

Este repositório contém o script base de CRUD (Create, Read, Update, Delete) utilizando PHP e a extensão PDO (PHP Data Objects). O foco do projeto é demonstrar as melhores práticas de segurança na interação com o banco de dados.

⚙️ Especificações Técnicas e Funcionalidades
Linguagem Principal: PHP 7.x/8.x

Banco de Dados: MySQL/MariaDB

Conexão e Segurança: Uso de PDO (PHP Data Objects) para interoperabilidade. Implementa Prepared Statements ($pdo->prepare()) e bindValue() para prevenir SQL Injection.

Funcionalidades CRUD: Rotinas completas de INSERT, DELETE, UPDATE e SELECT com tratamento de parâmetros.

Tratamento de Dados: Uso de fetch(PDO::FETCH_ASSOC) para otimizar o consumo de memória ao retornar dados como array associativo.

Controle de Erros: Bloco try...catch robusto para tratamento de erros específicos de PDO (PDOException) e erros genéricos.

🚀 Como Executar
Para rodar este script, configure um ambiente de desenvolvimento local:

Ambiente: Utilize o XAMPP (ou similar) para obter o servidor Apache e o MySQL.

Configuração do BD: Crie um banco de dados chamado CRUDPDO.

Execução: Coloque o arquivo crud-pdo.php no diretório htdocs do XAMPP e acesse-o via navegador.

✨ Ponto de Destaque

O código serve como um template de boas práticas, demonstrando a forma correta e segura de interagir com o banco de dados, separando o código SQL dos dados fornecidos pelo usuário.