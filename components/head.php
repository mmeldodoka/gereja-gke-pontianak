<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./pages/img/LOGO_GKE.png" rel="icon" type="image/png" width="70" height="70">
    <title>Gereja Kristen Evangelis</title>
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <style>
        .jadwal-location{
            font-size: 12px;
        }
@keyframes backgroundMove {
  0% {
    background-position: center top;
  }
  50% {
    background-position: center bottom;
  }
  100% {
    background-position: center top;
  }
}

.custom-bg {
  background-image: url('../pages/img/55.jpg');
  background-size: cover;
  background-position: center; 
  background-repeat: no-repeat;
  height: 100vh;
  animation: backgroundMove 90s infinite ease-in-out;
}

.custom-bg .overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.3);
  z-index: 1;
}

    
      
        @media (max-width: 480px) {
            .custom-bg {
  background-image: url('../pages/img/77 - Copy.jpg');
  background-size: cover;
  background-position: center; 
  background-repeat: no-repeat;
  height: 100vh;
  animation: backgroundMove 25s infinite ease-in-out;
}


            .carousel-item {
            height: 500px;
            background-position: center;
            background-size: cover;
        }
         
        }
        a {
            text-decoration: none;
            list-style-type: none;
        }
          /* Styling untuk Section Jadwal */
    .jadwal-section {
        background-color: #f8f9fa;
    }
    
    .section-title {
 
        font-weight: 500;
        margin-bottom: 15px;
    }
    
    .section-divider {
        width: 80px;
        height: 3px;
     
        margin: 0 auto 30px;
    }
    
    .jadwal-card {
        
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        padding: 25px;
        height: auto;
        transition: transform 0.3s ease;
    }
    
    .jadwal-card:hover {
        transform: translateY(-5px);
    }
   
    .jadwal-icon {
        background-color: #1a3c6e;
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 20px;
    }
    
    .jadwal-card h3 {
        color: #1a3c6e;
        font-size: 1.5rem;
        margin-bottom: 20px;
        font-weight: 600;
    }
    
    .jadwal-list {
        list-style: none;
        padding: 0;
        margin-bottom: 20px;
    }
    
    .jadwal-list li {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #e9ecef;
    }
    
    .jadwal-list li:last-child {
        border-bottom: none;
    }
    
    .jadwal-time {
        display: block;
        font-weight: 600;
        color: #495057;
        margin-bottom: 5px;
    }
    
    .jadwal-desc {
        color: #6c757d;
    }
    
    .jadwal-location {
        color: #6c757d;
        font-style: italic;
    }
    
    .btn-primary {
        background-color: #1a3c6e;
        border-color: #1a3c6e;
        padding: 10px 25px;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        background-color: #13305a;
        border-color: #13305a;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(26, 60, 110, 0.3);
    }
    .navbar {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    position: sticky; /* Menggunakan sticky agar navbar tetap di atas saat scroll */
    top: 0; /* Posisi navbar di atas layar */
    z-index: 993493; /* Pastikan navbar tetap di atas elemen lainnya */
}

        .navbar-brand {
            font-weight: bold;
            color: #1a3c6e !important;
        }
        .nav-link {
            color: #495057 !important;
            font-weight: 500;
            padding: 0.8rem 1rem !important;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #1a3c6e !important;
            background-color: rgba(26, 60, 110, 0.05);
        }
        .active {
            color: #1a3c6e !important;
            border-bottom: 3px solid #1a3c6e;
        }
        .navbar-toggler {
            border: none;
        }
        .dropdown-menu {
            border-radius: 0.25rem;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        .dropdown-item:hover {
            background-color: rgba(26, 60, 110, 0.05);
            color: #1a3c6e;
        }
        @media (max-width: 992px) {
            .custom-bg {
  background-image: url('../pages/img/77 - Copy.jpg');
  background-size: cover;
  background-position: center; 
  background-repeat: no-repeat;
  height: 100vh;
  animation: backgroundMove 35s infinite ease-in-out;
}
            .active {
                border-bottom: none;
                background-color: rgba(26, 60, 110, 0.05);
            }
        }
        
        /* Carousel Styling */
        .carousel-item {
            height: 500px;
            background-position: center;
            background-size: cover;
        }
        .carousel-caption {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 20px;
            border-radius: 5px;
            max-width: 80%;
            margin: 0 auto;
        }
        
        /* Theme Section */
        .theme-section {
    color: wheat;
    font-weight: 800; /* Sedikit dikurangi dari 900 untuk keterbacaan lebih baik */
    font-size: 12rem; /* Ukuran font yang lebih kecil agar tidak bersempit */
    font-family: 'Poppins', 'Montserrat', sans-serif; /* Font yang lebih stylish dan modern */
    line-height: 1.4; /* Jarak antar baris yang lebih lega */
    letter-spacing: 0.02em; /* Jarak antar huruf diperlebar */
    padding: 80px 40px; /* Padding yang lebih lega di semua sisi */
    margin: 30px auto; /* Margin untuk memberikan ruang di sekitarnya */
    text-align: center;
    position: relative;
    z-index: 1381;
    top: -27rem; /* Posisi lebih tinggi */
    max-width: 90%; /* Membatasi lebar maksimal */
    text-shadow: 3px 3px 10px rgba(0, 0, 0, 0.6); /* Bayangan teks yang lebih halus */
    transition: all 0.4s ease; /* Transisi lebih halus */
 
    border-radius: 15px; /* Sudut lebih membulat */
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); /* Bayangan box untuk dimensi */
    overflow: hidden; /* Mencegah konten meluap */
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: -23rem;
        }

