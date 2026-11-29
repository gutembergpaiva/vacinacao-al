<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vacinação em Alagoas</title>
    <link rel="stylesheet" href="/vacinas.css?v=4">
    <script src="/vacinas.js?v=6" defer></script>
</head>
<body>
<main>
    <header>
        <h1>Vacinação em Alagoas</h1>
        <p>Consulte os pontos cadastrados por município.</p>
    </header>
    <div class="layout">
        <section aria-labelledby="consultar">
            <h2 id="consultar" class="with-icon"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 2 4 4m-2-2-4 4m-5-3 8 8m-2-2-7 7-4 1-1-1 1-4 7-7M5 19l-3 3m7-11 2 2m2-6 2 2"/></svg>Pontos de vacinação</h2>
            <label for="filter-city">Município</label>
            <select id="filter-city" disabled><option>Carregando municípios…</option></select>
            <p id="results-status" role="status"></p>
            <ul id="results"></ul>
        </section>
        <section aria-label="Cadastros">
            <div class="tabs" role="tablist" aria-label="Tipo de cadastro">
                <button type="button" id="tab-point" role="tab" aria-selected="true" aria-controls="panel-point">Ponto de vacinação</button>
                <button type="button" id="tab-city" role="tab" aria-selected="false" aria-controls="panel-city" tabindex="-1">Cidade</button>
            </div>
            <div id="panel-point" role="tabpanel" aria-labelledby="tab-point">
                <h2 id="cadastrar">Cadastrar ponto</h2>
                <form id="point-form">
                    <label for="point-city">Município</label>
                    <select id="point-city" name="city_id" required disabled>
                        <option value="">Carregando municípios…</option>
                    </select>
                    <label for="point-name">Nome da unidade</label>
                    <input id="point-name" name="name" required maxlength="150">
                    <label for="point-address">Endereço</label>
                    <input id="point-address" name="address" required maxlength="255">
                    <label for="point-phone" class="with-icon"><svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 18 18 0 0 1-7.9-2.8 18 18 0 0 1-7-7 18 18 0 0 1-2.8-8A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.7 3.2a2 2 0 0 1-.5 2.1L8 10.3a14 14 0 0 0 5.7 5.7l1.3-1.3a2 2 0 0 1 2.1-.5l3.2.7A2 2 0 0 1 22 16.9Z"/></svg>Telefone</label>
                    <input id="point-phone" name="phone" type="tel" autocomplete="tel" placeholder="(82) 99999-9999" required maxlength="25">
                    <label for="point-vaccines">Vacinas disponíveis (opcional)</label>
                    <textarea id="point-vaccines" rows="3" aria-describedby="vaccines-help"></textarea>
                    <small id="vaccines-help">Informe uma vacina por linha.</small>
                    <div class="actions">
                        <button type="submit" disabled>Salvar ponto</button>
                        <button type="button" id="cancel-edit" class="secondary" hidden>Cancelar edição</button>
                    </div>
                    <p id="form-status" role="status"></p>
                </form>
            </div>
            <div id="panel-city" role="tabpanel" aria-labelledby="tab-city" hidden>
                <form id="city-form">
                    <h2 id="city-form-title">Cadastrar cidade</h2>
                    <label for="city-name">Nome da cidade</label>
                    <input id="city-name" name="name" maxlength="120" required>
                    <div class="actions">
                        <button type="submit">Salvar cidade</button>
                        <button type="button" id="cancel-city-edit" class="secondary" hidden>Cancelar edição</button>
                    </div>
                </form>
                <div class="city-management">
                    <label for="manage-city">Cidade cadastrada</label>
                    <select id="manage-city" disabled><option value="">Selecione uma cidade</option></select>
                    <div class="actions">
                        <button type="button" id="edit-city" disabled>Editar cidade</button>
                        <button type="button" id="delete-city" class="danger" disabled>Excluir cidade</button>
                    </div>
                </div>
                <p id="city-status" role="status"></p>
            </div>
        </section>
    </div>
    <footer>Projeto Integrador IV-B · Catálogo acadêmico</footer>
</main>
</body>
</html>
