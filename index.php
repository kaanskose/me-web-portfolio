<?php 
// Üst kısmı sayfaya dahil et
require_once 'includes/header.php'; 
?>

    <main>
    <!-- KARŞILAMA EKRANI (HERO SECTION) -->
<section class="hero-section">
    <div class="hero-content">
        <!-- SOL TARAF: Yazılar ve Sosyal Medya (Bir bütün olarak bu kutunun içinde kalmalı) -->
        <div class="hero-text">
            <h1>Kaan Köse</h1>
            <p>yazılım süreçlerini yönetmeyi seven ve onları iş üstünde öğrenen geleceğin yazılımcısı</p>
            
           <div class="social-links">
    <span class="social-handle">@kaanskosedev</span> 
    
    <a href="https://github.com/kaanskose" target="_blank" class="social-icon">
        <i class="fa-brands fa-github"></i>
    </a>
    
    <a href="https://www.linkedin.com/in/kaan-selahattin-köse-6054a0379" target="_blank" class="social-icon">
        <i class="fa-brands fa-linkedin-in"></i>
    </a>
    
    <a href="https://x.com/kaanskosedev" target="_blank" class="social-icon">
        <i class="fa-brands fa-x-twitter"></i>
    </a>
    
    <a href="https://www.youtube.com/@KasekaSoftware" target="_blank" class="social-icon">
        <i class="fa-brands fa-youtube"></i>
    </a>
    
    <a href="https://www.reddit.com/user/Kaanskosedev/" target="_blank" class="social-icon">
        <i class="fa-brands fa-reddit"></i>
    </a>
</div>
        </div>

        <!-- SAĞ TARAF: Fotoğraf (Ayrı bir kutu olarak kalmalı) -->
        <div class="hero-image">
            <img src="assets/images/profile.jpg" alt="Kaan Köse" class="hero-img">
        </div>
    </div>
</section>
    <!-- BİYOGRAFİ EKRANI -->
    <section id="bio" class="bio-section">
        <div class="bio-container">
            <div class="bio-content">
                <h2>Hakkımda</h2>
                <p>Selam! Ben Kaan Köse.
20 yaşındayım. Hayatımın büyük bir kısmını yazılım, strateji ve iyi müzik oluşturuyor. Karabük Üniversitesi TOBB MYO'da Bilgisayar Programcılığı okuyorum ancak yolculuğum burada bitmiyor; hedefim Yönetim Bilişim Sistemleri alanında uzmanlaşmak.</p>
                <p>Benim için bir şeyi öğrenmenin en iyi yolu klavyenin başına geçip o kodu satır satır yazmaktır. Hata yapmaktan çekinmeden, deneyerek öğrenmeyi seviyorum. En son PHP tabanlı Kaseka Teknik adında bir sistem geliştirdim ve şu sıralar yaz tatilimi HTML ve CSS'i tamamen aradan çıkarmaya adadım. Ağustos ayının ortasına kadar da kamu bilişim departmanındaki stajıma devam ediyorum.</p>
            </div>
        </div>  
    </section>
    <!-- PROJELER / PORTFOLYO EKRANI -->
    <section id="projects" class="portfolio-section">
        <h2 class="section-title">Neler Yaptım?</h2>
        <p class="section-subtitle">Geliştirdiğim bazı projeler ve çalışmalarım.</p>
        
        <div class="portfolio-grid">
            <!-- 1. Proje Kartı -->
            <div class="portfolio-card">
                <div class="portfolio-img-box">
                    <span>PHP & MySQL</span>
                </div>
                <div class="portfolio-info">
                    <h3>Kaseka Teknik</h3>
                    <p>Teknik servis süreçlerini uçtan uca yönetmek için tasarlayıp kodladığım web tabanlı takip yönetim sistemi.</p>
                    <a href="#" class="portfolio-link">Detayları İncele</a>
                </div>
            </div>

            <!-- 2. Proje Kartı -->
            <div class="portfolio-card">
                <div class="portfolio-img-box">
                    <span>HTML & CSS & JS</span>
                </div>
                <div class="portfolio-info">
                    <h3>Kişisel Web Portfolyosu</h3>
                    <p>Şu an incelemekte olduğunuz, baştan sona kendi yazdığım modern ve duyarlı (responsive) kişisel web sitem.</p>
                    <a href="#" class="portfolio-link">Detayları İncele</a>
                </div>
            </div>
        </div>
    </section>
        <!-- Hizmetler ve Şablonlar Bölümü -->
        <section id="services">
            <h2>Our Web Development Services</h2>
            <p>Select a template below to start your project.</p>

            <div class="template-grid">
                <!-- Şablon 1 -->
                <div class="template-card">
                    <h3>Corporate Business Site</h3>
                    <p>Starting from $500</p>
                    <button class="select-btn" data-template="Corporate">Select & Start</button>
                </div>

                <!-- Şablon 2 -->
                <div class="template-card">
                    <h3>E-Commerce Platform</h3>
                    <p>Starting from $850</p>
                    <button class="select-btn" data-template="E-Commerce">Select & Start</button>
                </div>
            </div>
        </section>
    </main>
    <!-- SİPARİŞ FORMU (MODAL PENCERESİ) -->
    <div id="orderModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>
            <h2>Start Your Project</h2>
            <p>Selected Service: <strong id="templateNameDisplay">None</strong></p>

            <form id="orderForm">
                <!-- Arka planda veritabanına gidecek olan gizli şablon verisi -->
                <input type="hidden" id="selectedTemplateInput" name="selected_template">
                
                <div class="form-group">
                    <label>Your Name</label>
                    <input type="text" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="customer_email" required>
                </div>
                
                <div class="form-group">
                    <label>Company / Project Name</label>
                    <input type="text" name="company_name" required>
                </div>
                
                <div class="form-group">
                    <label>Project Details & Vision</label>
                    <textarea name="project_details" rows="4" placeholder="Describe your web site needs..." required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Send Request</button>
            </form>
        </div>
    </div>

<?php 
// Alt kısmı sayfaya dahil et
require_once 'includes/footer.php'; 
?>