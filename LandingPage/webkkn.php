<?php include "dashboard/koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TK PKK Gedongkiwo - Profil</title>
  <meta name="description" content="Profil TK PKK Gedongkiwo: tempat belajar dan bermain anak penuh kasih sayang.">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <!-- Header / Navbar -->
  <header class="header">
    <div class="nav container">
        
      <a class="brand" href="#beranda" aria-label="TK PKK Gedongkiwo">
  
        <span> <img src="foto/LogoTK.png" alt="Logo TK PKK Gedongkiwo" style="width: 40px; height: 40px;"></span>
        <span>TK PKK Gedongkiwo</span>
      </a>

      <label class="hamburger" for="nav-toggle" aria-label="Buka menu">
        <span ></span><span></span><span></span>
      </label>
      <input type="checkbox" id="nav-toggle" aria-hidden="true">

      <nav class="nav-links" aria-label="Navigasi utama">
        <a href="#berita">Beranda</a>
        <a href="#tentang">Tentang Kami</a>
        <a href="#program">Program & Kegiatan</a>
        <a href="#media">Video & Media</a>
        <a href="#pendaftaran">Syarat Pendaftaran</a>
        <a href="#kontak">Kontak</a>
      </nav>
    </div>
  </header>


  <!-- Berita & Artikel Terbaru -->
  <section id="berita" class="news-section">
    <div class="container">
      <div class="section-head" style="text-align: center; margin-bottom: 32px;">
        <span class="eyebrow">Berita & Artikel</span>
        <h2 class="title">Informasi Terbaru</h2>
        <p class="lead">Berita dan artikel terbaru seputar kegiatan TK PKK Gedongkiwo</p>
      </div>
      
      <div class="news-slider-container">
        <button class="slider-nav prev" aria-label="Berita sebelumnya">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M15 18l-6-6 6-6"/>
          </svg>
        </button>
        
        <div class="news-slider">
          <!-- Berita 1 -->

            <?php
              $berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal DESC LIMIT 5");
              while ($row = mysqli_fetch_assoc($berita)) :
            ?>
          <article class="news-card">
            <div class="news-image">           
                <?php if (!empty($row['gambar'])): ?>
                    <img src="dashboard/uploads/<?= $row['gambar']; ?>" alt="<?= htmlspecialchars($row['judul']); ?>">
                <?php endif; ?>
            </div>
            <div class="news-content">
              <div class="news-meta">
                <span class="news-date"><?= date('d F Y', strtotime($row['tanggal'])); ?></span>
                <span class="news-category">Berita</span>
              </div>
              <h3 class="news-title"><?= htmlspecialchars($row['judul']); ?></h3>
              <p class="news-excerpt"><?= substr(strip_tags($row['isi']), 0, 100); ?>...</p>
              <a href="detail_berita.php?id=<?= $row['id']; ?>" class="news-link">Baca Selengkapnya →</a>

            </div>
          </article>
          <?php endwhile; ?>
        </div>
        <button class="slider-nav next" aria-label="Berita selanjutnya">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M9 18l6-6-6-6"/>
          </svg>
        </button>
      </div>
      
      <div class="slider-dots">
        <span class="dot active" data-slide="0"></span>
        <span class="dot" data-slide="1"></span>
        <span class="dot" data-slide="2"></span>
        <span class="dot" data-slide="3"></span>
        <span class="dot" data-slide="4"></span>
      </div>
      
      <div class="news-cta" style="text-align: center; margin-top: 32px;">
        <a href="semua_berita.php" class="btn" style="background-color: #007bff; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; display: inline-block; font-weight: 600;">
          Lihat Semua Berita
        </a>
      </div>
    </div>
  </section>

  <!-- Tentang Kami -->
  <section id="tentang">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Tentang Kami</span>
        <h2 class="title">Latar Belakang, Visi & Misi, dan Struktur</h2>
        <p class="lead">TK PKK Gedongkiwo berdiri untuk memberikan pengalaman belajar awal yang hangat, menyenangkan, dan bermakna bagi anak usia dini.</p>
      </div>

      <div class="grid-3">
        <article class="card">
          <h4>Latar Belakang</h4>
          <p class="muted">Pendidikan Taman Kanak-Kanak (TK) merupakan jenjang pendidikan formal pertama setelah pendidikan keluarga. Lembaga ini berperan sebagai jembatan antara lingkungan rumah, sekitar, dan masyarakat luas. Peningkatan mutu pendidikan di TK terkait erat dengan kualitas proses pembelajaran yang terintegrasi, berkesinambungan, serta ditunjang oleh sumber daya manusia, sarana, dan prasarana yang memadai. TK PKK Gedongkiwo berdiri pada tahun 1957 atas prakarsa pengurus RK Gedongkiwo, berlokasi di tanah hibah Bapak Pujo Sucipto.</p>
        </article>
        <article class="card">
          <h4>Visi</h4>
          <p class="muted">Terwujudnya Peserta Didik yang Cerdas, Kreatif dan Berakhlak Mulia</p>
        </article>
        <article class="card">
          <h4>Misi</h4>
          <ul class="muted">
            <li>Menanamkan rasa cinta pada lingkungan dan bangsa Indonesia</li>
            <li>Mengembangkan intelektual agar menjadi anak pintar, bijak dan tangkas</li>
            <li>Melatih anak dalam kesehariannya terbiasa dalam berbicara, bersikap dan berperilaku baik</li>
            <li>Mengarahkan anak agar memiliki daya cipta dan penuh inisiatif</li>
          </ul>
        </article>
      </div>

      <div class="section-head" style="margin-top: 24px;">
        <h3 class="title" style="font-size: 1.3rem;">Guru & Staf</h3>
        <p class="muted">Tim pendidik penuh kasih dan kompeten.</p>
      </div>

      <div class="grid-4">
        <?php
        $result = mysqli_query($koneksi, "SELECT * FROM guru_staf ORDER BY id ASC");
        while ($row = mysqli_fetch_assoc($result)) :
        ?>
          <div class="card">
         

            <img src="dashboard/uploads/<?= htmlspecialchars($row['foto']); ?>" 
     alt="<?= htmlspecialchars($row['nama_lengkap']); ?>" 
     style="width:100%; height:200px; object-fit:contain; border-radius:8px; background:#f5f5f5;">

            <h4><?= htmlspecialchars($row['nama_lengkap']); ?></h4>
            <div class="muted"><?= htmlspecialchars($row['jabatan']); ?></div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </section>

  <!-- Program & Kegiatan -->
  <section id="program">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Program & Kegiatan</span>
        <h2 class="title">Program TK PKK Gedongkiwo</h2>
        <p class="lead">Program TK PKK Gedongkiwo mengacu pada Permendikbudristek Nomor 12 Tahun 2024 Tentang Kurikulum Pada Pendidikan Anak Usia Dini.</p>
      </div>

      <div class="grid-3">
        <div class="card">
          <h4>Pembelajaran Intrakurikuler</h4>
          <p class="muted">Pembelajaran intrakurikuler merupakan kegiatan pembelajaran yang dilakukan secara terstruktur dan sistematis dalam suatu pendidikan untuk mencapai tujuan pembelajaran yang telah ditentukan sebelumnya. 
            

        </div>
        <div class="card">
          <h4>Kekhasan</h4>
          <p class="muted">Kekhasan merupakan program Pendidikan Lingkungan Hidup yang Berkelanjutan dengan Pemahaman Kontekstual.</p>
        </div>
        <div class="card">
          <h4>Ekstrakurikuler</h4>
          <p class="muted">Ekstrakurkuler merupakan kegiatan yang bertujuan untuk memberikan wadah bagi peserta didik untuk mengembangkan dan mengekspresikan diri sesuai dengan kebutuhan, bakat, dan minta setiap peserta didik.</p>
          
        </div>
      </div>
      <div class="section-head" style="margin-top: 24px;">
        <h3 class="title" style="font-size: 1.3rem;">Ekstrakurikuler</h3>
        <p class="muted">Kegiatan pengembangan minat dan bakat anak.</p>
      </div>
      <div class="grid-3">
        <div class="card">
          <img src="foto/melukis.jpg" alt="Ekstrakurikuler Melukis" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Melukis</h4>
          <p class="muted">Menstimulasi imajinasi, komposisi warna, dan ekspresi visual anak.</p>
        </div>
        <div class="card">
          <img src="foto/Menari.jpg" alt="Ekstrakurikuler Menari" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Menari</h4>
          <p class="muted">Membekali peserta didik untuk memiliki kreatifitas, mengolah rasa dalam sebuah Gerakan yang indah. Menjaga warisan leluhur, bergotong royong menghasilkan Gerakan yang
            seirama.</p>
        </div>
        <div class="card">
          <img src="foto/bahasa inggris.jpg" alt="Ekstrakurikuler Bahasa Inggris" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Bahasa Inggris</h4>
          <p class="muted">Mebangun fondasi komunikasi global dan menstimulasi kecintaan anak terhadap Bahasa Inggris melalui pengalaman belajar yang penuh kegembiraan..</p>
        </div>
        <div class="card">
          <img src="foto/DrumBand.jpg" alt="Ekstrakurikuler Drumband" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Drumband</h4>
          <p class="muted">Untuk mengoptimalkan tumbuh kembang anak secara holistik, melalui paduan harmonis antara gerak, nada, dan interaksi sosial.</p>
        </div>
        <div class="card">
          <img src="foto/doa_islam.jpg" alt="Tambahan Pelajaran Agama Islam" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Tambahan Pelajaran Agama Islam</h4>
          <p class="muted">Penguatan akhlak, doa harian, dan pembiasaan nilai-nilai Islami.</p>
        </div>
        <div class="card">
          <img src="foto/doa_katolik.jpg" alt="Tambahan Pelajaran Agama Katolik" style="width:100%; height:140px; object-fit:cover; border-radius:8px;">
          <h4>Tambahan Pelajaran Agama Katolik</h4>
          <p class="muted">Penanaman nilai kasih, doa, dan kebiasaan baik dalam keseharian.</p>
        </div>
      </div>  
    </div>
  </section>

  <!-- Media Sosial & Video -->
  <section id="media">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Media Sosial & Video</span>
        <h2 class="title">Channel YouTube & Video Kegiatan</h2>
        <p class="lead">Tonton video kegiatan anak-anak dan kunjungi channel YouTube resmi TK PKK Gedongkiwo.</p>
      </div>

      <div class="grid-2" style="align-items:start;">
        <div class="card">
          <h4>Channel YouTube Resmi</h4>
          <p class="muted">Kunjungi channel YouTube resmi TK PKK Gedongkiwo untuk melihat video kegiatan, pembelajaran, dan dokumentasi kegiatan anak-anak.</p>
          <div style="margin: 20px 0;">
            <a href="https://www.youtube.com/@checiliasusirinahastutiwar7299" target="_blank" rel="noopener" class="btn" style="background-color: #ff0000; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; display: inline-block; font-weight: 600;">
              <span style="margin-right: 8px;">▶</span>
              Kunjungi Channel YouTube
            </a>
          </div>
          <p class="muted" style="font-size: 0.9rem;">Channel ini berisi video kegiatan belajar, bermain, dan dokumentasi kegiatan TK PKK Gedongkiwo.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Pendaftaran -->
  <section id="pendaftaran">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Pendaftaran</span>
        <h2 class="title">Syarat & Formulir Online</h2>
        <p class="lead">Silakan lengkapi syarat berikut dan isi formulir pendaftaran. Kami akan menghubungi Anda segera.</p>
      </div>

      <div class="grid-3" style="align-items:start;">
        <div class="card">
          <h4>Syarat Pendaftaran</h4>
          <ul class="checklist">
            <li>Usia anak 3–6 tahun.</li>
            <li>Fotokopi Akta Kelahiran.</li>
            <li>Fotokopi Kartu Keluarga.</li>
            <li>Fotokopi KMS (Bagi yang memiliki).</li>
            <li>Pas foto anak 3x4 (2 lembar).</li>
            <li>Mengisi formulir pendaftaran.</li>
          </ul>
        </div>
       
      </div>
    </div>
  </section>

  <!-- Kontak Kami -->
  <section id="kontak">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Kontak Kami</span>
        <h2 class="title">Hubungi TK PKK Gedongkiwo</h2>
        <p class="lead">Kami siap membantu Anda mendapatkan informasi pendaftaran dan program.</p>
      </div>

      <div class="grid-3" style="align-items:start;">
       <div class="card">
  <?php 
      $query = "SELECT * FROM kontak ORDER BY id DESC LIMIT 1";
      $result = mysqli_query($koneksi, $query);
      $kontak = mysqli_fetch_assoc($result);
  ?>
  <?php if ($kontak): ?>
      <h4>Alamat</h4>
      <p class="muted"><?= nl2br($kontak['alamat']); ?></p>

      <h4>Telepon/WA</h4>
      <p>
        <?php 
          $teleponList = explode("\n", $kontak['telepon']); // pisahkan per baris
          foreach ($teleponList as $no) {
              $no = trim($no);
              if (!empty($no)) {
                  // Hapus semua karakter selain angka (supaya cocok dengan format wa.me)
                  $no_wa = preg_replace('/[^0-9]/', '', $no);
                  echo "<a href='https://wa.me/$no_wa' target='_blank' rel='noopener' class='muted'>$no</a><br>";
              }
          }
        ?>
      </p>

      <h4>Email</h4>
      <p><a href="mailto:<?= $kontak['email']; ?>" class="muted"><?= $kontak['email']; ?></a></p>
  <?php else: ?>
      <p>Kontak belum tersedia.</p>
  <?php endif; ?>
