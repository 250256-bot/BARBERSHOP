
<?php
require_once "database.php";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BARBERSHOP | Мужской стиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="logo">BARBER<span>SHOP</span></div>

    <nav>
        <a href="#home">Главная</a>
        <a href="#services">Услуги</a>
        <a href="#calculator">Калькулятор</a>
    </nav>

    <button onclick="googleLogin()">Войти через Google</button>
</header>

<section class="hero" id="home">
    <p class="subtitle">МУЖСКОЙ СТИЛЬ И ХАРАКТЕР</p>
    <h1>ТВОЙ СТИЛЬ.<br>ТВОИ ПРАВИЛА.</h1>
    <p>Профессиональные стрижки и уход за бородой.</p>
    <a href="#services" class="main-button">НАШИ УСЛУГИ</a>
</section>

<section class="services" id="services">
    <h2>НАШИ УСЛУГИ</h2>

    <div class="service-list">
        <?php
        $stmt = $pdo->query("SELECT * FROM services");

        while ($service = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>
        <div class="service-card">
            <h3><?= htmlspecialchars($service['name']) ?></h3>
            <p><?= htmlspecialchars($service['description']) ?></p>
            <strong><?= htmlspecialchars($service['price']) ?> ₸</strong>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- КАЛЬКУЛЯТОР -->
<section class="calculator" id="calculator">

    <h2>КАЛЬКУЛЯТОР СТОИМОСТИ</h2>
    <p>Выберите одну или несколько услуг:</p>

    <div class="calculator-services">

        <?php
        $stmt = $pdo->query("SELECT * FROM services");

        while ($service = $stmt->fetch(PDO::FETCH_ASSOC)):
        ?>

        <label class="calculator-option">

            <input
                type="checkbox"
                class="service-checkbox"
                value="<?= (int)$service['id'] ?>"
                data-price="<?= (float)$service['price'] ?>"
                data-name="<?= htmlspecialchars($service['name'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <span>
                <?= htmlspecialchars($service['name']) ?>
            </span>

            <strong>
                <?= number_format((float)$service['price'], 0, ',', ' ') ?> ₸
            </strong>

        </label>

        <?php endwhile; ?>

    </div>

    <div id="priceResult">
        Выберите услуги для расчёта
    </div>

    <button type="button" onclick="calculatePrice()">
        Рассчитать стоимость
    </button>

</section>

<footer>
    BARBERSHOP © 2026
</footer>

<script type="module" src="script.js"></script>

</body>
</html>