/* Tambahkan efek glow animasi */
.theme-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
    animation: shine 3s infinite linear;
}

@keyframes shine {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Efek hover yang lebih menarik */


/* Media query untuk responsivitas yang lebih baik */
@media (max-width: 1200px) {
    .theme-section {
        font-size: 1rem;
        top: -20rem;
    }
}

@media (max-width: 768px) {
    .navbar {
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    background-color: #fff;
    position: sticky; /* Menggunakan sticky agar navbar tetap di atas saat scroll */
    top: 0; /* Posisi navbar di atas layar */
    z-index: 993493; /* Pastikan navbar tetap di atas elemen lainnya */
}
    .theme-section {
        font-size: 20px;
        top: -20rem;
        padding: 40px 20px;
        letter-spacing: 0.01em;
        color: wheat;
        font-weight: 900;
        margin-bottom: -14rem;
        margin-top: 2rem;
        /* color: #1a3c6e; */
       
    }
    .theme-section h1 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
        }
}

@media (max-width: 480px) {
    .theme-section {
        font-size: 1rem;
        top: -24rem;
        padding: 30px 15px;
    }
}
.theme-verse{
    position: relative;
    z-index: 19981;

}

        .theme-section p{
            font-size: 20rem;

        }
   

        .theme-section p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .theme-verse {
            font-style: italic;
            margin-top: 20px;
            font-size: 1.1rem;
            color: #1a3c6e;
        }
            /* News Card Styles */
    .news-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }
    
    .news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .news-image-container {
        position: relative;
        overflow: hidden;
    }
    
    .news-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .news-card:hover .news-image {
        transform: scale(1.05);
    }
    
    .news-date {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #e74c3c;
        color: #fff;
        padding: 5px 10px;
        border-radius: 5px;
        text-align: center;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
    
    .news-date .day {
        font-size: 1.2rem;
        font-weight: 700;
        display: block;
        line-height: 1;
    }
    
    .news-date .month {
        font-size: 0.8rem;
        text-transform: uppercase;
    }
    
    .news-content {
        padding: 20px;
    }
    
    .news-title {
        color: #2c3e50;
        font-size: 1.25rem;
        margin-bottom: 10px;
        font-weight: 600;
    }
    
    .news-excerpt {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }
    
    .news-link {
        color: #3498db;
        font-weight: 600;
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s;
        display: inline-block;
    }
    
    .news-link:hover {
        color: #2980b9;
    }
    
    .news-link i {
        margin-left: 5px;
        transition: transform 0.3s;
    }
    
    .news-link:hover i {
        transform: translateX(3px);
    }
    
    /* Activities Sidebar Styles */
    .activities-sidebar {
        background: #fff;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        height: 100%;
    }
    
    .sidebar-header {
        text-align: center;
        margin-bottom: 25px;
    }
    
    .sidebar-title {
        color: #2c3e50;
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .sidebar-divider {
        height: 3px;
        width: 50px;
        background: #e74c3c;
        margin: 0 auto;
    }
    
    .activity-card {
        display: flex;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #ecf0f1;
    }
    
    .activity-card:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .activity-date {
        background: #3498db;
        color: #fff;
        padding: 10px;
        border-radius: 5px;
        text-align: center;
        margin-right: 15px;
        min-width: 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    
    .activity-day {
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1;
    }
    
    .activity-month {
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 600;
    }
    
    .activity-year {
        font-size: 0.7rem;
    }
    
    .activity-content {
        flex: 1;
    }
    
    .activity-title {
        color: #2c3e50;
        font-size: 1.1rem;
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .activity-time, .activity-location {
        color: #7f8c8d;
        font-size: 0.85rem;
        margin-bottom: 3px;
    }
    
    .activity-time i, .activity-location i {
        margin-right: 5px;
        color: #3498db;
    }
    
    /* General Section Styles */

    
    .section-divider {
        height: 3px;
        width: 80px;
     
        margin: 0 auto;
    }
    
    /* Button Styles */
    .btn-primary {
        background-color: #3498db;
        border-color: #3498db;
        border-radius: 30px;
        padding: 10px 25px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-primary:hover {
        background-color: #2980b9;
        border-color: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }
    
    .btn-outline-primary {
        color: #3498db;
        border-color: #3498db;
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-outline-primary:hover {
        background-color: #3498db;
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .activities-sidebar {
            margin-top: 50px;
        }
    }
    
    @media (max-width: 767.98px) {
        .news-card, .activity-card {
            margin-bottom: 30px;
        }
    }
        /* Sermon Section Styles */
        .khotbah-section {
        background-color: #f8f9fa;
    }
    
    .section-description {
        color: #7f8c8d;
        max-width: 700px;
        margin: 0 auto;
    }
    
    /* Sermon Card Styles */
    .sermon-card {
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    
    .sermon-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    
    .sermon-image-container {
        position: relative;
        overflow: hidden;
    }
    
    .sermon-image {
        width: 100%;
        height: 180px;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .sermon-card:hover .sermon-image {
        transform: scale(1.05);
    }
    
    .sermon-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.3);
        display: flex;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .sermon-card:hover .sermon-overlay {
        opacity: 1;
    }
    
    .sermon-play-btn {
        width: 50px;
        height: 50px;
        background: #e74c3c;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #fff;
        font-size: 1.2rem;
        transition: all 0.3s;
    }
    
    .sermon-play-btn:hover {
        background: #c0392b;
        transform: scale(1.1);
    }
    
    .sermon-content {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .sermon-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 0.8rem;
        color: #7f8c8d;
    }
    
    .sermon-meta i {
        margin-right: 5px;
        color: #3498db;
    }
    
    .sermon-title {
        color: #2c3e50;
        font-size: 1.1rem;
        margin-bottom: 10px;
        font-weight: 600;
        line-height: 1.4;
    }
    
    .sermon-excerpt {
        color: #7f8c8d;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
        flex: 1;
    }
    
    .sermon-actions {
        display: flex;
        justify-content: space-between;
        border-top: 1px solid #ecf0f1;
        padding-top: 15px;
    }
    
    .sermon-action-btn {
        color: #3498db;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s;
    }
    
    .sermon-action-btn:hover {
        color: #2980b9;
    }
    
    .sermon-action-btn i {
        margin-right: 5px;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 991.98px) {
        .sermon-meta {
            flex-direction: column;
        }
        
        .sermon-date {
            margin-top: 5px;
        }
    }
    
    @media (max-width: 767.98px) {
        .sermon-title {
            font-size: 1rem;
        }
        
        .sermon-excerpt {
            font-size: 0.85rem;
        }
    }

        
    .hero-section {
      background: linear-gradient(to right, rgba(41, 128, 185, 0.9), rgba(142, 68, 173, 0.9)), 
                  url('/pages/img/home1.jpg');
      background-size: cover;
      background-position: center;
      color: white;
      padding: 80px 30px;
      text-align: center;
      margin-bottom: 40px;
      position: relative;
      overflow: hidden;
      border-bottom-left-radius: 50px;
      border-bottom-right-radius: 50px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .hero-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url('/api/placeholder/100/100');
      background-size: 100px 100px;
      opacity: 0.05;
    }
    
    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 800px;
      margin: 0 auto;
    }
    
    .hero-subtitle {
      text-transform: uppercase;
      letter-spacing: 3px;
      font-weight: 300;
      margin-bottom: 10px;
      font-size: 16px;
      opacity: 0.9;
    }
    
    .hero-title {
      font-size: 48px;
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
      display: inline-block;
    }
    
    .hero-title::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 4px;
      background: white;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
    }
    
    .hero-description {
      font-size: 18px;
      line-height: 1.6;
      margin-bottom: 30px;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .filters {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 15px;
      margin-bottom: 40px;
      padding: 0 20px;
    }
    
    .filter-btn {
      background: white;
      border: none;
      padding: 10px 20px;
      border-radius: 25px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      font-size: 14px;
    }
    
    .filter-btn.active {
      background: #3498db;
      color: white;
    }
    
    .filter-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    
    .section-title {
      text-align: center;
      margin-bottom: 40px;
      position: relative;
      font-size: 22px;
      color: #2c3e50;
    }
    
    .section-title::after {
      content: '';
      position: absolute;
      width: 70px;
      height: 3px;
      background: linear-gradient(to right, #3498db, #9b59b6);
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
    }
    
    .news-container {
      padding: 0 30px 50px;
    }
    
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }
    
    .card {
      background: white;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
    }
    
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .card-1 {
      border-top: 5px solid #3498db;
    }
    
    .card-2 {
      border-top: 5px solid #e74c3c;
    }
    
    .card-3 {
      border-top: 5px solid #2ecc71;
    }
    
    .card-4 {
      border-top: 5px solid #f1c40f;
    }
    
    .card-image {
      height: 200px;
      overflow: hidden;
      position: relative;
    }
    
    .card-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }
    
    .card:hover .card-image img {
      transform: scale(1.1);
    }
    
    .date-badge {
      position: absolute;
      top: 15px;
      right: 15px;
      background: rgba(255, 255, 255, 0.9);
      padding: 5px 10px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
      color: #2c3e50;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    
    .card-content {
      padding: 20px;
    }
    
    .category {
      display: inline-block;
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-weight: bold;
      margin-bottom: 10px;
      padding: 3px 8px;
      border-radius: 10px;
    }
    
    .cat-ibadah {
      background-color: #e3f2fd;
      color: #1976d2;
    }
    
    .cat-pelayanan {
      background-color: #ffebee;
      color: #c62828;
    }
    
    .cat-komunitas {
      background-color: #e8f5e9;
      color: #2e7d32;
    }
    
    .cat-perayaan {
      background-color: #fffde7;
      color: #f57f17;
    }
    
    .card-title {
      font-size: 22px;
      color: #2c3e50;
      margin-bottom: 10px;
      line-height: 1.3;
    }
    
    .card-excerpt {
      color: #7f8c8d;
      line-height: 1.6;
      margin-bottom: 15px;
    }
    
    .card-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 1px solid #ecf0f1;
    }
    
    .read-more {
      display: inline-flex;
      align-items: center;
      color: #3498db;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s;
    }
    
    .read-more:hover {
      color: #2980b9;
    }
    
    .read-more span {
      margin-left: 5px;
      transition: transform 0.3s;
    }
    
    .read-more:hover span {
      transform: translateX(5px);
    }
    
    .share {
      color: #95a5a6;
      font-size: 14px;
      cursor: pointer;
    }
    
    .share:hover {
      color: #7f8c8d;
    }
    
    @media (max-width: 768px) {
      .hero-title {
        font-size: 36px;
      }
      
      .hero-description {
        font-size: 16px;
      }
      
      .grid {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
      }
      
      .card-title {
        font-size: 18px;
      }
    }
    /* Footer Styles */
    .footer {
            background-color: #2b3542;
            color: #ffffff;
            padding: 40px 0;
            font-family: 'Arial', sans-serif;
        }
        
        .footer-container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        
        .footer-branding {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            flex: 1 1 250px;
        }
        
        .footer-logo {
            width: 80px;
            height: auto;
            margin-right: 15px;
        }
        
        .footer-title {
            font-size: 18px;
            font-weight: bold;
            line-height: 1.3;
        }
        
        .footer-info {
            flex: 1 1 250px;
            margin-bottom: 20px;
        }
        
        .footer-heading {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #f8dc81;
        }
        
        .footer-address {
            margin-bottom: 15px;
            line-height: 1.6;
        }
        
        .footer-map {
            flex: 2 1 400px;
            margin-bottom: 20px;
        }
        
        .map-container {
            width: 100%;
            height: 200px;
            border-radius: 5px;
            overflow: hidden;
            border: 3px solid #465166;
        }
        
        .footer-social {
            margin-bottom: 20px;
            flex: 1 1 250px;
        }
        
        .social-links {
            display: flex;
            gap: 15px;
        }
        
        .social-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #465166;
            border-radius: 50%;
            transition: background-color 0.3s;
        }
        
        .social-icon:hover {
            background-color: #f8dc81;
        }
        
        .social-icon i {
            color: white;
            font-size: 18px;
        }
        
        .footer-copyright {
            width: 100%;
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #465166;
            font-size: 14px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 992px) {
            .footer-container {
                flex-wrap: wrap;
            }
            
            .footer-branding, .footer-info, .footer-social {
                flex: 1 1 300px;
            }
            
            .footer-map {
                flex: 1 1 100%;
                order: 4;
            }
        }
        
        @media (max-width: 768px) {
            .footer-container {
                flex-direction: column;
            }
            
            .footer-branding, .footer-info, .footer-social, .footer-map {
                flex: 1 1 100%;
                margin-bottom: 30px;
            }
            
            .footer-map {
                order: 0;
            }
        }
        /* Responsive styles */
        @media (max-width: 768px) {
            .sermon-card {
                flex-direction: column;
                background-size: cover;
            }
            
            .sermon-image {
                height: auto;
            }
            
            .sermon-content {
                padding: 20px; /* Adjust padding for mobile */
            }
        }
        
    </style>
</head>