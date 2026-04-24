<?php
$output = null;

$user = [
    'name' => 'Basty',
    'email' => 'Basty@gmail.com',
    'password' => 'Basty123',
    'hobbies' => ['Video Games', 'Tennis'],
];

$fruits = [
    ['Apple', 'Red'],
    ['Orange', 'Orange'],
    ['Banana', 'Yellow']
];

$users = [
    ['name' => 'Basty',   'email' => 'Basty@gmail.com',   'password' => 'Basty123'],
    ['name' => 'Ern', 'email' => 'Ern@gmail.com', 'password' => 'Ern123'],
    ['name' => 'Steve', 'email' => 'Steve@gmail.com', 'password' => 'Steve123']
];

$tempUser = [
    ['name' => 'Nathane', 'email' => 'Nathane@gmail.com', 'password' => 'Nathane123']
];

unset($tempUser[2]);

$output = count($tempUser);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>PHP Arrays and Multidimensional</title>
</head>

<body class="bg-slate-100">

    <!-- Header -->
    <header class="bg-slate-800 text-white p-4">
        <div class="container mx-auto">
            <h1 class="text-3xl font-semibold">
                PHP Arrays
            </h1>
        </div>
    </header>

    <!-- Content -->
    <div class="container mx-auto p-4 mt-4">

        <!-- Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6 border border-slate-200">

            <!-- Output -->
            <p class="text-xl font-semibold mb-4 text-slate-800">
                Output: <?= $output ?>
            </p>

            <!-- Debug box -->
            <pre class="bg-slate-50 p-3 rounded border border-slate-200 text-slate-700">
<?php print_r($tempUser); ?>
            </pre>

        </div>
    </div>

</body>

</html>