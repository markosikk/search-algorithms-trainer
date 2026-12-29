<?php
$pages = [
    'home' => 'Главная',
    'theory' => 'Теория',
    'practice' => 'Практика',
    'profile' => 'Личный кабинет',
    'login' => 'Вход',
    'register' => 'Регистрация'
];

$page = $_GET['page'] ?? 'home';
if (!is_string($page) || !isset($pages[$page])) {
    $page = 'home';
}
$lessons = [
    'linear' => 'Последовательный поиск',
    'binary' => 'Бинарный поиск',
    'hash' => 'Хеш-таблицы',
    'tree' => 'Двоичные деревья поиска'
];

$lesson = $_GET['lesson'] ?? 'linear';
if (!is_string($lesson) || !isset($lessons[$lesson])) {
    $lesson = 'linear';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pages[$page] ?> — Алгоритмы поиска</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="container header-content">
        <a class="logo" href="index.php">Алгоритмы поиска</a>
        <nav>
            <?php foreach ($pages as $key => $title): ?>
                <?php if ($key === 'register') continue; ?>
                <a href="?page=<?= $key ?>" class="<?= $page === $key ? 'active' : '' ?>"><?= $title ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>

<main class="container">
    <?php if ($page === 'home'): ?>
        <section class="intro">
            <h1>Тренажёр алгоритмов поиска</h1>
            <p>Изучение алгоритмов поиска на примере открытых данных о муниципальных образованиях России.</p>
            <a class="button" href="?page=theory">Перейти к теории</a>
            <a class="button" href="?page=practice">Практика</a>
        </section>

        <section>
            <h2>О тренажёре</h2>
            <p>Цель тренажёра — научиться выбирать подходящий алгоритм поиска в зависимости от структуры данных, их объёма и затрат на подготовку.</p>
            <p>В практических заданиях планируется использовать записи Общероссийского классификатора территорий муниципальных образований (ОКТМО), опубликованного Росстатом.</p>
        </section>

        <section>
            <h2>Алгоритмы</h2>
            <div class="cards">
                <a class="card" href="?page=theory&amp;lesson=linear">
                    <h3>Последовательный поиск</h3>
                    <p>Проверка элементов по порядку.</p>
                </a>
                <a class="card" href="?page=theory&amp;lesson=binary">
                    <h3>Бинарный поиск</h3>
                    <p>Поиск в упорядоченных данных.</p>
                </a>
                <a class="card" href="?page=theory&amp;lesson=hash">
                    <h3>Хеш-таблицы</h3>
                    <p>Поиск записи по ключу.</p>
                </a>
                <a class="card" href="?page=theory&amp;lesson=tree">
                    <h3>Двоичные деревья поиска</h3>
                    <p>Поиск по структуре дерева.</p>
                </a>
            </div>
        </section>

    <?php elseif ($page === 'theory'): ?>
        <h1>Теория</h1>
        <div class="theory-layout">
            <aside>
                <?php foreach ($lessons as $key => $title): ?>
                    <a href="?page=theory&amp;lesson=<?= $key ?>" class="<?= $lesson === $key ? 'active' : '' ?>"><?= $title ?></a>
                <?php endforeach; ?>
            </aside>

            <div class="lessons">
                <?php if ($lesson === 'linear'): ?>
                <article>
                    <h2>Последовательный поиск</h2>
                    <p>Последовательный, или линейный, поиск проверяет элементы один за другим, начиная с первого. Алгоритм заканчивается, когда нужный элемент найден или все элементы проверены.</p>
                    <p>Предварительная сортировка не требуется. Такой поиск применим как к массивам, так и к связным спискам. При одном поиске в небольшом неотсортированном наборе данных его часто достаточно.</p>
                    <p>Например, при поиске числа 5 в массиве [8, 3, 5, 1, 9] потребуется проверить три элемента.</p>
                    <p><strong>Сложность:</strong> O(n) в худшем случае, O(1) в лучшем.</p>
                </article>

                <?php elseif ($lesson === 'binary'): ?>
                <article>
                    <h2>Бинарный поиск</h2>
                    <p>Бинарный поиск применяется к упорядоченным данным. Искомый ключ сравнивается со средним элементом. В зависимости от результата сравнения поиск продолжается в левой или правой части массива. На каждом шаге область поиска уменьшается.</p>
                    <p>Например, в массиве [1, 3, 5, 8, 9] число 5 находится при первом сравнении. Если данные не отсортированы, сначала их необходимо упорядочить. Затраты на сортировку также нужно учитывать.</p>
                    <p>В массиве доступ к среднему элементу выполняется за O(1). В обычном связном списке к нему нужно пройти по ссылкам, поэтому бинарный поиск не даёт такого же выигрыша по времени.</p>
                    <p><strong>Сложность:</strong> O(log n) для отсортированного массива в худшем случае.</p>
                </article>

                <?php elseif ($lesson === 'hash'): ?>
                <article>
                    <h2>Поиск с использованием хеш-таблиц</h2>
                    <p>Хеш-таблица сопоставляет ключу положение в таблице с помощью хеш-функции. При поиске вычисляется значение этой функции, после чего проверяются записи в соответствующей позиции.</p>
                    <p>Если для разных ключей получается одинаковая позиция, возникает коллизия. Например, её можно обработать с помощью списка элементов, хранящихся в одной ячейке.</p>
                    <p>Хеш-таблицы удобны для многократного поиска по точному ключу. Для работы сначала нужно построить таблицу. В данном приложении ключом будет код ОКТМО.</p>
                    <p><strong>Сложность:</strong> ожидаемая O(1) при подходящей хеш-функции и контролируемом заполнении таблицы, в худшем случае O(n).</p>
                </article>

                <?php elseif ($lesson === 'tree'): ?>
                <article>
                    <h2>Поиск в двоичном дереве поиска</h2>
                    <p>Двоичное дерево поиска устроено так, что ключи в левом поддереве меньше ключа узла, а ключи в правом поддереве больше него (для различных ключей).</p>
                    <p>Поиск начинается с корня. Если искомый ключ меньше текущего, поиск продолжается слева, если больше — справа. При совпадении ключ найден. Если следующий узел отсутствует, такой записи нет.</p>
                    <p>Количество действий зависит от высоты дерева. Если дерево не сбалансировано, поиск может потребовать просмотра почти всех узлов. Построение дерева также требует дополнительных операций.</p>
                    <p><strong>Сложность:</strong> O(h), где h — высота дерева; для сбалансированного дерева O(log n), в худшем случае O(n).</p>
                </article>

                <?php endif; ?>
                <p class="source">Литература:
                    <a href="https://opendatastructures.org/ods-java/">Pat Morin. Open Data Structures</a>
                    (главы 2, 3, 5, 6);
                    Т. Кормен и др. Алгоритмы: построение и анализ.
                </p>
            </div>
        </div>

    <?php elseif ($page === 'practice'): ?>
        <h1>Практика</h1>
        <div class="empty">
            <h2>Задания</h2>
        </div>

    <?php elseif ($page === 'profile'): ?>
        <h1>Личный кабинет</h1>
        <section class="empty">
            <h2>Прогресс обучения</h2>
        </section>
        <section class="empty">
            <h2>История попыток</h2>
        </section>

    <?php elseif ($page === 'login'): ?>
        <h1>Вход в аккаунт</h1>
        <form class="login-form">
            <label for="email">Электронная почта</label>
            <input id="email" type="email" autocomplete="email" disabled>
            <label for="password">Пароль</label>
            <input id="password" type="password" autocomplete="current-password" disabled>
            <button type="submit" disabled>Войти</button>
            <a href="?page=register">Регистрация</a>
        </form>
    <?php elseif ($page === 'register'): ?>
        <h1>Регистрация</h1>
        <form class="login-form">
            <label for="name">Имя</label>
            <input id="name" type="text" disabled>
            <label for="email">Электронная почта</label>
            <input id="email" type="email" disabled>
            <label for="password">Пароль</label>
            <input id="password" type="password" disabled>
            <button type="submit" disabled>Зарегистрироваться</button>
            <a href="?page=login">Вернуться ко входу</a>
        </form>
    <?php endif; ?>
</main>

<footer>
    <div class="container">Алгоритмы поиска</div>
</footer>
</body>
</html>
