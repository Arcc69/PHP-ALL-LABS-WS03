<?php
$names = [
    'Nathane Martin',
    'Ernest Montes',
    'Basty Paras',
    'Steve Roquero'
];

$users = [
    ['name' => 'Nathane', 'email' => 'Nathane@gmail.com'],
    ['name' => 'Ernest', 'email' => 'Ernest@gmail.com'],
    ['name' => 'Basty', 'email' => 'Basty@gmail.com'],
    ['name' => 'Steve', 'email' => 'Steve@gmail.com']
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>PHP Arrays Part 2</title>
</head>

<body class="bg-slate-100">

    <!-- Header -->
    <header class="bg-slate-800 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">
                PHP From Scratch
            </h1>
        </div>
    </header>

    <!-- Main container -->
    <div class="container mx-auto p-4 mt-4">

        <!-- Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6 border border-slate-200">

            <!-- FOR LOOP -->
            <h3 class="text-xl font-semibold mb-2 text-slate-800">
                Using a for loop
            </h3>

            <ul class="list-disc pl-6 mb-6 text-slate-700">
                <?php for ($i = 0; $i < count($names); $i++) : ?>
                    <li><?= $names[$i] ?></li>
                <?php endfor; ?>
            </ul>

            <!-- FOREACH -->
            <h3 class="text-xl font-semibold mb-2 text-slate-800">
                Using a foreach loop
            </h3>

            <ul class="list-disc pl-6 mb-6 text-slate-700">
                <?php foreach ($names as $pangalan) : ?>
                    <li><?= $pangalan ?></li>
                <?php endforeach; ?>
            </ul>

            <!-- FOREACH WITH INDEX -->
            <h3 class="text-xl font-semibold mb-2 text-slate-800">
                Using a foreach loop with index
            </h3>

            <ul class="list-disc pl-6 mb-6 text-slate-700">
                <?php foreach ($names as $index => $name) : ?>
                    <li><?= $index . ' : ' . $name ?></li>
                <?php endforeach; ?>
            </ul>

            <!-- ASSOCIATIVE ARRAY -->
            <h3 class="text-xl font-semibold mb-2 text-slate-800">
                Using associative array
            </h3>

            <ul class="list-disc pl-6 mb-6 text-slate-700">
                <?php foreach ($users as $user) : ?>
                    <li><?= $user['name'] . ' : ' . $user['email'] ?></li>
                <?php endforeach; ?>
            </ul>

            <!-- KEY VALUE LOOP -->
            <h3 class="text-xl font-semibold mb-2 text-slate-800">
                Getting key names and values
            </h3>

            <ul class="list-disc pl-6 mb-6 text-slate-700">
                <?php foreach ($users as $user) : ?>
                    <?php foreach ($user as $key => $value) : ?>
                        <li><?= $key . ' : ' . $value ?></li>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </ul>

        </div>
    </div>

</body>
</html>
</html>