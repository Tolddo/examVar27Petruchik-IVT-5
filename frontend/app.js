const apiUrl = 'http://127.0.0.1:8000/api';
const tokenKey = 'exam_var27_token';

const resultBox = document.getElementById('resultBox');
const profileBox = document.getElementById('profileBox');
const carsBox = document.getElementById('carsBox');
const logoutBtn = document.getElementById('logoutBtn');

let token = localStorage.getItem(tokenKey) || '';

function showResult(data) {
    resultBox.textContent = JSON.stringify(data, null, 2);
}

function headers() {
    const value = {
        Accept: 'application/json',
        'Content-Type': 'application/json'
    };

    if (token) {
        value.Authorization = `Bearer ${token}`;
    }

    return value;
}

async function request(path, options = {}) {
    const response = await fetch(`${apiUrl}${path}`, {
        ...options,
        headers: {
            ...headers(),
            ...(options.headers || {})
        }
    });

    if (response.status === 204) {
        return {};
    }

    const data = await response.json();

    if (!response.ok) {
        throw data;
    }

    return data;
}

function setToken(value) {
    token = value || '';

    if (token) {
        localStorage.setItem(tokenKey, token);
        logoutBtn.classList.remove('hidden');
        return;
    }

    localStorage.removeItem(tokenKey);
    logoutBtn.classList.add('hidden');
}

async function loadProfile() {
    if (!token) {
        profileBox.textContent = 'Сначала выполните вход.';
        return;
    }

    try {
        const data = await request('/profile');
        profileBox.innerHTML = `<strong>${data.data.name}</strong><br>${data.data.email}`;
        showResult(data);
    } catch (error) {
        profileBox.textContent = 'Токен не принят сервером.';
        setToken('');
        showResult(error);
    }
}

async function loadCars() {
    carsBox.innerHTML = '';

    try {
        const data = await request('/cars');
        showResult(data);

        data.data.forEach((car) => {
            const row = document.createElement('div');
            row.className = 'car';
            row.innerHTML = `
                <div>
                    <strong>${car.brand} ${car.model}</strong><br>
                    ${car.manufacture_year}, ${car.registration_number}, ${car.daily_price} руб., ${car.status}
                </div>
                <button class="danger" data-id="${car.id}">Удалить</button>
            `;
            carsBox.appendChild(row);
        });
    } catch (error) {
        carsBox.innerHTML = '<div class="muted">Нужна авторизация.</div>';
        showResult(error);
    }
}

document.getElementById('loginForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = new FormData(event.target);

    try {
        const data = await request('/login', {
            method: 'POST',
            body: JSON.stringify({
                email: form.get('email'),
                password: form.get('password'),
                device_name: 'external-frontend'
            })
        });

        setToken(data.access_token);
        showResult(data);
        await loadProfile();
        await loadCars();
    } catch (error) {
        showResult(error);
    }
});

document.getElementById('registerForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = new FormData(event.target);
    const password = form.get('password');

    try {
        const data = await request('/register', {
            method: 'POST',
            body: JSON.stringify({
                name: form.get('name'),
                email: form.get('email'),
                password,
                password_confirmation: password,
                device_name: 'external-frontend'
            })
        });

        setToken(data.access_token);
        showResult(data);
        await loadProfile();
        await loadCars();
    } catch (error) {
        showResult(error);
    }
});

document.getElementById('carForm').addEventListener('submit', async (event) => {
    event.preventDefault();
    const form = new FormData(event.target);

    try {
        const data = await request('/cars', {
            method: 'POST',
            body: JSON.stringify({
                brand: form.get('brand'),
                model: form.get('model'),
                manufacture_year: Number(form.get('manufacture_year')),
                vin: form.get('vin'),
                registration_number: form.get('registration_number'),
                daily_price: Number(form.get('daily_price')),
                status: form.get('status')
            })
        });

        showResult(data);
        await loadCars();
    } catch (error) {
        showResult(error);
    }
});

carsBox.addEventListener('click', async (event) => {
    if (!event.target.dataset.id) {
        return;
    }

    try {
        const data = await request(`/cars/${event.target.dataset.id}`, { method: 'DELETE' });
        showResult(data);
        await loadCars();
    } catch (error) {
        showResult(error);
    }
});

document.getElementById('loadCarsBtn').addEventListener('click', loadCars);

logoutBtn.addEventListener('click', async () => {
    try {
        await request('/logout', { method: 'POST' });
    } catch (error) {
        showResult(error);
    }

    setToken('');
    profileBox.textContent = 'Сначала выполните вход.';
    carsBox.innerHTML = '';
});

setToken(token);
loadProfile();
