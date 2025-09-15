Passo a passo do desenvolvimento

Configuração inicial
Primeiro, segui o processo de criação da conexão com o MariaDB.
Em seguida, executei o comando:

docker-compose up -d


para iniciar os containers.
Depois, testei a conexão com o banco e acessei a aplicação em http://localhost:8080, obtendo sucesso.

Estrutura da aplicação
Após a configuração inicial, criei os arquivos necessários para iniciar o projeto, começando pelo index.php.

Montei a estrutura base da aplicação.

Adiantei a parte do CSS para estilização.

Usei JavaScript para capturar interações da tela (como checkboxes e edição dos cards).

Utilizei a classe hidden para controlar a exibição de elementos.

Implementei AJAX que foi usado no update para atualizar os cards finalizados.

Banco de dados
Criei as tabelas principais:


CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pendente', 'concluida') DEFAULT 'pendente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

Essas tabelas são utilizadas para armazenar as informações da aplicação.

CRUD (Actions)
Criei uma pasta chamada actions, responsável pelas operações CRUD.

Insert: capturei os valores dos inputs e inseri os dados no banco.

Delete: utilizei GET para recuperar o id da URL e excluir o card correspondente.

Update: implementei uma lógica para capturar corretamente o id do card e evitar que todos fossem abertos para edição.

Criei um arquivo separado para atualizar o status das tarefas (finalizadas ou não).

Usei AJAX para enviar os valores ($id e $status) e realizar o update de forma dinâmica.

Autenticação (Login e Cadastro)

Criei a tela de login, validando os usuários registrados manualmente no banco de dados.

Desenvolvi um CSS específico para o login, que também foi reaproveitado na tela de cadastro, mantendo a consistência visual.

A lógica de inserção do cadastro foi baseada no que já havia sido feito no index.php.

![Tela de Cadastro](./src/img/cadastro.png)
![Tela de Login](./src/img/login.png)
![Tela de Tarefas](./src/img/principal.png)


👨‍💻 Autor

Desenvolvido por Filipe Meneses Vieira
