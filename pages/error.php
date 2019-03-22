<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terjadi Kesalahan - Personal Finance Tracker</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .error-container {
            text-align: center;
            padding: 50px 20px;
            max-width: 600px;
            margin: 0 auto;
        }
        .error-icon {
            font-size: 72px;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .error-title {
            font-size: 32px;
            color: #333;
            margin-bottom: 15px;
        }
        .error-message {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .error-actions {
            margin-top: 30px;
        }
        .error-actions a {
            display: inline-block;
            margin: 0 10px;
            padding: 12px 24px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .error-actions a:hover {
            background-color: #0056b3;
        }
        .error-actions a.secondary {
            background-color: #6c757d;
        }
        .error-actions a.secondary:hover {
            background-color: #545b62;
        }
        .error-details {
            margin-top: 40px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-align: left;
            font-family: monospace;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-container">
            <div class="error-icon">⚠️</div>
            <h1 class="error-title">Oops! Terjadi Kesalahan</h1>
            <p class="error-message">
                Maaf, terjadi kesalahan yang tidak terduga. Tim kami telah diberitahu dan akan segera memperbaikinya.
            </p>
            
            <div class="error-actions">
                <a href="javascript:history.back()">Kembali</a>
                <a href="../index.php" class="secondary">Ke Halaman Utama</a>
            </div>
            
            <?php if (isset($_GET['debug']) && Environment::isDebug()): ?>
            <div class="error-details">
                <h3>Debug Information:</h3>
                <p><strong>Time:</strong> <?= date('Y-m-d H:i:s') ?></p>
                <p><strong>URL:</strong> <?= htmlspecialchars($_SERVER['REQUEST_URI'] ?? '') ?></p>
                <p><strong>User Agent:</strong> <?= htmlspecialchars($_SERVER['HTTP_USER_AGENT'] ?? '') ?></p>
                <p><strong>Error ID:</strong> <?= uniqid() ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Auto redirect to login after 10 seconds if user is not logged in
        setTimeout(function() {
            if (!document.referrer.includes('dashboard')) {
                window.location.href = '../pages/login.php';
            }
        }, 10000);
    </script>
</body>
</html>
