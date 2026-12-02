192.168.100.145

# linux/
├── .git/
├── loja/
├── loja_PhpAdmin/
│   ├── conexao.php
│   ├── editar.php
│   ├── index.php
│   ├── salvar.php
│   ├── style.css
│   ├── README.md
│   ├── css/
│   ├── imagens/
│   └── js/
└── README.md
# BROWSER
1. Ligar os serviços necessários
Abra o terminal e execute:

sudo systemctl start mariadb
sudo systemctl start ssh
sudo systemctl start vsftpd
sudo systemctl start xrdp

# VS CODE "talves não necessario"
2. Iniciar o Visual Studio Code
No terminal bash vs code, execute:
cd "/home/sandro/Área de trabalho/linux"
code .

# SERVIDOR  PHP
No terminal zorin
cd "/home/sandro/Área de trabalho/linux/loja_PhpAdmin"
php -S 0.0.0.0:8001


# MARIA DB

Etapa 3 — Instalar o MariaDB 10.11.14
Execute:

sudo apt install mariadb-server=1:10.11.14-0ubuntu0.24.04.1

loja browser
bash

cd ~/linux
cd loja
php -S 0.0.0.0:8000

"s"

# SERVER

No Linux, execute:

hostname -I

# GUARDE SEU IP
EX: 192.168.100.145

3. Conectar pelo Windows
No computador Windows:
1. Pressione Win + R.
2. Digite mstsc.
3. Pressione Enter.
4. Digite o IP do Zorin Linux.
5. Clique em Conectar.




terminal os

1. Estrutura dos serviços
Banco de dados MySQL

loja

- Banco: loja
- Usuário: loja
- Senha: loja
- Permissões: consultar, inserir, atualizar e criar tabelas.
- Sem permissão para excluir registros ou carregar arquivos diretamente no servidor MySQL.
  
  Servidor FTP
- Usuário: loja
- Senha: loja
- Permitir baixar e enviar arquivos.
- Diretório: /home/loja/arquivos
  
  Servidor SSH
- Usuário: loja
- Senha: loja
- Acesso pelo terminal remoto.
  
  Acesso remoto RDP
- Usuário: loja
- Senha: loja
- Acesso à interface gráfica pelo Windows Remote Desktop (mstsc).

2. Instalar os serviços
Abra o terminal do Zorin OS e execute:


sudo apt update
sudo apt upgrade -y

Instale os serviços:

sudo apt install -y \
mysql-server \
php \
php-mysql \
phpmyadmin \
vsftpd \
openssh-server \
xrdp \
xfce4

Ative os serviços:

sudo systemctl enable --now mysql
sudo systemctl enable --now vsftpd
sudo systemctl enable --now ssh
sudo systemctl enable --now xrdp

3. Criar o usuário Linux
Crie o usuário:

sudo adduser loja

Quando solicitar a senha, informe:
loja
Confirme a senha e preencha os demais campos conforme desejar.

Crie o diretório para arquivos FTP:

sudo mkdir -p /home/loja/arquivos
sudo chown loja:loja /home/loja/arquivos
sudo chmod 755 /home/loja
sudo chmod 755 /home/loja/arquivos

O usuário loja não deve receber privilégios administrativos (sudo).
4. Criar o banco de dados e usuário no phpMyAdmin
Abra o phpMyAdmin:

http://localhost/phpmyadmin

Entre como administrador do MySQL.

Também é possível executar os comandos abaixo na aba SQL do phpMyAdmin.

Criar o banco e o usuário:
CREATE DATABASE loja
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

CREATE USER 'loja'@'localhost'
IDENTIFIED BY 'loja';
Conceder as permissões:
GRANT SELECT, INSERT, UPDATE, CREATE
ON loja.*
TO 'loja'@'localhost';
Confira:
SHOW GRANTS FOR 'loja'@'localhost';
O usuário terá estas permissões:
Operação	Permissão
Consultar registros	Sim
Inserir registros	Sim
Editar registros	Sim
Criar tabelas	Sim
Excluir registros	Não
Excluir tabelas	Não
Acesso a arquivos do servidor MySQL	Não
Importante: o MySQL não controla sozinho o envio de imagens para pastas do site. Isso precisa ser bloqueado também no código PHP. Não concederemos a permissão FILE ao usuário.

