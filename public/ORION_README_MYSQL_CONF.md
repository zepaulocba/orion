# Orion Mother Terminal — Baseline (2025-09-03)

## Padrão de navegação
- /  -> /login.html
- Login OK -> /dashboard.html
- Admin opcional via /admin.html (acesso pelo dashboard)

## Arquivos principais
- /var/www/html/login.html — Tela de login (POST /api/login com {identifier,password})
- /var/www/html/dashboard.html — Dashboard (usa /api/health e /api/users)
- /var/www/html/mother/imagenoficial1.jpg — Logomarca oficial
- /etc/apache2/conf-available/orion-urls.confs — Redirecionamentos

## Testes rápidos
curl -sS -o /tmp/health80.json -w "HTTP %{http_code}\n" http://localhost/api/health; echo BODY:; cat /tmp/health80.json; echo
curl -sI http://localhost/dashboard.html | sed -n "1p"
curl -sS -o /tmp/login80.json -w "HTTP %{http_code}\n" -X POST http://localhost/api/login -H "Content-Type: application/json" -d identifier:orion; echo ---- BODY ----; cat /tmp/login80.json; echo

## Dicas
Se login redirecionar para /admin.html: grep -RIl "/admin\.html" /var/www/html | xargs -r sudo sed -i "s|/admin\.html|/dashboard.html|g"
Se dashboard 404: ls -l /var/www/html/dashboard.html
Se logo não aparece: ls -lh /var/www/html/mother/imagenoficial1.jpg
Tem um passo a passo aqui, mais tem que ser adaptado não existe mais login em mother, é tudo no servidor orion, veja o que voce consegue aproveitar, e principalmente simplificar esse sistema de autenticação de usuario, depois vamos criar a pagina dashboard que eceber o usuario logado, vou te enviar mais nao misture nada de mother novamente é tudo voltado para o servidor orion

@Orion_Robitics#
Calma ai mother, nosso banco de dados do usuarios sera o cadastro do tripulante para entrar na nave orion, entao precisamos de algumas informações importantes, precisamos saber o telefone da pessoa na hora do cadastro ja colocar uma mascara na pagina para ler DDD+NUMERO 65-98402-4891, precisamos tambem de uma foto do tripulante campo avatar
parei nesse comando 

sudo mysql

CREATE USER IF NOT EXISTS 'orion_app'@'localhost' IDENTIFIED BY '@Orion_Robotics_2025#';
GRANT SELECT, INSERT, UPDATE, DELETE ON orion_auth.* TO 'orion_app'@'localhost';
FLUSH PRIVILEGES;

5. Criar admin inicial

Gerar hash seguro da senha no terminal:
php -r 'echo password_hash("Admin@2025", PASSWORD_DEFAULT), PHP_EOL;'
$2y$10$1oUbHvsHET2K81gCCH1MluVtXEKhDIhWgMYfH7t7pp7LvED6p3KGC


USE orion_auth;
INSERT INTO users (username, email, senha_hash, role, is_active)
VALUES ('admin', 'admin@orion', '$2y$10$1oUbHvsHET2K81gCCH1MluVtXEKhDIhWgMYfH7t7pp7LvED6p3KGC', 'admin', 1);
