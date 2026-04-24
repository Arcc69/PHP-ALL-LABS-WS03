<?php
if ( $_SERVER['REQUEST_METHOD'] === 'POST' && 
isset($_POST['submit']) ) {

    $title = " ";
    $description = " ";
    $submittedData = true;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Job Listing</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

    <!-- Center container -->
    <div class="flex justify-center items-center h-screen">

        <!-- Card -->
        <div class="bg-white p-8 rounded shadow-md w-full max-w-md border border-slate-200">

            <!-- Title -->
            <h1 class="text-2xl font-semibold mb-6 text-slate-800">
                Create Job Listing
            </h1>

            <!-- Form -->
            <form method="post">

                <!-- Title field -->
                <div class="mb-4">
                    <label for="title" class="block text-slate-700 font-medium">
                        Title
                    </label>

                    <input type="text" id="title" name="title"
                        placeholder="Enter job title"
                        class="w-full px-4 py-2 border border-slate-300 rounded focus:ring focus:ring-slate-400 focus:outline-none">
                </div>

                <!-- Description field -->
                <div class="mb-6">
                    <label for="description" class="block text-slate-700 font-medium">
                        Description
                    </label>

                    <textarea id="description" name="description"
                        placeholder="Enter job description"
                        class="w-full px-4 py-2 border border-slate-300 rounded focus:ring focus:ring-slate-400 focus:outline-none"></textarea>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-between">

                    <!-- Submit -->
                    <button type="submit" name="submit"
                        class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-900 focus:outline-none">
                        Create Listing
                    </button>

                    <!-- Link -->
                    <a href="#"
                        class="text-slate-600 hover:text-slate-900 hover:underline">
                        Back to Listings
                    </a>
                </div>
            </form>

            <!-- Output box -->
            <div class="mt-6 p-4 border border-slate-300 rounded bg-slate-50">

                <h2 class="text-xl font-semibold mb-2 text-slate-800">
                    Submitted Job Listing
                </h2>

                <p class="text-slate-700">
                    <strong>Title:</strong> <?= $title; ?>
                </p>

                <p class="text-slate-700">
                    <strong>Description:</strong> <?= $description ?>
                </p>

                <?php if ($submittedData) : ?>
                <?php endif; ?>

            </div>

        </div>
    </div>
</body>

</html>