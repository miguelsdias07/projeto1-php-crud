# Projeto CRUD PHP

## Descrição
Sistema CRUD em PHP com MySQL.  
Permite gerenciar **Clientes** e **Produtos** com cadastro, edição e exclusão.  
Estilo: preto, branco e azul.

---

## Estrutura do Projeto

projeto1/
├─ index.php
├─ style.css
├─ banco.sql
├─ menu.php
├─ admin/
│ ├─ clientes-admin.php
│ ├─ clientes-cadastro.php
│ ├─ produtos-admin.php
│ ├─ produtos-form.php
│ ├─ produtos-excluir.php
│ └─ config.inc.php
└─ outros arquivos


---

## Banco de Dados

Banco: **projeto1**  

### Tabela `clientes`
```sql
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente VARCHAR(100) NOT NULL,
    cidade VARCHAR(50),
    estado VARCHAR(2)
);

Tabela produtos
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(10,2) NOT NULL
);

Arquivo banco.sql contém criação do banco, tabelas e dados de exemplo.

Como rodar

Instale XAMPP ou outro servidor com PHP/MySQL.

Copie a pasta projeto1 para C:\xampp\htdocs\.

Importe banco.sql no phpMyAdmin.

Acesse no navegador:

http://localhost/prog.web/aula6/projeto1/index.php
