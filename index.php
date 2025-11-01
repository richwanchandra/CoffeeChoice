<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Coffee Shop Finder - Jakarta Barat</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="index.css">
</head>
<body>

<!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
      <a class="navbar-brand" href="#home">
        <i class="fas fa-coffee"></i> CoffeeChoice
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#home">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#kopi">Coffeeshop</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#analysisSection">Analisis</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <h1 class="display-4 mb-4">
        <i class="fas fa-coffee"></i> CoffeeChoice Jakarta Barat
      </h1>
      <p class="lead mb-4">Temukan coffee shop terbaik yang sesuai dengan preferensi Anda</p>
      <a href="#analysisSection" class="btn btn-light btn-lg">
        <i class="fas fa-chart-line"></i> Mulai Analisis
      </a>
    </div>
  </section>

<div class="container py-4">
  <h2 id="kopi" class="text-center mb-4">☕ Coffee Shop Terbaik di Jakarta Barat</h2>
  
  <!-- Coffee Shop List -->
  <div class="row" id="coffeeList"></div>

  <!-- Analysis Section -->
  <div id="analysisSection" class="analysis-section">
    <h3 class="text-center mb-4"><i class="fas fa-sliders-h"></i> Analisis Profile Matching</h3>
    <p class="text-muted text-center mb-4">Berikan penilaian untuk setiap kriteria dengan skala 1-5 (1 = Sangat Buruk, 5 = Sangat Baik)</p>
    
    <div class="row">
      <div class="col-md-8">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label><i class="fas fa-coffee text-primary"></i> Kualitas Kopi</label>
            <input type="range" class="form-range preference-input" id="kualitasKopi" min="1" max="5" value="3" oninput="updateValue('kualitasKopi')">
            <div class="d-flex justify-content-between">
              <small>Buruk (1)</small><small id="kualitasKopiValue">3</small><small>Excellent (5)</small>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label><i class="fas fa-dollar-sign text-success"></i> Harga</label>
            <input type="range" class="form-range preference-input" id="harga" min="1" max="5" value="3" oninput="updateValue('harga')">
            <div class="d-flex justify-content-between">
              <small>Mahal (1)</small><small id="hargaValue">3</small><small>Murah (5)</small>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label><i class="fas fa-couch text-info"></i> Suasana</label>
            <input type="range" class="form-range preference-input" id="suasana" min="1" max="5" value="3" oninput="updateValue('suasana')">
            <div class="d-flex justify-content-between">
              <small>Buruk (1)</small><small id="suasanaValue">3</small><small>Nyaman (5)</small>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label><i class="fas fa-user-friends text-warning"></i> Pelayanan</label>
            <input type="range" class="form-range preference-input" id="pelayanan" min="1" max="5" value="3" oninput="updateValue('pelayanan')">
            <div class="d-flex justify-content-between">
              <small>Buruk (1)</small><small id="pelayananValue">3</small><small>Excellent (5)</small>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label><i class="fas fa-map-marker-alt text-danger"></i> Lokasi</label>
            <input type="range" class="form-range preference-input" id="lokasi" min="1" max="5" value="3" oninput="updateValue('lokasi')">
            <div class="d-flex justify-content-between">
              <small>Jauh (1)</small><small id="lokasiValue">3</small><small>Strategis (5)</small>
            </div>
          </div>
        </div>
        <div class="text-center mt-4">
          <button class="btn btn-analyze btn-lg btn-primary" onclick="calculateResults()">
            <i class="fas fa-calculator"></i> Hitung Profile Matching
          </button>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3">
          <h5 class="text-center mb-3"><i class="fas fa-info-circle"></i> Metode Profile Matching</h5>
          <p><strong>Euclidean Distance</strong> digunakan untuk mengukur kedekatan antara preferensi user dengan profil coffee shop.</p>
          <div class="bg-light p-2 rounded"><code>d = √Σ(xi - yi)²</code></div>
          <p class="mb-0 small">Coffee shop dengan jarak terkecil adalah yang paling sesuai dengan preferensi Anda.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Results Section -->
  <div id="resultsSection" class="analysis-section" style="display:none;">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3><i class="fas fa-trophy"></i> Hasil Analisis Profile Matching</h3>
        <p class="text-muted">Ranking coffee shop berdasarkan preferensi Anda</p>
      </div>
      <button class="btn btn-secondary" onclick="goBack()">
        <i class="fas fa-arrow-left"></i> Ubah Preferensi
      </button>
    </div>
    <div class="row mb-4">
      <div class="col-md-6">
        <div class="card p-3">
          <h6><i class="fas fa-user"></i> Preferensi Anda</h6>
          <div id="userPreferences"></div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card p-3">
          <h6><i class="fas fa-chart-bar"></i> Metode Perhitungan</h6>
          <div class="bg-light p-2 rounded mb-2">
            <code>d = √[(x₁-y₁)² + (x₂-y₂)² + (x₃-y₃)² + (x₄-y₄)² + (x₅-y₅)²]</code>
          </div>
          <p class="small mb-0">Dimana x = preferensi user, y = nilai coffee shop</p>
        </div>
      </div>
    </div>
    <div id="rankingResults"></div>
    <div class="text-center mt-4">
      <button class="btn btn-outline-primary me-3" onclick="showHomePage()">
        <i class="fas fa-home"></i> Kembali ke Beranda
      </button>
      <button class="btn btn-visit" onclick="visitRecommended()">
        <i class="fas fa-map-marked-alt"></i> Kunjungi Rekomendasi Terbaik
      </button>
    </div>
  </div>
</div>

