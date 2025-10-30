<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Publication - Saint Francis of Assisi College</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'sfac-blue': '#b70000ff', 
                        'sfac-gold': '#ffbd4aff', 
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <style>
        /* Custom styling */
        .shadow-sfac {
            box-shadow: 0 10px 15px -3px rgba(30, 58, 138, 0.1), 0 4px 6px -2px rgba(30, 58, 138, 0.05);
        }

        /* Background image overlay */
        body {
            position: relative;
            min-height: 100vh;
            background-color: transparent;
            overflow-x: hidden;
            z-index: 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('sfac2.png'); /* Confirm this path */
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            opacity: 0.25;
            pointer-events: none;
            z-index: -1;
        }
    </style>
</head>
<body class="bg-gray-100 font-sans min-h-screen">
    
    <nav class="bg-sfac-blue shadow-lg fixed top-0 w-full z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.html" class="flex-shrink-0 flex items-center space-x-2 text-white text-2xl font-bold tracking-wider">
                     <img 
                        src="sfac1.png" 
                        alt="SFAC Logo" 
                        class="h-8 w-8 rounded-full" 
                    >
                    <span>The Franciscan Plume</span>
                </a>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="index.html" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                            Home
                        </a>
                        <a href="about.php" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                            About Us
                        </a>
                        <a href="#" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                            Admissions
                        </a>
                        <a href="publication.php" class="bg-sfac-gold text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                            Student Publication
                        </a>
                        <a href="#" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                            Contact
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="pt-20 flex items-center justify-center p-4"> 
        <div class="max-w-4xl w-full bg-white p-8 md:p-12 rounded-xl shadow-sfac border-t-8 border-sfac-gold">
            
            <header class="text-center mb-6">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-sfac-blue leading-tight tracking-tighter uppercase">
                    The Franciscan Plume
                </h1>
                <p class="text-xl mt-2 text-sfac-gold font-semibold">
                    Official Student Publication of SFAC Bacoor
                </p>
            </header>

            <div class="space-y-6 text-lg text-gray-700">
                <p>
                    Welcome to the home of The Franciscan Plume, where the voices of our students are heard! This publication serves as the official platform for student journalists from across the campus.
                </p>
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-2xl font-semibold text-sfac-blue mb-2">Latest Issue Highlights</h3>
                    <ul class="list-disc list-inside ml-4 space-y-1">
                        <li>Feature: --</li>
                        <li>Opinion: --</li>
                        <li>Photo Gallery: --</li>
                    </ul>
                </div>
                <p class="text-center italic text-sm text-gray-500">
                    For submissions and inquiries, please visit our official facebook page.
                </p>
            </div>

            <footer class="mt-8 text-center text-gray-500 text-sm italic">
                <p>Informing and Inspiring the SFAC Community.</p>
            </footer>
            
        </div>
    </div>
</body>
</html>