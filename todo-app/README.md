# Todo App - Sistema de Gestão de Tarefas

Este é um projeto de To-Do List desenvolvido em PHP puro, como parte de um desafio técnico. A ideia foi construir uma aplicação simples e organizada, onde cada usuário pode se registrar, fazer login e gerenciar suas próprias tarefas. O ambiente roda em Docker (PHP + Apache + MariaDB).

---
## Como Rodar o Projeto

### Pré-requisitos:
* Docker
* Docker Compose

### Passos para rodar:

**1. Clone o repositório:**

    git clone <URL_DO_REPOSITORIO>
    cd todo-app

**2. Suba os containers:**

    docker-compose up -d --build

**3. Crie as tabelas no banco:**
* **Linux/Mac:**

  docker-compose exec db mariadb -u root -p'example_root_password' todo_db < migrations/create_tables.sql

* **Windows (PowerShell):**

  Get-Content migrations/create_tables.sql | docker-compose exec -T db mariadb -u root -p'example_root_password' todo_db

**4. Acesse a aplicação no navegador:**

Abra http://localhost:8080

Agora você pode começar a usar a aplicação.

---
## Arquitetura do Projeto

O sistema segue um padrão MVC com camadas extras para manter o código limpo e fácil de manter:

* **Models** (`/src/models`): Representam as entidades (ex: User, Task).
* **Views** (`/src/views`): Interface simples em HTML/PHP.
* **Controllers** (`/src/controllers`): Recebem as requisições e chamam os serviços.
* **Services** (`/src/services`): Regras de negócio (ex: criar usuário, atualizar tarefa).
* **Repositories** (`/src/repositories`): Lidam diretamente com o banco.

---
## Arquivos importantes

* **.htaccess**: Configura o roteamento no Apache para termos URLs amigáveis (ex: `/login`, `/tasks`) em vez de arquivos `.php`.
* **Dockerfile**: Cria a imagem customizada do PHP/Apache, habilitando `mysqli` e `mod_rewrite`.
* **docker-compose.override.yml**: Faz o Docker usar nossa imagem customizada sem mexer no `docker-compose.yml` original.

---
## Banco de Dados

O banco é relacional e utiliza MariaDB. As tabelas e campos são definidos da seguinte forma:

### Tabela `users`
* **id**: Identificador único do usuário.
* **name**: Nome do usuário.
* **email**: Email do usuário (único para evitar duplicação).
* **password_hash**: Hash da senha do usuário.

### Tabela `tasks`
* **id**: Identificador único da tarefa.
* **title**: Título da tarefa.
* **description**: Descrição da tarefa.
* **status**: Status da tarefa (ex: pendente, concluída).
* **user_id**: Relacionamento com a tabela `users` (quando o usuário é apagado, suas tarefas também são removidas com `ON DELETE CASCADE`).