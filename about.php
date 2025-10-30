<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Saint Francis of Assisi College</title>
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
                <span>About Us</span>
            </a>
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="index.php" class="text-white hover:bg-sfac-gold hover:text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
                        Home
                    </a>
                    <a href="about.php" class="bg-sfac-gold text-sfac-blue px-3 py-2 rounded-md text-sm font-medium transition duration-150 ease-in-out">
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
            
            <header class="text-center mb-6">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-sfac-blue leading-tight tracking-tighter uppercase">
                    The Franciscan Legacy
                </h1>
                <p class="text-xl mt-2 text-sfac-gold font-semibold">
                    Saint Francis of Assisi College
                </p>
            </header>

            <div class="space-y-6 text-lg text-gray-700">
                <p>
                    Saint Francis of Assisi College had its beginnings in 1981, when the husband-and-wife team of Dr. Evangeline Oñas-Orosco and Dr. Arturo Agapito Orosco, Sr., opened a two-classroom preparatory school in Talon III, Las Piñas City to provide affordable quality education for young children. By 1983, the school’s popularity was such that a two-storey, full elementary school building had to be constructed to meet the needs of the surrounding community. The opening of the high school department quickly followed in 1986, ensuring placements for SFAC graduates at the secondary level. At the same time, two new campuses were established, one in Taguig City, and one in Los Baños, Laguna.
                </p>
                <p>
                    In 1989, the tertiary level in SFAC came into being offering several courses both in degree and non-degree programs. New campuses have since been added: the Pamplona, Las Piñas campus in 1990, the Bacoor, Cavite campus in 1994, the Alabang, Muntinlupa campus in 1996. In the same year, 1996, Saint Anthony School of Las Piñas came under SFAC supervision and management. Dasmariñas, Cavite campus opened in 1999. The Biñan campus, in Laguna opened in 2006. In 2010, the Los Baños campus was renamed Saint Anthony School of Los Baños, named after the patron saint of the locality. The 10th campus, located in Sta. Rosa, Laguna accepts enrollees starting S.Y. 2012 – 2013. In line with corporate branding moves, the Pamplona campus, being the smallest campus, moved its operation to the main campus in 2014. prepares students for leadership and success in a global society. We believe in nurturing both the mind and the spirit.
                </p>
                <p>
                    Dr. Arturo O. Orosco, Jr., succeeding his mother as school president in 2012, steered the school system into a brand where bayanihan spirit cultivates the deep heritage of the school. Bold moves and decisions are continuously being made to meet the new leadership’s branding innovations and to meet the founders’ objective of serving more communities, and societies, at large.
                </p>
                <p>
                    Today, Saint Francis of Assisi College offers complete education from preschool up to the graduate level of education.
                </p>
                <p>
                    In its more than two decades of existence, SFAC, recognized by the Department of Education (DepEd), Technical Education and Skills Development Authority (TESDA) and by the Commission on Higher Education (CHED), has pursued programs of instruction grounded on academic, cultural and sports excellence and tempered by Christian and Franciscan values exemplified by its patron, Saint Francis of Assisi. The Bureau of Immigration has granted SFAC the authority to accept foreign students.
                </p>
                <p>
                    A rich and responsive curriculum, a corps of well-trained, experienced and caring teachers, dynamic administrators, and an atmosphere conducive to excellence — all make up the lifelong learning experiences at SFAC.
                </p>
                <p>
                    To keep abreast with the rapid growth and changes in the educational trends in the country and elsewhere, SFAC established its Center for Excellence in Academics, Research and Training Services (Centrex) which serves as the standard-setting entity of its academic operations. Committed in providing a value-laden, excellent education, the Centrex focuses on seven (7) areas: Curriculum Development, Textbook Evaluation, Institutional Examinations, Review of Academic Policies and Procedures, Faculty Training and Ranking, Organization/Leadership Development, and Institutional Research. The Centrex ensures that uniform standards are observed and maintained in all SFAC campuses. Aside from the Centrex, a Central Office (C.O.) and a Central Purchasing (C.P.) unit likewise guarantee the operational stability of SFAC for the benefit of its employees, suppliers, students and other stakeholders.
                </p>
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-2xl font-semibold text-sfac-blue mb-2">SFAC Vision</h3>
                    <p>Saint Francis of Assisi College (SFAC) aims to be an exemplar for progressive holistic education, blending academic excellence with physical, spiritual, and cultural values.</p>
                </div>
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-2xl font-semibold text-sfac-blue mb-2">SFAC Mission</h3>
                    <p>SFAC is fully committed to academic success through quality instruction, purposeful research, sustainable extension services while promoting love of God, family, and country.</p>
                </div>
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h3 class="text-2xl font-semibold text-sfac-blue mb-2">SFAC Core Values</h3>
                    <p>Our character is shaped by the life and teachings of our patron, Saint Francis of Assisi, and guided by the enduring values of Faith, Humility, Discipline, and Service.</p>
                </div>
            </div>

            <footer class="mt-8 text-center text-gray-500 text-sm italic">
                <p>Academics and Beyond</p>
                <p>Designed by: Gheony James F. Agbayani</p>
            </footer>
            
        </div>
    </div>
</body>
</html>