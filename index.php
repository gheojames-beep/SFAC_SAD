<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Saint Francis of Assisi College - Bacoor Campus</title>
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

        /* Background image overlay — apply to .sfac-bg-image if used, or to body as a fallback */
        .sfac-bg-image,
        body {
            position: relative;
            min-height: 100vh; /* Full height for fixed attachment */
            background-color: transparent; /* Let the pseudo-element show through */
            overflow-x: hidden; /* Prevent horizontal scroll on nav bar */
            z-index: 0;
        }

        .sfac-bg-image::before,
        body::before {
            content: '';
            position: fixed; /* Changed to fixed for better background control */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('sfac2.png'); /* Confirm this path */
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
            opacity: 0.25; /* 25% opacity (75% transparent) */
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
                <span>Saint Francis of Assisi College</span>
            </a>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="index.php" class="bg-sfac-gold text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        Home
                    </a>
                    <a href="about.php" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        About Us
                    </a>
                    <a href="#" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        Admissions
                    </a>
                    <a href="publication.php" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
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
            
            <div class="flex justify-center mb-8">
                <img 
                    src="sfac1.png" 
                    alt="Saint Francis of Assisi College Official Logo" 
                    class="w-28 h-28 md:w-36 md:h-36 object-cover rounded-full border-4 border-sfac-gold"
                >
            </div>

            <header class="text-center mb-6">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-sfac-blue leading-tight tracking-tighter uppercase">
                    SAINT FRANCIS OF ASSISI COLLEGE
                </h1>
                <p class="text-xl mt-2 text-sfac-gold font-semibold">
                    Bacoor Campus
                </p>
            </header>

            <div class="text-center mt-10 p-4 border-t border-b border-gray-200">
                <h2 class="text-lg md:text-xl font-medium text-gray-700 mb-1">
                    Campus Location
                </h2>
                <p class="text-2xl md:text-3xl font-light text-gray-800">
                    #96 Bayanan, City of Bacoor, Cavite, Philippines
                </p>
            </div>

            <footer class="mt-8 text-center text-gray-500 text-sm italic">
                <p>Academics and Beyond.</p>
            </footer>
            
        </div>
    </div>
</body>
</html>