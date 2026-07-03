<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 h-screen">
    <div class="flex justify-center items-center h-full">
        <div class="bg-white p-10 rounded-lg shadow-md w-1/2">
            <h1 class="text-3xl text-center text-indigo-500 font-bold mb-6">Register</h1>
            <form id="register-form" class="space-y-4">
                <div class="flex flex-col space-y-1">
                    <label for="username" class="text-gray-600">Username</label>
                    <input type="text" id="username" name="username" class="bg-gray-100 border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" pattern="[A-Za-z\u0600-\u06FF0-9\s]+" required>
                    <small id="username-error" class="text-red-500 hidden"></small>
                </div>
                <div class="flex flex-col space-y-1">
                    <label for="email" class="text-gray-600">Email</label>
                    <input type="email" id="email" name="email" class="bg-gray-100 border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    <small id="email-error" class="text-red-500 hidden"></small>
                </div>
                <div class="flex flex-col space-y-1">
                    <label for="password" class="text-gray-600">Password</label>
                    <input type="password" id="password" name="password" class="bg-gray-100 border border-gray-300 rounded-lg py-2 px-4 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" pattern="[A-Za-z0-9!@#$%^&*()_+=-{};:'<>,./?]" required>
                    <small id="password-error" class="text-red-500 hidden"></small>
                </div>
                <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Register</button>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('register-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            const errors = [];

            if (!username.match(pattern)) {
                document.getElementById('username-error').textContent = 'Invalid username';
                document.getElementById('username-error').classList.remove('hidden');
                errors.push('username');
            } else {
                document.getElementById('username-error').classList.add('hidden');
            }

            if (!email) {
                document.getElementById('email-error').textContent = 'Email is required';
                document.getElementById('email-error').classList.remove('hidden');
                errors.push('email');
            } else if (!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)) {
                document.getElementById('email-error').textContent = 'Invalid email';
                document.getElementById('email-error').classList.remove('hidden');
                errors.push('email');
            } else {
                document.getElementById('email-error').classList.add('hidden');
            }

            if (!password) {
                document.getElementById('password-error').textContent = 'Password is required';
                document.getElementById('password-error').classList.remove('hidden');
                errors.push('password');
            } else if (!password.match(pattern)) {
                document.getElementById('password-error').textContent = 'Invalid password';
                document.getElementById('password-error').classList.remove('hidden');
                errors.push('password');
            } else {
                document.getElementById('password-error').classList.add('hidden');
            }

            if (errors.length === 0) {
                try {
                    const response = await fetch('../backend/auth.php?action=register', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ username, email, password })
                    });

                    const data = await response.json();

                    if (data.success) {
                        alert('Registration successful!');
                        window.location.href = 'login.php';
                    } else {
                        alert(data.message);
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        });
    </script>

    <script>
        const pattern = "[A-Za-z\u0600-\u06FF0-9\s]+";
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking registration form. It includes validation rules for the username, email, and password fields, and uses AJAX to submit the form to the backend server. The form fields are validated on the client-side before submitting the form to the server. If the form is valid, it is submitted to the server using the `fetch` API. The server response is then handled and displayed to the user.