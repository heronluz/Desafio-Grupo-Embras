# Desafio Técnico CRUD

## Sobre o Projeto

Este projeto consiste em uma aplicação fullstack para gerenciamento de
publicidades por estado, permitindo criação, edição, listagem e
encerramento de registros com validações específicas de vigência e
sobreposição.

------------------------------------------------------------------------

# Arquitetura

## Backend

-   Laravel
-   PHP
-   PostgreSQL
-   Docker / Docker Compose

## Frontend

-   Angular (Standalone)
-   PrimeNG
-   Reactive Forms
-   HttpClient

------------------------------------------------------------------------

# Como Executar o Projeto

## Clonar o repositório

git clone https://github.com/heronluz/Desafio-Grupo-Embras.git

------------------------------------------------------------------------

# Backend (Docker)

cd backend\
docker compose up -d --build

Após subir os containers:

docker exec -it laravel_app php artisan migrate --seed

Backend disponível em:\
http://localhost:8000

API base:\
http://localhost:8000/api

------------------------------------------------------------------------

# Frontend (Local)

cd frontend\
npm install\
ng serve

Frontend disponível em:\
http://localhost:4200

------------------------------------------------------------------------

# Integração Frontend ↔ Backend

environment.ts: \frontend\src\environments\environments.ts

export const environment = { apiUrl: 'http://localhost:8000/api' };

E quando for passar para container:

apiUrl: 'http://backend:8000/api'

------------------------------------------------------------------------

# Banco de Dados

O banco é criado automaticamente via migrations do Laravel.

Para recriar o banco:

docker exec -it laravel_app php artisan migrate:fresh --seed

Não é necessário importar arquivos sql.

------------------------------------------------------------------------

# Funcionalidades Implementadas

-   CRUD completo de publicidades
-   Upload de imagem com preview imediato
-   Validação de sobreposição por estado
-   Encerramento lógico (Fiz substituindo o delete físico, porém tive problemas e pensei em retornar ao delete físico mas não consegui concluir a tempo)
-   Listagem apenas de publicidades ativas e encerradas (pelo encerramento lógico, mas eu iria mudar para apresentar apenas as ativas mesmo como pedia o desafio)
-   Filtros por título e múltiplos estados
-   Modal reativo com PrimeNG
-   Atualização automática após salvar

------------------------------------------------------------------------

# Decisões Técnicas

-   Utilização de migrations para versionamento do banco.
-   Exclusão lógica para manter integridade histórica (Encerrado mas não apagado, assim mantem um historico de publicidades).
-   Validação de sobreposição implementada no backend.
-   Frontend estruturado com Reactive Forms.
-   Separação clara entre responsabilidades (API REST).

------------------------------------------------------------------------

# Melhorias Futuras

-   Containerização completa do frontend
-   Testes automatizados (PHPUnit)
-   CI/CD (GitHub Actions)

------------------------------------------------------------------------

# Referências e Documentação

-   https://docs.docker.com/
-   https://laravel.com/docs
-   https://angular.dev/
-   https://primeng.org/
-   https://docs.docker.com/

------------------------------------------------------------------------

# Considerações Finais

O projeto foi desenvolvido priorizando organização, separação de
responsabilidades e boas práticas de versionamento, grande parte da estruturação arquitetural e revisão técnica contou com auxílio de 
ferramentas de assistência baseadas em IA para otimização e organização.
Tentei algumas implementações extras porém excedeu o tempo o que prejudicou na finalização do projeto.
Apesar de não ter total propriedade e conhecimento nas tecnologias propostas para o desafio,
acredito ter alcançado um bom resultado no desafio proposto, além de ter agregado e muito na experiencia prática pessoal.

# Obrigado pela oportunidade !!
