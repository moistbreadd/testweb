<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UiTM Raub One-Stop Facilities Booking</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
  
    <header class="top-nav">
        <div class="nav-container">
        <div class="logo">
            <span class="logo-uitm">UiTM</span>
            <span class="logo-point">FBS</span>
        </div>
        <div class="nav-links">
            <a href="login.php" class="btn-text">Login</a>
            
        </div>
        </div>
    </header>

    
    <section class="hero-banner">
        <div class="hero-overlay"></div>
        <div class="hero-content">
        <h1>UiTM Raub One-Stop Facilities Booking</h1>
        <p>Find and reserve campus halls, labs, and sports courts instantly.</p>
        
        
        <form class="hero-search-box">
            <select class="search-dropdown">
            <option value="">Any Category</option>
            <option value="hall">Dewan / Hall</option>
            <option value="sports">Gelanggang / Sports</option>
            <option value="academic">Bilik Seminar / Academic</option>
            <option value="lab">Makmal / Lab</option>
            </select>
            <button type="submit" class="search-submit">Search</button>
        </form>
        </div>
    </section>

    
    <main class="main-content">
        
        
        <section class="facility-section">
        <div class="section-header">
            <h2>Popular spaces in UiTM Raub</h2>
            <a href="#" class="view-all">View All &rarr;</a>
        </div>
        <div class="grid">
            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205" alt="Dewan Titiwangsa">
            </div>
            <div class="card-body">
                <h3>Dewan Titiwangsa</h3>
            </div>
            </article>
            
            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30" alt="Auditorium Ibnu Khaldun">
            </div>
            <div class="card-body">
                <h3>Auditorium Ibnu Khaldun</h3>
            </div>
            </article>
        </div>
        </section>

        
        <section class="facility-section">
        <div class="section-header">
            <h2>Sport Facilities</h2>
        </div>
        <div class="grid">
            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1518063319789-7217e6706b04" alt="Gelanggang Futsal">
            </div>
            <div class="card-body">
                <h3>Gelanggang Futsal</h3>
            </div>
            </article>

            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1595435934249-5df7ed86e1c0" alt="Gelanggang Tenis">
            </div>
            <div class="card-body">
                <h3>Gelanggang Tenis</h3>
            </div>
            </article>
        </div>
        </section>

        
        <section class="facility-section">
        <div class="section-header">
            <h2>Teaching and Learning</h2>
        </div>
        <div class="grid">
            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1431540015161-0bf868a2d407" alt="Bilik Seminar Cempaka">
            </div>
            <div class="card-body">
                <h3>Bilik Seminar Cempaka</h3>
            </div>
            </article>

            <article class="facility-card">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1562774053-701939374585" alt="Makmal Komputer 3">
            </div>
            <div class="card-body">
                <h3>Makmal Komputer 3</h3>
            </div>
            </article>
        </div>
        </section>

    </main>

    
    <footer class="site-footer">
        <div class="footer-container">
        <div class="footer-col">
            <h4>About UiTM Raub</h4>
            <ul>
            <li><a href="#">Vision & Mission</a></li>
            <li><a href="#">Campus Map</a></li>
            <li><a href="#">Directory</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Address</h4>
            <p>Universiti Teknologi MARA (UiTM)<br>Cawangan Pahang Kampus Raub<br>27600 Raub, Pahang, Malaysia</p>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <ul>
            <li><a href="#">Student Portal</a></li>
            <li><a href="#">Library</a></li>
            <li><a href="#">Helpdesk</a></li>
            </ul>
        </div>
        </div>
        <div class="footer-bottom">
        <p>&copy; 2026 Universiti Teknologi MARA. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>