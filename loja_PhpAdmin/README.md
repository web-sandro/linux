loja_PhpAdmin/
├── conexao.php
├── index.php
├── salvar.php
├── editar.php
├── style.css
├── README.md
├── css/
└── image/

2. Criar o banco de dados e o usuário
Abra o phpMyAdmin pelo navegador, normalmente:

http://localhost/phpmyadmin

1. Abra o terminal
Pressione Ctrl + Alt + T.

2. Entre na pasta do projeto
Copie e execute:


bash
cd ~/Área\ de\ trabalho/linux/loja_PhpAdmin

3. Confira se está na pasta certa

bash
ls
Você deverá ver arquivos como index.php, conexao.php, salvar.php e editar.php.

4. Inicie o servidor PHP

bash
php -S localhost:8000

Se aparecer:


text
PHP Development Server started
Listening on http://localhost:8000
Servidor iniciado!
5. Abra sua loja
No navegador, acesse:

http://localhost:8000 



alterar tabela.                                                                                   1. Abra um novo terminal
Pressione Ctrl + Alt + T.

Digite:


bash
sudo mariadb
Ele poderá pedir a senha do seu usuário Linux (sandro). Digite a senha e pressione Enter. A senha não aparece enquanto você digita, isso é normal.

2. Se conseguir entrar
Você verá um terminal parecido com:


text
MariaDB [(none)]>
Agora execute:


sql
USE loja;
Depois:


sql
ALTER TABLE clientes
ADD COLUMN endereco VARCHAR(255) NULL;
3. Confira a tabela
Execute:


sql
DESCRIBE clientes;
Verifique se aparece a coluna endereco.

Para sair do MariaDB:


sql
EXIT;