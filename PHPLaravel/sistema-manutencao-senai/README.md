# Sistema de Manutenção SENAI - Estudo do View Blade

## Criação do Projeto usando composer

```bash
composer create-project larave/laravel sistema-manutencao-senai
```

## Configurar `.env`

inserir as informações da base dados e a chave de criptografia caso necessário

```ini
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=manutencao_senai
DB_USERNAME=postgres
DB_PASSWORD=postgres
```

>[!OBS]
> Criar o banco de dados `CREATE DATABASE manutencao_senai`

## Camada de Modelos de Domínio(`app/Models`)
Os Models são responsáveis po encapsular as regras de negócio da aplicção, métodos de consulta e consistência dos dados.

```mermaid
erDiagram

    Equipamento {
        bigint id PK
        string tag UK
        string nome
        string setor
        string criticidade
        string status
        datetime created_at
    }

    OrdensServico {
        bigint id PK
        string codigo UK
        string titulo
        bigint equipamento_id FK
        string tipo
        string prioridade
        string status
        string tecnico
        datetime data_abertura
        datetime prazo_limite
        datetime updated_at
    } 

    Equipamento ||--o{ OrdenServico : "possui"

```

Comando no Artisan
`php artisan make:model Equipamento -m`
`php artisan make:model OrdenServico -m`