<script>
  // Ambil data coffee shop dari database
  const coffeeShops = <?php
    $result = $conn->query("SELECT * FROM coffeeshop");
    $shops = [];
    while ($row = $result->fetch_assoc()) {
      $shops[] = [
        "id" => (int)$row["id"],
        "name" => $row["name"],
        "address" => $row["address"],
        "mapUrl" => $row["mapurl"],
        "image" => $row["image"],
        "description" => $row["description"],
        "criteria" => [
          "kualitasKopi" => (int)$row["kualitaskopi"],
          "harga" => (int)$row["harga"],
          "suasana" => (int)$row["suasana"],
          "pelayanan" => (int)$row["pelayanan"],
          "lokasi" => (int)$row["lokasi"]
        ],
        "rating" => (float)$row["rating"]
      ];
    }
    echo json_encode($shops, JSON_UNESCAPED_UNICODE);
  ?>;

  // Render Coffee Shop ke halaman utama
  const listEl = document.getElementById("coffeeList");
  coffeeShops.forEach(shop => {
    const col = document.createElement("div");
    col.className = "col-md-4 mb-4";
    col.innerHTML = `
      <div class="card h-100 shadow-sm">
        <img src="${shop.image}" class="card-img-top" alt="${shop.name}">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">${shop.name}</h5>
          <p class="card-text">${shop.description}</p>
          <p class="mb-1"><i class="fa-solid fa-location-dot text-danger"></i> ${shop.address}</p>
          <p class="rating mb-2">⭐ ${shop.rating.toFixed(1)}</p>
          <a href="${shop.mapUrl}" target="_blank" class="btn btn-sm btn-primary mt-auto">
            Lihat di Maps
          </a>
        </div>
      </div>
    `;
    listEl.appendChild(col);
  });

  // Simpan preferensi user
  let userPreferences = { kualitasKopi: 3, harga: 3, suasana: 3, pelayanan: 3, lokasi: 3 };

  function updateValue(id) {
    const val = document.getElementById(id).value;
    document.getElementById(id+"Value").innerText = val;
    userPreferences[id] = parseInt(val);
  }

  // Hitung Euclidean Distance
  function calculateResults() {
    const results = [];
    coffeeShops.forEach(shop => {
      const distance = calculateEuclideanDistance(userPreferences, shop.criteria);
      results.push({ ...shop, distance: distance });
    });
    results.sort((a,b)=>a.distance-b.distance);
    document.getElementById('analysisSection').style.display = 'none';
    document.getElementById('resultsSection').style.display = 'block';
    displayResults(results);
    document.getElementById('resultsSection').scrollIntoView({behavior:'smooth'});
  }

  function calculateEuclideanDistance(userPref, shopCriteria) {
    const sumSquares = 
      Math.pow(userPref.kualitasKopi - shopCriteria.kualitasKopi, 2) +
      Math.pow(userPref.harga - shopCriteria.harga, 2) +
      Math.pow(userPref.suasana - shopCriteria.suasana, 2) +
      Math.pow(userPref.pelayanan - shopCriteria.pelayanan, 2) +
      Math.pow(userPref.lokasi - shopCriteria.lokasi, 2);
    return Math.sqrt(sumSquares);
  }

  // Tampilkan hasil ranking
  function displayResults(results) {
    document.getElementById('userPreferences').innerHTML = `
      <div><strong>Kualitas Kopi:</strong> ${userPreferences.kualitasKopi}</div>
      <div><strong>Harga:</strong> ${userPreferences.harga}</div>
      <div><strong>Suasana:</strong> ${userPreferences.suasana}</div>
      <div><strong>Pelayanan:</strong> ${userPreferences.pelayanan}</div>
      <div><strong>Lokasi:</strong> ${userPreferences.lokasi}</div>
    `;
    let html="";
    results.forEach((r,i)=>{
      html += `
        <div class="result-card">
          <div class="row align-items-center">
            <div class="col-md-1"><div class="rank-badge">${i+1}</div></div>
            <div class="col-md-3"><h5>${r.name}</h5><small>${r.address}</small></div>
            <div class="col-md-3"><div><strong>Distance:</strong> ${r.distance.toFixed(3)}</div><div>⭐ ${r.rating}</div></div>
            <div class="col-md-3"><strong>Kriteria Terbaik:</strong> ${getBestCriteria(r.criteria)}</div>
            <div class="col-md-2"><button class="btn btn-visit btn-sm w-100" onclick="visitShop(${r.id})">Kunjungi</button></div>
          </div>
        </div>`;
    });
    document.getElementById('rankingResults').innerHTML=html;
  }

  function getBestCriteria(criteria) {
    const names = { kualitasKopi:"Kualitas Kopi", harga:"Harga", suasana:"Suasana", pelayanan:"Pelayanan", lokasi:"Lokasi" };
    let max=0, best="";
    for(const k in criteria){ if(criteria[k]>max){max=criteria[k]; best=names[k];} }
    return best+" ("+max+"/5)";
  }

  // Navigasi
  function goBack(){ document.getElementById('resultsSection').style.display='none'; document.getElementById('analysisSection').style.display='block'; }
  function showHomePage(){ document.getElementById('resultsSection').style.display='none'; document.getElementById('analysisSection').style.display='block'; window.scrollTo({top:0,behavior:'smooth'}); }
  function visitShop(id){ const shop=coffeeShops.find(s=>s.id===id); if(shop) window.open(shop.mapUrl,'_blank'); }
  function visitRecommended(){ visitShop(coffeeShops[0].id); }
</script>

</body>
</html>
