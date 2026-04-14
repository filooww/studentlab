<?php
$host = 'localhost';
$db   = 'studenthub';
$user = 'root';
$pass = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$message = '';
$messageType = '';

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    $pdo = null;
    $message = 'Помилка підключення до MySQL. Перевірте налаштування у файлі index.php.';
    $messageType = 'error';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $topic = trim($_POST['topic'] ?? '');
    $messageText = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $topic === '' || $messageText === '') {
        $message = 'Будь ласка, заповніть усі поля форми.';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Введіть коректну адресу електронної пошти.';
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare('INSERT INTO requests (name, email, topic, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([$name, $email, $topic, $messageText]);
        $message = 'Вітаємо! Вашу заявку на курс PHP успішно збережено.';
        $messageType = 'success';
    }
}

$requests = [];
if ($pdo) {
    try {
        $requests = $pdo->query('SELECT id, name, email, topic, message, created_at FROM requests ORDER BY created_at DESC LIMIT 10')->fetchAll();
    } catch (Exception $e) {
        $requests = [];
    }
}
?>
<!DOCTYPE html>
<html lang="uk" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PHP Academy — курси PHP онлайн</title>
  <meta name="description" content="Сайт курсів PHP українською мовою: програма навчання, реєстрація студентів, форма заявки та збереження даних у MySQL." />
  <link rel="preconnect" href="https://api.fontshare.com" />
  <link href="https://api.fontshare.com/v2/css?f[]=general-sans@400,500,600,700&f[]=cabinet-grotesk@500,700,800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style.css">