Se o projeto utilizar imagens, será necessário validar e restringir os uploads na aplicação.
5. Configurar o servidor FTP
Vamos utilizar o VSFTPD.

Primeiro, crie a pasta de acesso FTP:
sudo mkdir -p /home/loja/ftp/arquivos

sudo chown root:root /home/loja/ftp
sudo chmod 755 /home/loja/ftp

sudo chown loja:loja /home/loja/ftp/arquivos
sudo chmod 755 /home/loja/ftp/arquivos
Edite a configuração:
sudo nano /etc/vsftpd.conf
Configure estas opções (ajuste as existentes, evitando duplicações):
listen=YES
listen_ipv6=NO

anonymous_enable=NO
local_enable=YES
write_enable=YES

chroot_local_user=YES
allow_writeable_chroot=NO

local_root=/home/loja/ftp

user_sub_token=$USER

local_umask=022

pasv_enable=YES
pasv_min_port=40000
pasv_max_port=40100
Salve com Ctrl + O, Enter e saia com Ctrl + X.

Reinicie:
sudo systemctl restart vsftpd
O usuário poderá acessar a pasta arquivos para enviar e baixar arquivos.

Atenção: FTP tradicional transmite senha e arquivos sem criptografia. Para uso fora da rede local, prefira FTPS ou SFTP. SFTP utiliza o SSH e não exige um servidor FTP separado.
6. Configurar o acesso SSH
O SSH já foi instalado anteriormente.

Verifique:
sudo systemctl status ssh
Se estiver ativo, o acesso estará disponível.

De outro computador, utilize:
ssh loja@IP_DO_SERVIDOR
Para descobrir o IP da máquina:
hostname -I
Exemplo de acesso:
ssh loja@192.168.1.100
Senha:
loja
7. Configurar acesso remoto pelo RDP
O XRDP permitirá acessar a interface gráfica do Zorin pelo Windows.

Configure a sessão XFCE do usuário:
echo "startxfce4" | sudo tee /home/loja/.xsession
Ajuste o proprietário:
sudo chown loja:loja /home/loja/.xsession
Adicione o usuário ao grupo necessário para certificados:
sudo adduser xrdp ssl-cert
Reinicie:
sudo systemctl restart xrdp
Verifique:
sudo systemctl status xrdp
No Windows:
1. Pressione Win + R.
2. Digite mstsc.
3. Informe o IP do servidor.
4. Clique em Conectar.
5. Entre com usuário loja e senha loja.
introserv.com
8. Liberar as portas no firewall
Se utilizar UFW:
sudo ufw allow 22/tcp
sudo ufw allow 21/tcp
sudo ufw allow 40000:40100/tcp
sudo ufw allow 3389/tcp
Ative:
sudo ufw enable
Confira:
sudo ufw status
Portas utilizadas:
Serviço	Porta
SSH	22
FTP	21
FTP passivo	40000–40100
RDP	3389
MySQL	3306 (não liberar externamente)
HTTP	80
9. Testar todos os serviços
Execute os testes abaixo:
Serviço	Como testar
MySQL	sudo systemctl status mysql
FTP	sudo systemctl status vsftpd
SSH	sudo systemctl status ssh
RDP	sudo systemctl status xrdp
Você pode testar os acessos a partir de outro computador da rede:
Dados de acesso do servidor
Serviço	Endereço
phpMyAdmin	http://IP/phpmyadmin
FTP	ftp://IP_DO_SERVIDOR
SSH	ssh loja@IP_DO_SERVIDOR
RDP	IP_DO_SERVIDOR:3389
Credenciais
- Usuário: loja
- Senha: loja
- Banco de dados: loja
10. Resultado esperado
Configuração planejada
MySQL + phpMyAdmin
Configurado
FTP – VSFTPD
Configurado
SSH
Configurado
RDP – XRDP
Configurado
Os serviços estarão configurados após executar os comandos e confirmar os testes.

Recomendação de segurança: a senha loja é muito fraca. Utilize-a somente em laboratório ou rede isolada. Não exponha FTP, SSH ou RDP diretamente à internet com essa senha. Restrinja as portas à rede local e use senhas fortes para produção.
Uma pergunta importante: esse servidor será utilizado em uma rede local, com outros computadores Windows acessando o Linux, ou será acessado pela internet?

Isso muda a configuração de segurança e do FTP/RDP.