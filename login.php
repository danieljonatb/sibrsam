<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris RSAM | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #004aad; }
        body { margin: 0; padding: 0; font-family: 'Inter', sans-serif; display: flex; height: 100vh; overflow: hidden; }

        /* SISI KIRI */
        .login-visual {
            flex: 1.2; position: relative;
            background: linear-gradient(135deg, #004aad, #00c6ff);
            display: flex; align-items: center; justify-content: center; color: white;
        }
        .visual-box {
            backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.1);
            padding: 40px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.2);
            width: 70%;
        }

        /* SISI KANAN */
        .login-form-section {
            flex: 0.8; background: white; display: flex; flex-direction: column;
            align-items: center; justify-content: center; padding: 40px; position: relative;
        }
        .form-container { width: 100%; max-width: 350px; }
        
        /* LOGO CENTER */
        .logo-box { text-align: center; margin-bottom: 20px; }
        .logo-box img { width: 120px; height: auto; }

        .form-header { text-align: center; margin-bottom: 30px; }
        .form-header h2 { margin: 0; color: #1e293b; font-size: 24px; }
        .form-header p { margin: 5px 0 0; color: #64748b; font-size: 14px; }

        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 13px; color: #475569; }
        .input-group input { 
            width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; 
            background: #f8fafc; font-size: 14px; box-sizing: border-box;
        }

        .btn-login {
            width: 100%; padding: 14px; background: var(--primary); color: white;
            border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.3s;
        }
        .btn-login:hover { background: #003a8a; }

        /* FOOTER RAPI DI BAWAH */
        .footer-login {
            position: absolute; bottom: 20px; width: 100%; text-align: center;
            font-size: 11px; color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="login-visual">
        <div class="visual-box">
            <span style="background:#ffcc00; color:#000; padding:4px 12px; border-radius:20px; font-size:10px; font-weight:800;">TECHNICAL SUPPORT UNIT</span>
            <h1 style="font-size: 40px; margin: 15px 0 5px;">Sistem Inventaris</h1>
            <p style="opacity: 0.8; font-size: 16px;">& Maintenance Hardware<br>RSUP H. Adam Malik Medan</p>
        </div>
    </div>

    <div class="login-form-section">
        <div class="form-container">
            <div class="logo-box">
                <img src="rs.jpg" alt="Logo RS">
            </div>
            
            <div class="form-header">
                <h2>Selamat Datang</h2>
                <p>Silahkan masuk dengan akun Anda.</p>
            </div>

            <form action="proses_login.php" method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Username" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Password" required>
                </div>
                <button type="submit" class="btn-login">MASUK KE SISTEM</button>
            </form>
        </div>

        <div class="footer-login">
            © 2026 Daniel Jonathan Theo Bangun. All rights reserved.
        </div>
    </div>

</body>
</html>