</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="#top">
        <span class="brand-mark">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7.5 12 4l8 3.5-8 3.5L4 7.5Z"></path><path d="M6 10.5V15c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"></path></svg>
        </span>
        <span>PHP Academy</span>
      </a>
      <nav id="site-nav">
        <ul>
          <li><a href="#about">Про курс</a></li>
          <li><a href="#program">Програма</a></li>
          <li><a href="#features">Переваги</a></li>
          <li><a href="#contact">Запис</a></li>
          <li><a href="#requests">Заявки</a></li>
        </ul>
      </nav>
      <div style="display:flex;gap:.75rem;align-items:center;">
        <button class="menu-toggle" type="button" aria-label="Відкрити меню" aria-expanded="false" aria-controls="site-nav"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button>
        <button class="theme-toggle" type="button" data-theme-toggle aria-label="Змінити тему"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg></button>
      </div>
    </div>
  </header>

  <main>
    <section class="hero" id="top">
      <div class="container hero-grid">
        <div>
          <span class="eyebrow">Онлайн-навчання</span>
          <h1>Курси PHP для початківців та junior-розробників</h1>
          <p>PHP Academy — це онлайн-курс для тих, хто хоче вивчити PHP з нуля, зрозуміти роботу серверної логіки, навчитися працювати з формами, базами даних MySQL та створювати власні вебпроєкти.</p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="#contact">Записатися на курс</a>
            <a class="btn btn-secondary" href="#program">Переглянути програму</a>
          </div>
        </div>
        <aside class="hero-card">
          <span class="badge">Популярний курс</span>
          <h2>Що otримає студент</h2>
          <ul class="feature-list">
            <li>Повне розуміння основ PHP: змінні, умови, цикли, функції та масиви.</li>
            <li>Практику з HTML-формами, обробкою POST/GET-запитів і валідацією даних.</li>
            <li>Навички роботи з MySQL, PDO та створенням реальних CRUD-проєктів.</li>
          </ul>
          <div class="stats">
            <div class="stat"><strong>8 тижнів</strong><span class="muted">тривалість курсу</span></div>
            <div class="stat"><strong>24 уроки</strong><span class="muted">практичні заняття</span></div>
            <div class="stat"><strong>3 проєкти</strong><span class="muted">у портфоліо</span></div>
            <div class="stat"><strong>PHP + MySQL</strong><span class="muted">основа навчання</span></div>
          </div>
        </aside>
      </div>
    </section>

    <section id="about">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="badge">Про курс</span>
            <h2>Для кого створено навчання</h2>
          </div>
          <p>Курс підійде тим, хто хоче розпочати шлях у backend-розробці, вивчити PHP на практиці та навчитися створювати динамічні сайти з підключенням бази даних.</p>
        </div>
        <div class="split">
          <div class="card">
            <h3>Цільова аудиторія</h3>
            <p>Початківці, студенти, junior-розробники та всі, хто хоче перейти у backend-розробку й опанувати PHP на практиці.</p>
          </div>
          <div class="card">
            <h3>Результат навчання</h3>
            <p>Після завершення курсу студент уміє працювати з формами, обробляти дані на сервері, підключати MySQL і створювати власні вебпроєкти.</p>
          </div>
        </div>
      </div>
    </section>

    <section id="program">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="badge">Програма курсу</span>
            <h2>Що входить у навчання</h2>
          </div>
          <p>Програма побудована від базових тем до практичного застосування PHP у реальних вебпроєктах.</p>
        </div>
        <div class="program-grid">
          <article class="program-card">
            <h3>Модуль 1</h3>
            <p>Основи PHP: синтаксис, змінні, типи даних, оператори, умови, цикли та функції.</p>
          </article>
          <article class="program-card">
            <h3>Модуль 2</h3>
            <p>Робота з формами, суперглобальними масивами, передачею даних методом GET і POST.</p>
          </article>
          <article class="program-card">
            <h3>Модуль 3</h3>
            <p>MySQL, SQL-запити, підключення бази даних через PDO, збереження та читання даних.</p>
          </article>
        </div>
      </div>
    </section>

    <section id="features">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="badge">Переваги курсу</span>
            <h2>Чому обирають PHP Academy</h2>
          </div>
          <p>Навчання поєднує теорію, практику та створення реальних проєктів, які можна додати до портфоліо.</p>
        </div>
        <div class="cards">
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg></div><h3>Практичний формат</h3><p>Кожна тема закріплюється вправами та невеликими мініпроєктами.</p></article>
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg></div><h3>Зручна структура</h3><p>Матеріал поділено на модулі, тому навчання проходить послідовно й зрозуміло.</p></article>
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v12H4z"/><path d="m22 6-10 7L2 6"/></svg></div><h3>Запис через форму</h3><p>Майбутній студент заповнює заявку, а дані автоматично зберігаються в MySQL.</p></article>
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></div><h3>Адаптивний інтерфейс</h3><p>Сайт зручно відкривається на смартфоні, планшеті та ноутбуці.</p></article>
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><ellipse cx="12" cy="5" rx="7" ry="3"/><path d="M5 5v6c0 1.7 3.1 3 7 3s7-1.3 7-3V5"/><path d="M5 11v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg></div><h3>Робота з MySQL</h3><p>Система зберігає заявки студентів у базі даних для подальшої обробки.</p></article>
          <article class="card"><div class="card-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l7 4v6c0 5-3.5 8-7 10-3.5-2-7-5-7-10V6l7-4Z"/><path d="m9 12 2 2 4-4"/></svg></div><h3>Безпечна обробка</h3><p>Збереження виконується через PDO prepared statements із серверною перевіркою даних.</p></article>
        </div>
      </div>
    </section>

    <section id="contact">
      <div class="container contact">
        <div class="contact-box contact-copy">
          <span class="badge">Запис на навчання</span>
          <h2>Залиште заявку на курс PHP</h2>
          <p>Заповніть форму, щоб записатися на курс, отримати консультацію або дізнатися більше про програму навчання.</p>
          <ul class="feature-list">
            <li>Швидка подача заявки через сайт.</li>
            <li>Перевірка даних перед збереженням.</li>
            <li>Автоматичний запис у базу даних.</li>
          </ul>
        </div>
        <div class="form-box">
          <?php if ($message): ?>
            <div class="flash <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
          <?php endif; ?>
          <form method="post" action="">
            <div>
              <label for="name">Ваше ім’я</label>
              <input id="name" name="name" type="text" placeholder="Введіть ваше ім’я" required>
            </div>
            <div>
              <label for="email">Email</label>
              <input id="email" name="email" type="email" placeholder="name@example.com" required>
            </div>
            <div>
              <label for="topic">Напрям навчання</label>
              <select id="topic" name="topic" required>
                <option value="">Оберіть напрям</option>
                <option>PHP з нуля</option>
                <option>PHP + MySQL</option>
                <option>PHP для junior</option>
              </select>
            </div>
            <div>
              <label for="message">Коментар</label>
              <textarea id="message" name="message" placeholder="Напишіть, чому хочете вивчати PHP" required></textarea>
            </div>
            <button class="btn btn-primary" type="submit">Записатися зараз</button>
          </form>
        </div>
      </div>
    </section>

    <section id="requests">
      <div class="container">
        <div class="section-head">
          <div>
            <span class="badge">База заявок</span>
            <h2>Останні записи на курс</h2>
          </div>
          <p>У таблиці відображаються останні заявки користувачів, які зареєструвалися через форму на сайті.</p>
        </div>
        <div class="table-wrap request-table">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Ім’я</th>
                <th>Email</th>
                <th>Напрям</th>
                <th>Коментар</th>
                <th>Дата</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($requests): ?>
                <?php foreach ($requests as $row): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['topic']) ?></td>
                    <td><?= htmlspecialchars($row['message']) ?></td>
                    <td><?= htmlspecialchars($row['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6">Поки що заявок немає або база даних ще не підключена.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </section>
  </main>
  <script src="main.js"></script>
  <footer>
    <div class="container footer-inner">
      <p>© 2026 PHP Academy. Сайт курсів PHP з формою запису та базою даних.</p>
      <p>Онлайн-курси PHP для початківців та майбутніх backend-розробників.</p>
    </div>
  </footer>


</body>
</html>
