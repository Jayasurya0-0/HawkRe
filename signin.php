<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dharshan_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("DB Connection Failed: " . $conn->connect_error); }

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname  = $_POST["fullname"];
    $email     = $_POST["email"];
    $password  = $_POST["password"];
    $confirm   = $_POST["confirm-password"];
    $phone     = $_POST["phone"];

    if ($password !== $confirm) {
        $error = "Passwords do not match!";
    } else {
    // REMOVED: $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO login (fullname, email, password, phone) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $password, $phone); // <-- NOW USING $password

        if ($stmt->execute()) {
            // Redirect to login page after successful registration
            header("Location: Login.php?registered=1");
            exit();
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SwatchLinks</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#57b5e7',
                        secondary: '#8dd3c7'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Pacifico&family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css" rel="stylesheet">
    <style>
        :where([class^="ri-"])::before {
            content: "\f3c2";
        }

        .weaving-pattern {
            background-image:
                radial-gradient(circle at 20% 80%, rgba(210, 105, 30, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(210, 105, 30, 0.03) 0%, transparent 50%);
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 3px #57b5e7;
        }

        .password-toggle {
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .password-toggle:hover {
            color: #57b5e7;
        }

        .custom-checkbox {
            appearance: none;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            background-color: white;
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .custom-checkbox:checked {
            background-color: #57b5e7;
            border-color: #57b5e7;
        }

        .custom-checkbox:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .country-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease-out;
        }
    </style>
</head>

<body class="font-['Crimson_Text'] bg-stone-50 weaving-pattern min-h-screen">
    <header class="bg-white/95 backdrop-blur-sm fixed w-full top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center ">
					 <img src="Images/Logo-removebg-preview.png"
                            alt="Logo" class="h-20 mr-0">
                    <h1 class="font-[''] text-3xl text-primary">HAWKRE</h1>
                    
                </div>
                <nav class="hidden md:flex space-x-8">
                    <a href="Index.html" data-readdy="true" class="text-primary font-semibold">Home</a>
                    <a href="Shop.html" class="text-gray-700 hover:text-primary transition-colors">Shop</a>
                    <a href="#size-guide" class="text-gray-700 hover:text-primary transition-colors">Size Guide</a>
                    <a href="Contact.html" class="text-gray-700 hover:text-primary transition-colors">Contact</a>
                </nav>
                <div class="flex items-center space-x-4">
                    <div class="relative hidden md:block">
                        <input type="text" placeholder="Search products..." class="w-64 pl-10 pr-4 py-2 border border-gray-300 !rounded-button text-sm focus:outline-none focus:border-primary">
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 flex items-center justify-center">
                            <i class="ri-search-line text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <button id="cart-toggle" class="relative bg-primary text-white p-2 !rounded-button hover:bg-secondary transition-colors">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-shopping-cart-line text-lg"></i>
                        </div>

                       
                    </button>
                      <a href="Signin.php" ><button id="cart-toggle" class="relative bg-primary text-white p-2 !rounded-button hover:bg-secondary transition-colors">
                        <div class="w-5 h-5 flex items-center justify-center">
                            <i class="ri-user-line text-lg"></i>
                        </div>
                    </button></a>
                </div>
            </div>
        </div>
    </header>

    <!-- Success/Error Messages -->
    <?php if ($success): ?>
    <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4">
        <div class="bg-green-500 text-white p-4 rounded-lg shadow-lg text-center font-medium animate-fade-in">
            <i class="ri-checkbox-circle-line text-2xl mr-2"></i>
            <?= $success ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($error): ?>
    <div class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md px-4">
        <div class="bg-red-500 text-white p-4 rounded-lg shadow-lg text-center font-medium animate-fade-in">
            <i class="ri-error-warning-line text-2xl mr-2"></i>
            <?= $error ?>
        </div>
    </div>
    <?php endif; ?>

    <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full space-y-8">
            <div class="text-center">
                <div class="mx-auto w-20 h-20 bg-primary/10 rounded-full flex items-center justify-center mb-6">
                    <i class="ri-user-add-line text-primary text-3xl"></i>
                </div>
                <h2 class="font-['Playfair_Display'] text-3xl font-bold text-stone-800 mb-2">Create Your Account</h2>
                <p class="text-stone-600">Join SwatchLinks </p>
            </div>

            <form method="POST" class="mt-8 space-y-6">
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="space-y-6">
                        <div>
                            <label for="fullname" class="block text-sm font-medium text-stone-700 mb-2">Full
                                Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="ri-user-line text-stone-400 text-lg"></i>
                                </div>
                                <input id="fullname" name="fullname" type="text" required
                                    class="w-full pl-10 pr-4 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                    placeholder="Enter your full name">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-stone-700 mb-2">Email
                                Address</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="ri-mail-line text-stone-400 text-lg"></i>
                                </div>
                                <input id="email" name="email" type="email" required
                                    class="w-full pl-10 pr-4 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                    placeholder="your.email@example.com">
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-stone-700 mb-2">Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="ri-lock-line text-stone-400 text-lg"></i>
                                </div>
                                <input id="password" name="password" type="password" required
                                    class="w-full pl-10 pr-12 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                    placeholder="Create a strong password">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="ri-eye-line password-toggle text-stone-400 text-lg"
                                        onclick="togglePassword('password')"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="confirm-password" class="block text-sm font-medium text-stone-700 mb-2">Confirm
                                Password</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="ri-lock-line text-stone-400 text-lg"></i>
                                </div>
                                <input id="confirm-password" name="confirm-password" type="password" required
                                    class="w-full pl-10 pr-12 py-3 border border-stone-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                    placeholder="Confirm your password">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                    <i class="ri-eye-line password-toggle text-stone-400 text-lg"
                                        onclick="togglePassword('confirm-password')"></i>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-stone-700 mb-2">Phone
                                Number</label>
                            <div class="flex">
                                <select
                                    class="country-select px-3 py-3 border border-stone-300 rounded-l-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-white pr-8">
                                    <option value="+91">+91</option>
                                    <option value="+1">+1</option>
                                    <option value="+44">+44</option>
                                    <option value="+61">+61</option>
                                    <option value="+86">+86</option>
                                    <option value="+33">+33</option>
                                    <option value="+49">+49</option>
                                </select>
                                <div class="relative flex-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ri-phone-line text-stone-400 text-lg"></i>
                                    </div>
                                    <input id="phone" name="phone" type="tel" required
                                        class="w-full pl-10 pr-4 py-3 border border-l-0 border-stone-300 rounded-r-lg focus:ring-2 focus:ring-primary focus:border-primary text-sm"
                                        placeholder="9876543210">
                                </div>
                            </div>
                        </div>

                       

                        <div class="flex items-start">
                            <input id="terms" name="terms" type="checkbox" required class="custom-checkbox mt-1 mr-3">
                            <label for="terms" class="text-sm text-stone-700">
                                I agree to the <a href="#"
                                    class="text-primary hover:text-secondary transition-colors duration-300">Terms of
                                    Service</a> and <a href="#"
                                    class="text-primary hover:text-secondary transition-colors duration-300">Privacy
                                    Policy</a>
                            </label>
                        </div>

                        <div>
                            <button type="submit"
                                class="w-full bg-primary hover:bg-secondary text-white py-3 px-4 !rounded-button font-medium transition-all duration-300 whitespace-nowrap">
                                Create Account
                            </button>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-stone-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-stone-500">Or sign up with</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button"
                                class="w-full inline-flex justify-center py-3 px-4 border border-stone-300 !rounded-button bg-white text-sm font-medium text-stone-500 hover:bg-stone-50 transition-colors duration-300">
                                <i class="ri-google-fill text-lg mr-2"></i>
                                Google
                            </button>
                            <button type="button"
                                class="w-full inline-flex justify-center py-3 px-4 border border-stone-300 !rounded-button bg-white text-sm font-medium text-stone-500 hover:bg-stone-50 transition-colors duration-300">
                                <i class="ri-facebook-fill text-lg mr-2"></i>
                                Facebook
                            </button>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <p class="text-stone-600">
                        Already have an account?
                        <a href="Login.php"
                            data-readdy="true"
                            class="text-primary hover:text-secondary font-medium transition-colors duration-300">Sign in
                            here</a>
                    </p>
                </div>
            </form>
        </div>
    </main>

    

    <script id="password-toggle">
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const toggle = field.nextElementSibling.querySelector('.password-toggle');
            if (field.type === 'password') {
                field.type = 'text';
                toggle.classList.remove('ri-eye-line');
                toggle.classList.add('ri-eye-off-line');
            } else {
                field.type = 'password';
                toggle.classList.remove('ri-eye-off-line');
                toggle.classList.add('ri-eye-line');
            }
        }
    </script>

    

    <script id="social-registration">
        document.addEventListener('DOMContentLoaded', function () {
            const googleButton = document.querySelector('button:has(.ri-google-fill)');
            const facebookButton = document.querySelector('button:has(.ri-facebook-fill)');

            googleButton.addEventListener('click', function () {
                alert('Google registration will be implemented. Redirecting to Google OAuth...');
            });

            facebookButton.addEventListener('click', function () {
                alert('Facebook registration will be implemented. Redirecting to Facebook OAuth...');
            });

            // Auto-dismiss messages after 5 seconds
            const messages = document.querySelectorAll('.animate-fade-in');
            messages.forEach(function(message) {
                setTimeout(function() {
                    message.style.opacity = '0';
                    message.style.transition = 'opacity 0.5s ease-out';
                    setTimeout(function() {
                        message.remove();
                    }, 500);
                }, 5000);
            });
        });
    </script>

  	<!-- body code goes here -->


	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) --> 
	<script src="js/jquery-3.4.1.min.js"></script>

	<!-- Include all compiled plugins (below), or include individual files as needed -->
	<script src="js/popper.min.js"></script> 
	<script src="js/bootstrap-4.4.1.js"></script>
  </body>
</html>