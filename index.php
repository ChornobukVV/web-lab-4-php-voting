<?php
$languages = ['cpp' => 'C++', 'php' => 'PHP', 'java' => 'Java'];
$showResults = isset($votes) || isset($error);
?>
<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $showResults ? 'Результати голосування' : 'Голосування' ?></title>
    <style>
        :root {
            color-scheme: light;
            font: 16px/1.5 system-ui, sans-serif;
            color: #16263d;
            background: #edf3fa;
        }
        body { margin: 0; padding: 2rem 1rem; }
        main {
            max-width: 35rem;
            margin: 0 auto;
            padding: clamp(1rem, 5vw, 2.5rem);
            background: white;
            border: 1px solid #cddbea;
            border-radius: 1rem;
        }
        .lab { margin: 0; font-weight: 700; color: #315d89; }
        h1 { margin: .5rem 0 1rem; line-height: 1.15; }
        fieldset { margin: 0 0 1.25rem; padding: 0; border: 0; }
        legend { margin-bottom: .5rem; padding: 0; }
        label {
            display: block;
            margin-top: .5rem;
            padding: .65rem .85rem;
            border: 1px solid #cddbea;
            border-radius: .5rem;
            cursor: pointer;
        }
        label:has(:checked) { background: #e6f1ff; border-color: #174d92; }
        input { margin: 0 .6rem 0 0; accent-color: #174d92; }
        button {
            padding: .65rem 1rem;
            border: 0;
            border-radius: .5rem;
            background: #174d92;
            color: white;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        a { color: #174d92; font-weight: 600; }
        .links { margin: 1rem 0 0; }
        .error { color: #992b24; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
        th, td { padding: .55rem .25rem; border-bottom: 1px solid #cddbea; }
        th { text-align: left; }
        td { text-align: right; }
    </style>
</head>
<body>
<main>
    <p class="lab">Лабораторна робота №4 · Варіант 2</p>
    <?php if (isset($error)): ?>
        <h1>Не вдалося обробити запит</h1>
        <p class="error"><?= $error ?></p>
        <p class="links"><a href="index.php">Повернутися до голосування</a></p>
    <?php elseif ($showResults): ?>
        <h1>Результати голосування</h1>
        <p>Яка ваша улюблена мова програмування?</p>
        <table>
            <thead>
                <tr><th scope="col">Мова</th><th scope="col">Голоси</th><th scope="col">Частка</th></tr>
            </thead>
            <tbody>
                <?php foreach ($languages as $key => $language): ?>
                    <?php $share = $total > 0 ? 100 * $votes[$key] / $total : 0; ?>
                    <tr>
                        <th scope="row"><?= $language ?></th>
                        <td><?= $votes[$key] ?></td>
                        <td><?= number_format($share, 1, ',', '') ?> %</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p><strong>Усього голосів: <?= $total ?></strong></p>
        <p class="links"><a href="index.php">Повернутися до голосування</a></p>
    <?php else: ?>
        <h1>Голосування</h1>
        <form action="results.php" method="post">
            <fieldset>
                <legend>Яка ваша улюблена мова програмування?</legend>
                <?php foreach ($languages as $key => $language): ?>
                    <label><input type="radio" name="language" value="<?= $key ?>" required><?= $language ?></label>
                <?php endforeach; ?>
            </fieldset>
            <button type="submit">Проголосувати</button>
        </form>
        <p class="links"><a href="results.php">Переглянути результати</a></p>
    <?php endif; ?>
</main>
</body>
</html>