</div>

        <div class="card full" style="grid-column: span 2; padding:0; overflow:hidden;">
          <iframe title="Lokasi TK PKK Gedongkiwo" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.347987328781!2d110.35018071513524!3d-7.8146952064767545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a57bec3683475%3A0x9585b31b515af746!2sTK%20PKK%20GEDONGKIWO!5e0!3m2!1sen!2sid!4v1693428400000!5m2!1sen!2sid" width="100%" height="340" style="border:0; display:block;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="container" style="display:flex; justify-content:space-between; gap: 12px; flex-wrap: wrap;">
      <div>© <span id="year"></span> Hak Cipta Milik TK PKK Gedongkiwo 22523016</div>
     
    </div>
  </footer>

  <script>
    // Isi tahun berjalan di footer (opsional, tanpa dependensi)
    document.getElementById('year').textContent = new Date().getFullYear();
    // Tutup menu mobile saat link navbar diklik
    const navToggle = document.getElementById('nav-toggle');
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(function(link) {
      link.addEventListener('click', function() {
        if (navToggle && navToggle.checked) {
          navToggle.checked = false;
        }
      });
    });
    
    // News Slider Functionality
    document.addEventListener('DOMContentLoaded', function() {
      const slider = document.querySelector('.news-slider');
      const prevBtn = document.querySelector('.slider-nav.prev');
      const nextBtn = document.querySelector('.slider-nav.next');
      const dots = document.querySelectorAll('.dot');
      
      if (!slider) return;
      
      let currentSlide = 0;
      const slideWidth = 374; // 350px card + 24px gap
      const maxSlides = dots.length;
      
      // Update navigation buttons
      function updateNavButtons() {
        prevBtn.disabled = currentSlide === 0;
        nextBtn.disabled = currentSlide >= maxSlides - 3; // Show 3 cards at once
      }
      
      // Update dots
      function updateDots() {
        dots.forEach((dot, index) => {
          dot.classList.toggle('active', index === currentSlide);
        });
      }
      
      // Scroll to slide
      function scrollToSlide(slideIndex) {
        currentSlide = slideIndex;
        const scrollPosition = slideIndex * slideWidth;
        slider.scrollTo({
          left: scrollPosition,
          behavior: 'smooth'
        });
        updateNavButtons();
        updateDots();
      }
      
      // Event listeners
      prevBtn.addEventListener('click', () => {
        if (currentSlide > 0) {
          scrollToSlide(currentSlide - 1);
        }
      });
      
      nextBtn.addEventListener('click', () => {
        if (currentSlide < maxSlides - 3) {
          scrollToSlide(currentSlide + 1);
        }
      });
      
      // Dot navigation
      dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
          scrollToSlide(index);
        });
      });
      
      // Touch/swipe support for mobile
      let startX = 0;
      let endX = 0;
      
      slider.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
      });
      
      slider.addEventListener('touchend', (e) => {
        endX = e.changedTouches[0].clientX;
        const diff = startX - endX;
        
        if (Math.abs(diff) > 50) { // Minimum swipe distance
          if (diff > 0 && currentSlide < maxSlides - 3) {
            // Swipe left - next
            scrollToSlide(currentSlide + 1);
          } else if (diff < 0 && currentSlide > 0) {
            // Swipe right - prev
            scrollToSlide(currentSlide - 1);
          }
        }
      });
      
      // Initialize
      updateNavButtons();
      updateDots();
      
      // Auto-scroll detection
      slider.addEventListener('scroll', () => {
        const scrollLeft = slider.scrollLeft;
        currentSlide = Math.round(scrollLeft / slideWidth);
        updateNavButtons();
        updateDots();
      });
    });

    // Render Galeri dari API (siap disambungkan ke database)
    document.addEventListener('DOMContentLoaded', function() {
      const galleryContainer = document.getElementById('landing-gallery');
      if (!galleryContainer) return;

      // Sesuaikan base URL API dengan backend Anda
      const API_BASE_URL = '/api';

      function getKategoriText(k) {
        const map = {
          'kegiatan-belajar': 'Kegiatan Belajar',
          'kegiatan-bermain': 'Kegiatan Bermain',
          'kegiatan-seni': 'Kegiatan Seni',
          'kegiatan-olahraga': 'Kegiatan Olahraga',
          'acara-khusus': 'Acara Khusus',
          'ekstrakurikuler': 'Ekstrakurikuler',
          'lainnya': 'Lainnya'
        };
        return map[k] || k || 'Galeri';
      }

      function createItem(foto) {
        const wrapper = document.createElement('div');
        wrapper.className = 'gallery-item';

        const img = document.createElement('img');
        const title = foto.title || foto.judul || 'Foto Galeri';
        const imgUrl = foto.imageUrl || foto.image_url || `https://via.placeholder.com/600x400/90e0ef/1b4965?text=${encodeURIComponent(title)}`;
        img.src = imgUrl;
        img.alt = title;

        const cap = document.createElement('div');
        cap.className = 'gallery-caption';

        const h4 = document.createElement('h4');
        h4.textContent = title || 'Tanpa Judul';

        const p = document.createElement('p');
        p.textContent = foto.caption || foto.deskripsi || '';

        const meta = document.createElement('div');
        meta.className = 'gallery-meta';

        const cat = document.createElement('span');
        cat.className = 'gallery-badge';
        cat.textContent = getKategoriText(foto.category || foto.kategori);
        meta.appendChild(cat);

        const tanggalVal = foto.date || foto.tanggal;
        if (tanggalVal) {
          const tgl = document.createElement('span');
          tgl.className = 'gallery-chip';
          try {
            tgl.textContent = new Date(tanggalVal).toLocaleDateString('id-ID');
          } catch(e) { tgl.textContent = tanggalVal; }
          meta.appendChild(tgl);
        }

        const lokasiVal = foto.location || foto.lokasi;
        if (lokasiVal) {
          const loc = document.createElement('span');
          loc.className = 'gallery-chip';
          loc.textContent = `📍 ${lokasiVal}`;
          meta.appendChild(loc);
        }

        cap.appendChild(h4);
        if (p.textContent) cap.appendChild(p);
        cap.appendChild(meta);

        if (foto.tags) {
          const tagsWrap = document.createElement('div');
          tagsWrap.className = 'gallery-tags';
          foto.tags.toString().split(',').forEach(tag => {
            const s = document.createElement('span');
            s.className = 'tag';
            s.textContent = tag.trim();
            if (s.textContent) tagsWrap.appendChild(s);
          });
          if (tagsWrap.children.length) cap.appendChild(tagsWrap);
        }

        wrapper.appendChild(img);
        wrapper.appendChild(cap);
        return wrapper;
      }

      galleryContainer.innerHTML = '<div class="muted">Memuat galeri...</div>';
      fetch(`${API_BASE_URL}/gallery`, { headers: { 'Accept': 'application/json' } })
        .then(res => res.ok ? res.json() : Promise.reject())
        .then(data => {
          const items = Array.isArray(data) ? data : [];
          if (!items.length) {
            galleryContainer.innerHTML = '<div class="muted">Belum ada foto di galeri.</div>';
            return;
          }
          galleryContainer.innerHTML = '';
          items.forEach(f => galleryContainer.appendChild(createItem(f)));
        })
        .catch(() => {
          galleryContainer.innerHTML = '<div class="muted">Gagal memuat galeri. Pastikan API tersedia.</div>';
        });
    });
  </script>
</body>
</html>
