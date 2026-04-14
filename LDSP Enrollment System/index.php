<script src="https://cdn.tailwindcss.com"></script>

<?php
session_start();
?>

<div class="min-h-screen flex items-center justify-center bg-gray-100">
   
    <div class="bg-white shadow-xl rounded-xl p-8 w-full max-w-md">

        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">
            Login Account
        </h2>

        <form action="login.php" method="post">

            <?php if (isset($_GET['error'])) { ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                    <?php echo $_GET['error']; ?>
                </div>
            <?php } ?>

            <!-- Username -->
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Username</label>
                <div class="flex items-center border rounded-lg px-3 py-2 focus-within:ring-2 focus-within:ring-blue-400">
                    <input
                        type="text"
                        name="email"
                        placeholder="Enter username"
                        class="w-full outline-none bg-transparent"
                        required
                    >
                </div>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-gray-600 mb-1">Password</label>
                <div class="flex items-center border rounded-lg px-3 py-2 focus-within:ring-2 focus-within:ring-blue-400">
                    <input
                        type="password"
                        name="password"
                        placeholder="**********"
                        class="w-full outline-none bg-transparent"
                        required
                    >
                </div>
            </div>

            <!-- Remember + Forgot -->
            <div class="flex justify-between items-center mb-6">
                <label class="flex items-center space-x-2 text-sm text-gray-600">
                    <input type="checkbox" class="rounded border-gray-300">
                    <span>Remember me</span>
                </label>

                <a href="#"
                   class="text-sm text-blue-500 hover:underline"
                   data-toggle="modal"
                   data-target="#resetPasswordModal">
                   Forgot Password?
                </a>
            </div>

            <!-- Login Button -->
            <button
                type="submit"
                class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg font-semibold transition duration-200">
                Sign In
            </button>

        </form>

    </div>

</div>