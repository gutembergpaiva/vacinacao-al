const filter = document.querySelector('#filter-city');
const form = document.querySelector('#point-form');
const pointCity = document.querySelector('#point-city');
const pointName = document.querySelector('#point-name');
const pointAddress = document.querySelector('#point-address');
const pointPhone = document.querySelector('#point-phone');
const pointVaccines = document.querySelector('#point-vaccines');
const formHeading = document.querySelector('#cadastrar');
const submit = form.querySelector('button[type="submit"]');
const cancelEdit = document.querySelector('#cancel-edit');
const pointTab = document.querySelector('#tab-point');
const tabs = [...document.querySelectorAll('[role="tab"]')];
const results = document.querySelector('#results');
const resultsStatus = document.querySelector('#results-status');
const formStatus = document.querySelector('#form-status');
const cityForm = document.querySelector('#city-form');
const cityName = document.querySelector('#city-name');
const cityFormTitle = document.querySelector('#city-form-title');
const citySave = cityForm.querySelector('button[type="submit"]');
const citySelect = document.querySelector('#manage-city');
const cityStatus = document.querySelector('#city-status');
const cityEdit = document.querySelector('#edit-city');
const cityDelete = document.querySelector('#delete-city');
const cityCancel = document.querySelector('#cancel-city-edit');
let cities = [];
let editingCityId = null;
let savingCity = false;
let pointsRequest;
let editingId = null;

async function request(path, options = {}) {
    const response = await fetch(path, {
        ...options,
        headers: { Accept: 'application/json', ...options.headers },
    });
    if (response.status === 204) return;

    const data = await response.json();

    if (!response.ok) {
        const errors = Object.values(data.errors ?? {}).flat();
        const message = response.status < 500 && data.message;
        throw new Error(errors.join(' ') || message || 'Falha na comunicação com a API.');
    }

    return data;
}

function showStatus(element, message, isError = false) {
    element.textContent = message;
    element.dataset.error = String(isError);
}

function selectTab(selected) {
    for (const tab of tabs) {
        const active = tab === selected;
        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;
        document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    }
}

for (const [index, tab] of tabs.entries()) {
    tab.addEventListener('click', () => selectTab(tab));
    tab.addEventListener('keydown', event => {
        const nextIndex = {
            ArrowLeft: (index + tabs.length - 1) % tabs.length,
            ArrowRight: (index + 1) % tabs.length,
            Home: 0,
            End: tabs.length - 1,
        }[event.key];

        if (nextIndex === undefined) return;
        event.preventDefault();
        selectTab(tabs[nextIndex]);
        tabs[nextIndex].focus();
    });
}

function formatPhone(value) {
    let digits = value.replace(/[^0-9]/g, '');

    if (value.trimStart().startsWith('+') && digits && !digits.startsWith('55')) {
        return '+' + digits.slice(0, 15);
    }

    let prefix = '';
    if (value.trimStart().startsWith('+') && digits.startsWith('55')) {
        prefix = '+55';
        digits = digits.slice(2);
    }

    if (!digits) return prefix || (value.trimStart().startsWith('+') ? '+' : '');
    if (prefix) prefix += ' ';

    if (digits.startsWith('0800')) {
        const exchange = digits.slice(4, 7);
        const subscriber = digits.slice(7, 11);
        return prefix + '0800' + (exchange ? '-' + exchange : '') + (subscriber ? '-' + subscriber : '');
    }

    const area = digits.slice(0, 2);
    const number = digits.slice(2, 11);
    const split = number.length > 8 ? 5 : 4;
    const formatted = number.length > split
        ? number.slice(0, split) + '-' + number.slice(split)
        : number;
    return prefix + (number ? '(' + area + ') ' + formatted : area);
}

pointPhone.addEventListener('input', () => {
    const value = pointPhone.value;
    const caret = pointPhone.selectionStart ?? value.length;
    const digitsBefore = value.slice(0, caret).replace(/[^0-9]/g, '').length;
    const formatted = formatPhone(value);
    if (formatted === value) return;

    pointPhone.value = formatted;
    if (caret === value.length) return;

    let next = 0;
    let digits = 0;
    while (next < formatted.length && digits < digitsBefore) {
        if (/[0-9]/.test(formatted[next])) digits++;
        next++;
    }
    pointPhone.setSelectionRange(next, next);
});

