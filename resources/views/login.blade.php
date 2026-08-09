
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fef3c7 0%, #111827 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #eaeaea;
            width: 400px;
            max-width: 100%;
            overflow: hidden;
        }

        .tabs {
            display: flex;
            background: #fafafa;
            border-bottom: 1px solid #eaeaea;
        }

        .tab {
            flex: 1;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            font-weight: 600;
            color: #888;
            transition: all 0.3s;
        }

        .tab.active {
            background: white;
            color: #667eea;
            border-bottom: 2px solid #667eea;
        }

        .form-container {
            padding: 40px;
        }

        .form {
            display: none;
        }

        .form.active {
            display: block;
        }

        h2 {
            margin-bottom: 30px;
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .forgot-link {
            display: block;
            text-align: right;
            margin-bottom: 20px;
            color: #667eea;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, opacity 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }

        .message {
            padding: 10px;
            margin-top: 15px;
            border-radius: 5px;
            text-align: center;
            font-size: 14px;
            display: none;
        }

        .message.success {
            background: #d4edda;
            color: #155724;
        }

        .message.error {
            background: #f8d7da;
            color: #721c24;
        }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            animation: fadeIn 0.2s ease;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: white;
            border-radius: 15px;
            padding: 35px;
            width: 400px;
            max-width: 90%;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            color: #888;
            cursor: pointer;
            width: auto;
            padding: 0;
        }

        .modal-close:hover {
            color: #333;
            transform: none;
            opacity: 1;
        }

        .modal h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 22px;
        }

        .modal p {
            color: #666;
            font-size: 14px;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-secondary {
            background: #f0f0f0;
            color: #555;
        }

        .btn-secondary:hover {
            background: #e0e0e0;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- <div class="tabs">
            <div class="tab active" onclick="switchTab('login', event)">Login</div>
            <div class="tab" onclick="switchTab('register', event)">Register</div>
        </div> --}}

        <div class="form-container">
            <!-- Login Form -->
            <!-- Login Form -->
            <div id="login" class="form active">
                <h2>Selamat Datang!</h2>

                @if ($errors->any())
                    <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Gunakan route('login') sesuai dengan yang didefinisikan di web.php --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" id="loginEmail" name="name" value="{{ old('name') }}" required placeholder="Your Username">
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="loginPassword" name="password" required placeholder="••••••••">
                    </div>

                    <!-- TAMBAHAN: Checkbox Ingat Saya -->
                    <div class="form-group" style="display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                        <input type="checkbox" id="remember" name="remember" value="1" style="width: auto; margin: 0; cursor: pointer;">
                        <label for="remember" style="margin: 0; font-size: 14px; cursor: pointer; color: #555;">Ingat Saya</label>
                    </div>

                    <a class="forgot-link" onclick="openModal()">Lupa password?</a>
                    <button type="submit">Login</button>
                    <div id="loginMessage" class="message"></div>
                </form>
            </div>

            <!-- Register Form -->
            <div id="register" class="form">
                <h2>Buat Akun</h2>
                <form onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" id="regName" required placeholder="Nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="regEmail" required placeholder="email@contoh.com">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="regPassword" required placeholder="••••••••" minlength="6">
                    </div>
                    <button type="submit">Register</button>
                    <div id="registerMessage" class="message"></div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Lupa Password -->
    <div class="modal-overlay" id="forgotModal">
        <div class="modal">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <h3>Lupa Password?</h3>
            <p>Masukkan email akun Anda. Kami akan mengirimkan link untuk mereset password.</p>
            <form onsubmit="handleForgotPassword(event)">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="forgotEmail" required placeholder="email@contoh.com">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit">Kirim Link</button>
                </div>
                <div id="forgotMessage" class="message"></div>
            </form>
        </div>
    </div>

    <script>
        function switchTab(tab, e) {
            document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.form').forEach(f => f.classList.remove('active'));

            e.target.classList.add('active');
            document.getElementById(tab).classList.add('active');
        }

        function handleLogin(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            const message = document.getElementById('loginMessage');

            const users = JSON.parse(localStorage.getItem('users') || '[]');
            const user = users.find(u => u.email === email && u.password === password);

            if (user) {
                message.className = 'message success';
                message.textContent = `Login berhasil! Selamat datang, ${user.name}`;
                message.style.display = 'block';
            } else {
                message.className = 'message error';
                message.textContent = 'Email atau password salah';
                message.style.display = 'block';
            }
        }

        function handleRegister(e) {
            e.preventDefault();
            const name = document.getElementById('regName').value;
            const email = document.getElementById('regEmail').value;
            const password = document.getElementById('regPassword').value;
            const message = document.getElementById('registerMessage');

            const users = JSON.parse(localStorage.getItem('users') || '[]');

            if (users.find(u => u.email === email)) {
                message.className = 'message error';
                message.textContent = 'Email sudah terdaftar';
                message.style.display = 'block';
                return;
            }

            users.push({ name, email, password });
            localStorage.setItem('users', JSON.stringify(users));

            message.className = 'message success';
            message.textContent = 'Registrasi berhasil! Silakan login';
            message.style.display = 'block';

            e.target.reset();

            setTimeout(() => {
                document.querySelector('.tab').click();
            }, 2000);
        }

        // Modal Functions
        function openModal() {
            document.getElementById('forgotModal').classList.add('active');
            document.getElementById('forgotMessage').style.display = 'none';
        }

        function closeModal() {
            document.getElementById('forgotModal').classList.remove('active');
            document.getElementById('forgotEmail').value = '';
            document.getElementById('forgotMessage').style.display = 'none';
        }

        function handleForgotPassword(e) {
            e.preventDefault();
            const email = document.getElementById('forgotEmail').value;
            const message = document.getElementById('forgotMessage');

            const users = JSON.parse(localStorage.getItem('users') || '[]');
            const user = users.find(u => u.email === email);

            if (user) {
                message.className = 'message success';
                message.textContent = `Link reset password telah dikirim ke ${email}`;
                message.style.display = 'block';
                setTimeout(closeModal, 2500);
            } else {
                message.className = 'message error';
                message.textContent = 'Email tidak ditemukan';
                message.style.display = 'block';
            }
        }

        // Tutup modal saat klik di luar
        document.getElementById('forgotModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        // Tutup modal dengan tombol ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>
</html>
