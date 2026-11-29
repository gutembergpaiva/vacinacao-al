# Vacinação em Alagoas

Projeto Integrador IV-B. Cadastro e consulta de cidades e pontos de vacinação em Laravel com SQLite.

## Como rodar

Com PHP 8.2 ou superior, `pdo_sqlite` e Composer instalados, abra a pasta `vacinacao-al` no PowerShell e rode:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
if (-not (Test-Path .\database\database.sqlite)) { New-Item -ItemType File .\database\database.sqlite }
php artisan migrate --seed
php -S 127.0.0.1:54321 -t public
```

Abra [127.0.0.1:54321](http://127.0.0.1:54321). A tela tem uma aba para pontos de vacinação e outra para cidades.

## API

| Consulta ou ação | Cidade | Ponto de vacinação |
|---|---|---|
| Listar | `GET /cities` | `GET /vaccination-points/{cityId}` |
| Consultar um registro | `GET /cities/{id}` | `GET /vaccination-points/{id}/details` |
| Cadastrar | `POST /cities` | `POST /vaccination-points` |
| Editar | `PATCH /cities/{id}` | `PATCH /vaccination-points/{id}` |
| Excluir | `DELETE /cities/{id}` | `DELETE /vaccination-points/{id}` |

Para testar, abra [`/vaccination-points/1`](http://127.0.0.1:54321/vaccination-points/1). A API retorna os pontos de Maceió em JSON. Se o ID da cidade não existir, retorna `404`.

## Organização

A tela e a API rodam na mesma aplicação para facilitar a instalação. As rotas levam a requisição ao controller, que valida os dados e devolve a resposta em JSON. Os modelos acessam o SQLite pelo Eloquent. Cada ponto guarda o `city_id` da cidade a que pertence.

## Carga inicial

O banco começa com sete pontos em três cidades. As fontes dos endereços e contatos são as prefeituras.

- Maceió. [Rede Básica de Serviços](https://maceio.al.gov.br/p/sms/rede-basica-de-servicos)
- Arapiraca. [4º Centro de Saúde](https://transparencia.integra.arapiraca.al.gov.br/estrutura), [UBS Pau D’Arco](https://transparencia.arapiraca.al.gov.br/unidades_profissionais/15) e [telefones municipais](https://web.arapiraca.al.gov.br/a-prefeitura/telefones/)
- Palmeira dos Índios. [UBS João Soares Pinto](https://palmeiradosindios.al.gov.br/quarta-feira-historica-prefeitura-inaugura-ubs-integrada-joao-soares-pinto-para-atender-cerca-de-10-mil-pessoas/) e [Central de Marcações](https://palmeiradosindios.al.gov.br/central-de-marcacoes-agora-conta-com-atendimento-pelo-whatsapp/)