function resetForm(cityId) {
    editingId = null;
    form.reset();
    pointCity.value = cityId;
    formHeading.textContent = 'Cadastrar ponto';
    submit.textContent = 'Salvar ponto';
    cancelEdit.hidden = true;
}

function editPoint(point) {
    if (submit.disabled) return;

    selectTab(pointTab);
    editingId = point.id;
    pointCity.value = point.city_id;
    pointName.value = point.name;
    pointAddress.value = point.address ?? '';
    pointPhone.value = formatPhone(point.phone ?? '');
    pointVaccines.value = point.vaccines.join('\n');
    formHeading.textContent = 'Editar ponto';
    submit.textContent = 'Salvar alterações';
    cancelEdit.hidden = false;
    showStatus(formStatus, '');
    pointName.focus();
}

function renderPoint(point) {
    const item = document.createElement('li');
    const name = document.createElement('strong');
    const address = document.createElement('p');
    name.textContent = point.name;
    address.textContent = point.address || 'Endereço não informado.';
    const vaccines = document.createElement('p');
    vaccines.textContent = point.vaccines.length
        ? 'Vacinas disponíveis: ' + point.vaccines.join(', ')
        : 'Vacinas não informadas.';
    const phone = document.createElement('p');
    if (point.phone) {
        const link = document.createElement('a');
        link.href = 'tel:' + point.phone.replace(/[^+0-9]/g, '');
        link.textContent = point.phone;
        const icon = pointPhone.labels[0].querySelector('svg').cloneNode(true);
        phone.className = 'with-icon';
        phone.append(icon, (point.phone_label ?? 'Telefone') + ': ', link);
    } else {
        phone.textContent = 'Telefone não informado.';
    }
    item.append(name, address, phone, vaccines);

    if (point.source_url) {
        const source = document.createElement('a');
        source.href = point.source_url;
        source.textContent = 'Fonte municipal';
        item.append(source);
    }

    const actions = document.createElement('div');
    const edit = document.createElement('button');
    edit.type = 'button';
    edit.textContent = 'Editar';
    edit.setAttribute('aria-label', 'Editar ' + point.name);
    edit.addEventListener('click', () => editPoint(point));
    actions.className = 'actions';
    const remove = document.createElement('button');
    remove.type = 'button';
    remove.className = 'danger';
    remove.textContent = 'Excluir';
    remove.setAttribute('aria-label', 'Excluir ' + point.name);
    remove.addEventListener('click', () => deletePoint(point, remove));
    actions.append(edit, remove);
    item.append(actions);

    return item;
}

async function deletePoint(point, button) {
    if (submit.disabled || !window.confirm('Excluir o ponto "' + point.name + '"?')) return;

    button.disabled = true;

    try {
        await request('/vaccination-points/' + point.id, { method: 'DELETE' });
        if (editingId === point.id) resetForm(filter.value);
        showStatus(formStatus, 'Ponto excluído.');
        await loadPoints();
    } catch (error) {
        showStatus(formStatus, error.message, true);
    } finally {
        button.disabled = false;
    }
}

async function loadPoints() {
    pointsRequest?.abort();
    const current = new AbortController();
    pointsRequest = current;
    results.replaceChildren();
    if (!filter.value) {
        showStatus(resultsStatus, 'Cadastre uma cidade para consultar os pontos.');
        return;
    }
    showStatus(resultsStatus, 'Carregando pontos…');

    try {
        const points = await request('/vaccination-points/' + filter.value, { signal: current.signal });
        if (current.signal.aborted) return;

        results.replaceChildren(...points.map(renderPoint));
        const message = points.length
            ? `${points.length} ${points.length === 1 ? 'ponto cadastrado' : 'pontos cadastrados'}`
            : 'Nenhum ponto cadastrado para este município.';
        showStatus(resultsStatus, message);
    } catch {
        if (!current.signal.aborted) {
            showStatus(resultsStatus, 'Não foi possível carregar os pontos.', true);
        }
    }
}

function updateCityActions() {
    cityEdit.disabled = savingCity || !citySelect.value;
    cityDelete.disabled = savingCity || !citySelect.value;
    citySave.disabled = savingCity;
    cityCancel.disabled = savingCity;
}

