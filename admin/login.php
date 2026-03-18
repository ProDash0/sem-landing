<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Supermix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; min-height: 100vh; background: var(--bg-dark);">
    <div class="login-card" style="background: var(--bg-card); border: 1px solid var(--border); padding: 40px; border-radius: 20px; width: 100%; max-width: 400px; text-align: center; backdrop-filter: blur(10px);">
        <img src="https://ajuda.supermix.com.br/hc/theming_assets/01J0KME0ZD1AE4EDRVZB4ATS3E" alt="Supermix" style="width: 150px; margin-bottom: 30px;">
        <h2 style="margin-bottom: 10px;">Painel Admin</h2>
        <p style="color: var(--text-dim); margin-bottom: 30px;">Entre com suas credenciais</p>
        
        <form id="loginForm">
            <div style="margin-bottom: 20px; text-align: left;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Usuário</label>
                <input type="text" id="username" required style="width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 8px; color: white;">
            </div>
            <div style="margin-bottom: 30px; text-align: left;">
                <label style="display: block; margin-bottom: 8px; font-size: 0.9rem;">Senha</label>
                <input type="password" id="password" required style="width: 100%; padding: 12px; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 8px; color: white;">
            </div>
            <button type="submit" style="width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: var(--transition);">ENTRAR NO SISTEMA</button>
            <p id="error" style="color: var(--danger); margin-top: 15px; display: none;">Credenciais inválidas!</p>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const u = document.getElementById('username').value;
            const p = document.getElementById('password').value;
            if(u === 'admin' && p === 'supermix2026') {
                sessionStorage.setItem('admin_auth', 'true');
                window.location.href = 'index.php';
            } else {
                document.getElementById('error').style.display = 'block';
                document.querySelector('.login-card').animate([
                    { transform: 'translateX(0)' },
                    { transform: 'translateX(-10px)' },
                    { transform: 'translateX(10px)' },
                    { transform: 'translateX(0)' }
                ], { duration: 300 });
            }
        });
    </script>
</body>
</html>