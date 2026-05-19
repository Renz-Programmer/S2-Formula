<?php
function cube($s) {
    return $s * $s * $s;
}

function rectangularPrism($l, $w, $h) {
    return $l * $w * $h;
}

function cylinder($r, $h) {
    return pi() * $r * $r * $h;
}

function cone($r, $h) {
    return (1/3) * pi() * $r * $r * $h;
}

function sphere($r) {
    return (4/3) * pi() * $r * $r * $r;
}

// Values
$s = 5;
$l = 4; $w = 3; $h1 = 2;
$r1 = 3; $h2 = 5;
$r2 = 3; $h3 = 5;
$r3 = 3;
?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            background-color: black;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: white;
            font-family: Arial;
        }

        table {
            border-collapse: collapse;
            width: 700px;
            background-color: white;
            color: black;
        }

        th, td {
            border: 2px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #ddd;
        }

        .title {
            background-color: #bbb;
            font-weight: bold;
        }
    </style>
</head>
<body>

<table>
    <tr>
        <th colspan="3" class="title">Volume of Shapes</th>
    </tr>
    <tr>
        <th>Values</th>
        <th>Formula</th>
        <th>Answer</th>
    </tr>

    <tr>
        <td>s = 5</td>
        <td>V = s³</td>
        <td><?php echo cube($s); ?></td>
    </tr>

    <tr>
        <td>l = 4, w = 3, h = 2</td>
        <td>V = l × w × h</td>
        <td><?php echo rectangularPrism($l, $w, $h1); ?></td>
    </tr>

    <tr>
        <td>r = 3, h = 5</td>
        <td>V = πr²h</td>
        <td><?php echo cylinder($r1, $h2); ?></td>
    </tr>

    <tr>
        <td>r = 3, h = 5</td>
        <td>V = 1/3 πr²h</td>
        <td><?php echo cone($r2, $h3); ?></td>
    </tr>

    <tr>
        <td>r = 3</td>
        <td>V = 4/3 πr³</td>
        <td><?php echo sphere($r3); ?></td>
    </tr>

</table>

</body>
</html>