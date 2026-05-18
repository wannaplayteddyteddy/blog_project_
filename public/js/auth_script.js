const container = document.getElementById('container');
const registerBtn = document.getElementById('registerBtn');
const loginBtn = document.getElementById('loginBtn');

registerBtn.addEventListener('click', () => {
    container.classList.add("active");
});

loginBtn.addEventListener('click', () => {
    container.classList.remove("active");
});

function handleLogin(event) {
    event.preventDefault();
    const errorDiv = document.getElementById('login-error');
    errorDiv.textContent = "";

    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-pass').value;
    const rememberChecked = document.getElementById('login-remember').checked;

    if (!email || !password) {
        errorDiv.textContent = "Please fill in all fields.";
        return;
    }

    const data = new URLSearchParams();
    data.append('email', email);
    data.append('password', password);
    if (rememberChecked) {
        data.append('remember', '1');
    }

    fetch('../../controllers/AuthController.php?action=login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: data
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            window.location.href = '../profile/edit.php';
        } else {
            errorDiv.textContent = data.error;
        }
    })
    .catch(err => {
        console.error("Login Fetch Error:", err);
        errorDiv.textContent = "Server communication failure.";
    });
}

function handleRegister(event) {
    event.preventDefault();
    const errorDiv = document.getElementById('register-error');
    errorDiv.textContent = "";

    const name = document.getElementById('reg-name').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const password = document.getElementById('reg-pass').value;
    const isAuthor = document.getElementById('reg-author').checked;

    if (!name || !email || !password) {
        errorDiv.textContent = "All input fields are completely required.";
        return;
    }

    if (password.length < 8) {
        errorDiv.textContent = "Password must be at least 8 characters long.";
        return;
    }

    const data = new URLSearchParams();
    data.append('name', name);
    data.append('email', email);
    data.append('password', password);
    data.append('role', isAuthor ? 'author' : 'reader');

    fetch('../../controllers/AuthController.php?action=register', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: data
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("Registration complete! You can now log in securely.");
            container.classList.remove("active");
            document.getElementById('reg-name').value = '';
            document.getElementById('reg-email').value = '';
            document.getElementById('reg-pass').value = '';
            document.getElementById('reg-author').checked = false;
        } else {
            errorDiv.textContent = data.error;
        }
    })
    .catch(err => {
        console.error("Registration Fetch Error:", err);
        errorDiv.textContent = "Server communication failure.";
    });
}