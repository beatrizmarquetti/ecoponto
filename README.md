# ♻️ EcoPonto — Sistema de Gestão de Coleta Seletiva

Aplicação base desenvolvida em **Laravel 12** + **SQLite** para a avaliação prática de recuperação da disciplina de **Desenvolvimento de Sistemas Web**.

---

## Como executar o projeto localmente

Siga os passos abaixo no terminal após criar seu repositório a partir deste template e cloná-lo na sua máquina:

1. **Instale as dependências do PHP:**
```bash
   composer install

```

2. **Configure o arquivo de ambiente e gere a chave da aplicação:**
```bash
cp .env.example .env
php artisan key:generate

```

3. **Crie as tabelas e popule o banco de dados SQLite:**
```bash
php artisan migrate --seed

```

*(Caso o terminal pergunte se deseja criar o arquivo `database.sqlite`, digite `yes` ou pressione `Enter`).*
4. **Inicie o servidor local:**
```bash
php artisan serve

```

Acesse no navegador: **http://127.0.0.1:8000**

---

## Checklist de Entregas da Avaliação

* [ ] Criar repositório a partir deste template e montar quadro Kanban no **GitHub Projects**.
* [ ] Preencher a seção **Documentação da Evolução** abaixo (Requisitos, Regra de Negócio e DER).
* [ ] Criar Model, Migration e Controller para `Descarte` com relacionamento `1:N` (`PontoColeta` -> `Descarte`).
* [ ] Implementar cadastro de descartes com validação (`peso_kg > 0`), bloqueio para pontos inativos e soma total arrecadada na listagem.

---

## Documentação da Evolução *(Preencher durante exame)*

### 1. Requisitos Funcionais (RF)

* **RF01:** *(Descreva aqui o primeiro requisito funcional)*
* **RF02:** *(Descreva aqui o segundo requisito funcional)*

### 2. Regra de Negócio (RN)

* **RN01:** *(Descreva aqui a regra de negócio implementada)*

### 3. Diagrama Entidade-Relacionamento (DER)

*(Atualize o diagrama abaixo incluindo a entidade `DESCARTE` e seu relacionamento com `PONTO_COLETA`)*

```mermaid
erDiagram
PontoColeta ||--o{ Descarte : recebe
PontoColeta {
bigint id PK
string nome
boolean ativo
}
Descarte {
bigint id PK
bigint ponto_coleta_id FK
string cidadao_nome
decimal peso_kg
timestamp created_at
timestamp updated_at
}
```
