<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Styles for the suggestion box */
        .suggestion-box {
            display: none;  
            border: 1px solid #ccc;
            background: white;
            position: absolute;
            z-index: 1000;
            width: calc(100% - 20px);
            max-height: 150px;
            overflow-y: auto;
        }
        .suggestion-item {
            padding: 10px;
            cursor: pointer;
        }
        .suggestion-item:hover {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body style="background-color: white">
    <div id="sidebar-container">
        <div class="sidebar" id="sidebar">
            <div class="top">
                <div class="logo">
                    <i class="bx bxl-codepen"></i>
                    <span>Books</span>
                </div>
                <i class="bx bx-menu" id="btn"></i>        
            </div>
            
            <ul>
                <li>
                    <a href="project.html">
                        <i class="bx bx-home"></i>
                        <span class="nav-item">Home</span>
                    </a>
                    <span class="tooltip">Home</span>
                </li>
                <li>
                    <a href="myBooks.html">
                        <i class="bx bx-food-menu"></i>
                        <span class="nav-item">My Books</span>
                    </a>
                    <span class="tooltip">My Books</span>
                </li>
                <!-- <li>
                    <a href="categories.html">
                        <i class="bx bx-list-check"></i>
                        <span class="nav-item">Categories</span>
                    </a>
                    <span class="tooltip">Categories</span>
                </li> -->
                <li>
                    <a href="about.html">
                        <i class="bx bxs-grid-alt"></i>
                        <span class="nav-item">About</span>
                    </a>
                    <span class="tooltip">About</span>
                </li>
                <li>
                    <a href="profile.html">
                        <i class="bx bx-user"></i>
                        <span class="nav-item">Profile</span>
                    </a>
                    <span class="tooltip">Profile</span>
                </li>
                <li>
                    <a href="login.html">
                        <i class='bx bx-log-in'></i>
                        <span class="nav-item">Login</span>
                    </a>
                    <span class="tooltip">Login</span>
                </li>
                <li>
                    <a href="logout.html">
                        <i class="bx bx-log-out"></i>
                        <span class="nav-item">Logout</span>
                    </a>
                    <span class="tooltip">Logout</span>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main wrapper for search and boxes -->
    <div class="wrapper">  
        <div class="main-content">
            <!-- Text -->
            <div class="text">
                <form action="booksCollection.html">
                    <h3>Top Picks of September:</h3>
                    <p>Your Must-Haves for This Month!</p>
                    <!-- Discover Button -->
                    <button class="discover">Discover more</button>
                </form>
            </div>
            
            <!-- Boxes -->
            <div id="boxes">
                <div class="smallbox">
                    <a href="القيادة-في-الاسلام.html">
                        <img src="Book1.png" alt="موسوعة القيادة في الإسلام">
                    </a>
                </div>
                <div class="smallbox">
                    <a href="معجزة-في-القرآن.html">
                        <img src="Book2.png" alt="معجزة القران">
                    </a>
                </div>
                <div class="smallbox">
                    <a href="محاط-بالنرجسيين.html">
                        <img src="Book3.png" alt="معجزة القران">
                    </a>
                </div>
            </div> <!-- End of Boxes -->
        </div>
        
        <!-- Search Box -->
        <div id="search-box">
            <form action="">
                <div class="search-container">
                    <a><img src="flter.png" alt="filter" class="save-icon" id="filter"></a>
                    <input class="search-input" type="text" placeholder="Looking for a book? " id="search-input">
                    <button class="search-btn">Search</button>
                </div>
                <div class="suggestion-box" id="suggestion-box">
                    <div class="suggestion-item" data-link="كتب-دينيه.html">Religious books</div>
                     <div class="suggestion-item" data-link="كتب-عربيه.html">Arabic books</div>
                    <div class="suggestion-item" data-link="كتب-اجنبيه.html">Foreign books</div>
                    <div class="suggestion-item" data-link="الأدب-الشعر.html">Literature and poetry books</div>
                </div>
            </form>
        </div> <!-- End of Search Box -->
        <!-- Statistics -->
<div class="statistics">
    <div class="statistics-text">
        <h2>Statistics Genre</h2>
        <p>Discover the world of statistics in our comprehensive library collection, where numbers come alive to reveal insights about the world around us. Our selection covers a wide range of topics, including introductory statistics, probability theory, data analysis, statistical methods, and applied statistics across various fields. Whether you’re a student, researcher, or enthusiast, you’ll find valuable resources on key statistical concepts, hands-on guides, and the latest advancements in statistical science. Dive into books that make complex ideas accessible, and equip yourself with the knowledge to make data-driven decisions and understand trends in an increasingly data-oriented world.</p>
    </div>
    <img src="Genere.png" width="400px" height="300px" alt="Statistics Genre">
</div> <!-- End of stats -->

<!-- Top 10 Box -->
<div id="Tenboxes">
    <div id="div-h1">
        <h1>Top Five Trend Books</h1>
    </div>
    <div class="tenBoxes">
        <a href="رسائل-من-النبي.html">
            <img src="1.1.png" alt="">
        </a>
    </div>
    <div class="tenBoxes">
        <a href="رواية-الباغ.html">
            <img src="2.1.png" alt="">
        </a>
    </div>
    <div class="tenBoxes">
        <a href="النبيذه.html">
            <img src="3.1.png" alt="">
        </a>
    </div>
    <div class="tenBoxes">
        <a href="%D9%86%D8%B8%D8%A7%D9%85-%D8%A7%D9%84%D8%AA%D9%81%D8%A7%D9%87%D9%87.html">
            <img src="4.1.png" alt="">
        </a>
    </div>
    <div class="tenBoxes">
        <a href="الحغيده-الاميركيه.html">
            <img src="5.1.png" alt="">
        </a>
    </div>
</div>

<!-- Content Section -->
<section>
    <div class="content-section">
        <div class="text-content">
            <h2>"Unlock a World of Knowledge – Read Anytime, Anywhere!"</h2>
            <p>You can immerse yourself in a vast collection of books from various genres, all accessible at your fingertips. Whether you’re seeking the latest bestsellers, timeless classics, or hidden gems, our platform offers a seamless reading experience designed for book lovers of all ages. Enjoy the freedom to explore, discover, and enjoy literature on your own terms. Join us today and turn every moment into a reading adventure!</p>
        </div>
        <div class="image-content">
            <img src="b.jpg" alt="Reading" class="main-image">
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-links">
            <p>Copyright &#169; 2024 Digital Library. All Rights Reserved.</p>
        </div>
        <div class="footer-contact">
            <span>Saudi Arabia</span>
            <span><a style="color:white; font-weight: bolder" href="mailto:info@excursio.sa">info@excursio.sa</a></span>
            <span><a href="#" style="color:white; font-weight: bolder">+966 495 840 52</a></span>
        </div>
    </div>
</footer>     
    </div>
    
    <hr/>

    <script>
        const btn = document.getElementById('btn');
        const sidebar = document.getElementById('sidebar');
        const searchInput = document.getElementById('search-input');
        const suggestionBox = document.getElementById('suggestion-box');

        btn.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });

        // Show suggestions when the input is clicked
        searchInput.addEventListener('click', () => {
            suggestionBox.style.display = 'block';
        });

        // Handle click on suggestion items
        suggestionBox.addEventListener('click', (event) => {
            if (event.target.classList.contains('suggestion-item')) {
                const link = event.target.getAttribute('data-link');
                if (link) {
                    window.location.href = link; // Redirect to the selected book category page
                } else {
                    searchInput.value = event.target.textContent; // Set input to the selected suggestion
                    suggestionBox.style.display = 'none'; // Hide suggestions
                }
            }
        });

        // Hide suggestions when clicking outside
        document.addEventListener('click', (event) => {
            if (!searchInput.contains(event.target) && !suggestionBox.contains(event.target)) {
                suggestionBox.style.display = 'none';
            }
        });
        
    </script>
</body>
</html>