async function loadCities(selectedCity = citySelect.value) {
    cities = await request('/cities');
    const previousFilter = filter.value;
    const previousPointCity = pointCity.value;
    const defaultId = String((cities.find(city => city.name === 'Maceió') ?? cities[0])?.id ?? '');
    const options = () => cities.map(city => new Option(city.name, city.id));

    filter.replaceChildren(...options());
    pointCity.replaceChildren(new Option('Selecione um município', ''), ...options());
    citySelect.replaceChildren(new Option('Selecione uma cidade', ''), ...options());
    filter.value = cities.some(city => String(city.id) === previousFilter) ? previousFilter : defaultId;
    pointCity.value = cities.some(city => String(city.id) === previousPointCity) ? previousPointCity : filter.value;
    citySelect.value = cities.some(city => String(city.id) === selectedCity) ? selectedCity : '';
    filter.disabled = cities.length === 0;
    pointCity.disabled = cities.length === 0;
    submit.disabled = cities.length === 0;
    citySelect.disabled = cities.length === 0;
    updateCityActions();
    await loadPoints();
}

function resetCityForm() {
    editingCityId = null;
    cityForm.reset();
    cityFormTitle.textContent = 'Cadastrar cidade';
    citySave.textContent = 'Salvar cidade';
    cityCancel.hidden = true;
}

citySelect.addEventListener('change', updateCityActions);
cityEdit.addEventListener('click', () => {
    const city = cities.find(item => String(item.id) === citySelect.value);
    if (!city) return;

    editingCityId = city.id;
    cityName.value = city.name;
    cityFormTitle.textContent = 'Editar cidade';
    citySave.textContent = 'Salvar alterações';
    cityCancel.hidden = false;
    showStatus(cityStatus, '');
    cityName.focus();
});
cityCancel.addEventListener('click', () => {
    resetCityForm();
    showStatus(cityStatus, '');
});
cityForm.addEventListener('submit', async event => {
    event.preventDefault();
    const isEditing = editingCityId !== null;
    const path = isEditing ? '/cities/' + editingCityId : '/cities';
    const data = Object.fromEntries(new FormData(cityForm));
    savingCity = true;
    updateCityActions();
    showStatus(cityStatus, 'Salvando cidade…');

    try {
        const city = await request(path, {
            method: isEditing ? 'PATCH' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        resetCityForm();
        await loadCities(String(city.id));
        showStatus(cityStatus, isEditing ? 'Cidade atualizada.' : 'Cidade cadastrada.');
    } catch (error) {
        showStatus(cityStatus, error.message, true);
    } finally {
        savingCity = false;
        updateCityActions();
    }
});
cityDelete.addEventListener('click', async () => {
    const city = cities.find(item => String(item.id) === citySelect.value);
    if (!city || !window.confirm('Excluir a cidade "' + city.name + '"?')) return;

    savingCity = true;
    updateCityActions();

    try {
        await request('/cities/' + city.id, { method: 'DELETE' });
        if (editingCityId === city.id) resetCityForm();
        await loadCities('');
        showStatus(cityStatus, 'Cidade excluída.');
    } catch (error) {
        showStatus(cityStatus, error.message, true);
    } finally {
        savingCity = false;
        updateCityActions();
    }
});

filter.addEventListener('change', loadPoints);
cancelEdit.addEventListener('click', () => {
    resetForm(filter.value);
    showStatus(formStatus, '');
});
form.addEventListener('submit', async event => {
    event.preventDefault();
    const isEditing = editingId !== null;
    const path = isEditing ? '/vaccination-points/' + editingId : '/vaccination-points';
    const data = Object.fromEntries(new FormData(form));
    data.vaccines = pointVaccines.value.split('\n').map(name => name.trim()).filter(Boolean);
    submit.disabled = true;
    cancelEdit.disabled = true;
    showStatus(formStatus, 'Salvando ponto…');

    try {
        const point = await request(path, {
            method: isEditing ? 'PATCH' : 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data),
        });
        filter.value = String(point.city_id);
        resetForm(filter.value);
        showStatus(formStatus, isEditing ? 'Ponto atualizado com sucesso.' : 'Ponto cadastrado com sucesso.');
        await loadPoints();
    } catch (error) {
        showStatus(formStatus, error.message, true);
    } finally {
        submit.disabled = false;
        cancelEdit.disabled = false;
    }
});
loadCities().catch(() => {
    showStatus(resultsStatus, 'Não foi possível carregar os municípios.', true);
});
