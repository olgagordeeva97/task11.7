<?php
$rows = [
    [0, 0],
    [0, 1],
    [1, 0],
    [1, 1],
];

$values = [
    "true"  => true,
    "false" => false,
    "1"     => 1,
    "0"     => 0,
    "-1"    => -1,
    "\"1\"" => "1",
    "null"  => null,
    "\"php\"" => "php"
];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>PHP Logic</title>
<style>
body {
    background-color: #f0f8ff;
    font-family: 'Verdana', sans-serif;
    color: #333333;
}

h1, h2 {
    font-family: 'Roboto', sans-serif;
    color: #222222;
}

table {
    border-collapse: collapse;
    width: 80%;
    margin-bottom: 20px;
    font-family: 'Verdana', sans-serif;
    color: #333333;
}

th, td {
    border: 1px solid #0077b6;
    padding: 8px 12px;
    text-align: center;
    color: #333333;
}

th {
    background-color: #90e0ef;
}

tr:nth-child(even) td {
    background-color: #caf0f8;
}

tr:nth-child(odd) td {
    background-color: #ade8f4;
}
</style>
</head>
<body>

<h2>Таблица истинности PHP</h2>

<table>
    <tr>
        <th>A</th>
        <th>B</th>
        <th>!A</th>
        <th>A || B</th>
        <th>A && B</th>
        <th>A xor B</th>
    </tr>

    <?php foreach ($rows as $pair): 
        $A = $pair[0];
        $B = $pair[1];
    ?>
    <tr>
        <td><?= $A ?></td>
        <td><?= $B ?></td>
        <td><?= !$A ?></td>
        <td><?= (int)($A || $B) ?></td>
        <td><?= (int)($A && $B) ?></td>
        <td><?= (int)($A xor $B) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Гибкое сравнение в PHP (==)</h2>

<table>
    <tr>
        <th></th>
        <?php foreach ($values as $label => $v): ?>
            <th><?= $label ?></th>
        <?php endforeach; ?>
    </tr>

    <?php foreach ($values as $labelY => $y): ?>
    <tr>
        <th><?= $labelY ?></th>
        <?php foreach ($values as $labelX => $x): ?>
            <td><?= ($y == $x) ? "true" : "false" ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

<h2>Жёсткое сравнение в PHP (===)</h2>

<table>
    <tr>
        <th></th>
        <?php foreach ($values as $label => $v): ?>
            <th><?= $label ?></th>
        <?php endforeach; ?>
    </tr>

    <?php foreach ($values as $labelY => $y): ?>
    <tr>
        <th><?= $labelY ?></th>
        <?php foreach ($values as $labelX => $x): ?>
            <td><?= ($y === $x) ? "true" : "false" ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
