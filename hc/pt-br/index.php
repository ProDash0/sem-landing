<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Central de Ajuda – Supermix</title>
    <link rel="stylesheet" href="requests/new/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://ajuda.supermix.com.br/hc/theme_assets/12345/hero-bg.jpg');
            background-size: cover;
            background-position: center;
            padding: 80px 20px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 32px;
            margin-bottom: 40px;
            color: white;
        }

        .search-container {
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 50px;
            overflow: hidden;
            padding: 5px;
        }

        .search-container input {
            flex: 1;
            border: none;
            padding: 15px 25px;
            font-size: 16px;
            outline: none;
        }

        .search-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 0 30px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 0 50px 50px 0;
            text-transform: uppercase;
        }

        .info-card {
            background-color: var(--primary-color);
            color: white;
            padding: 40px;
            border-radius: 40px;
            margin: -40px auto 40px;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 10;
        }

        .info-card h2 {
            font-size: 20px;
            margin-bottom: 10px;
            color: white;
        }

        .info-card p {
            font-size: 14px;
            opacity: 0.9;
        }

        .categories {
            padding: 40px 20px;
            max-width: 600px;
            margin: 0 auto;
        }

        .cat-btn {
            display: block;
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            font-weight: 600;
            margin-bottom: 15px;
            transition: var(--transition);
        }

        .cat-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(237, 48, 36, 0.3);
        }

        .faq-section {
            padding: 20px;
            max-width: 600px;
            margin: 0 auto 100px;
        }

        .faq-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
            cursor: pointer;
        }

        .faq-item h3 {
            font-size: 16px;
            font-weight: 500;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .faq-item h3::after {
            content: '+';
            font-size: 20px;
        }
    </style>
</head>

<body>

    <header>
        <a href="index.php">
            <img src="https://ajuda.supermix.com.br/hc/theming_assets/01J0KME0ZD1AE4EDRVZB4ATS3E" alt="Supermix Logo">
        </a>
    </header>

    <div class="hero">
        <h1>Bem-vindo à nossa central de ajuda!</h1>
        <div class="search-container">
            <input type="text" placeholder="Como podemos ajudar?">
            <button class="search-btn">PESQUISAR</button>
        </div>
    </div>

    <div class="info-card">
        <h2><i class="fas fa-info-circle"></i> Encontre o suporte que você precisa na Supermix!</h2>
        <p>Aqui, você vai aprender tudo sobre a Supermix e encontrar todas as respostas para suas dúvidas. Vamos lá? ❤️
        </p>
    </div>

    <div class="categories">
        <a href="requests/new/index.php" class="cat-btn">SOLICITAÇÃO DE ORÇAMENTO</a>
        <a href="requests/new/index.php" class="cat-btn">PERGUNTAS FREQUENTES (FAQ)</a>
        <a href="requests/new/index.php" class="cat-btn">PRODUTOS</a>
    </div>

    <div class="faq-section">
        <div class="faq-item">
            <h3>Quando utilizar o bombeamento?</h3>
        </div>
        <div class="faq-item">
            <h3>O que é concreto usinado?</h3>
        </div>
        <div class="faq-item">
            <h3>Quais as vantagens do concreto Supermix?</h3>
        </div>
    </div>

    <footer>
        <a href="index.php">
            <img src="https://ajuda.supermix.com.br/hc/theming_assets/01J0KME0ZD1AE4EDRVZB4ATS3E" alt="Supermix"
                class="footer-logo">
        </a>

        <div class="footer-info">
            <h3>A Supermix</h3>
            <p>Rua Professor José Vieira de Mendonça, 1121 - Engenho Nogueira, Belo Horizonte - MG, 31310-260</p>
            <a href="index.php" class="btn-units">Nossas unidades</a>
        </div>

        <div class="footer-links-grid">
            <div class="footer-column">
                <h4>Links Úteis</h4>
                <ul>
                    <li><a href="index.php">A Supermix</a></li>
                    <li><a href="index.php">Concreto</a></li>
                    <li><a href="index.php">Supermassa</a></li>
                    <li><a href="index.php">Onde Estamos</a></li>
                    <li><a href="index.php">Nossas Obras</a></li>
                    <li><a href="index.php">Política de Privacidade</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Produtos</h4>
                <ul>
                    <li><a href="index.php">Supercasa</a></li>
                    <li><a href="index.php">Concreto Colorido</a></li>
                    <li><a href="index.php">Concreto Leve</a></li>
                    <li><a href="index.php">Concreto Pesado</a></li>
                    <li><a href="index.php">Concreto Poroso</a></li>
                    <li><a href="index.php">Concreto Autoadensável</a></li>
                </ul>
            </div>
        </div>

        <div class="social-links">
            <a href="index.php"><i class="fab fa-facebook"></i></a>
            <a href="index.php"><i class="fab fa-instagram"></i></a>
        </div>

        <div class="copyright">
            © 2024 Todos os direitos reservados. Supermix
        </div>
    </footer>

</body>

</html>