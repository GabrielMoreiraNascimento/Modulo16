<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Lisboa</title>

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        #map {
            height: 100%;
            width: 100%;
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-800">

<!-- HEADER -->
<header class="bg-white/80 backdrop-blur-md shadow-sm fixed w-full top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex justify-between items-center">
        <h1 class="text-xl font-bold text-green-700">
            E-Lixo Zero <span class="text-gray-800">Lisboa</span>
        </h1>

        <a href="index.php" 
           class="text-sm font-medium text-gray-600 hover:text-green-700 transition">
            ← Voltar ao início
        </a>
    </div>
</header>

<!-- CONTEÚDO -->
<div class="pt-20 px-4">

    <!-- SEARCH -->
    <div class="max-w-4xl mx-auto mb-4">
        <div class="bg-white shadow-md rounded-xl flex items-center overflow-hidden">
            
            <input 
                type="text" 
                id="search" 
                placeholder="Pesquisar localização em Lisboa..." 
                class="w-full px-4 py-3 outline-none"
            >

            <button onclick="searchLocation()" 
                class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 transition">
                🔍
            </button>
        </div>
    </div>

    <!-- MAPA -->
    <div class="max-w-7xl mx-auto">
        <div class="h-[75vh] rounded-2xl overflow-hidden shadow-lg border">
            <div id="map"></div>
        </div>
    </div>

</div>

<script>
    var map = L.map('map').setView([38.72, -9.13], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var pontosCluster = L.markerClusterGroup();
    map.addLayer(pontosCluster);

    var icon = L.icon({
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41]
    });

    fetch('get_pontos.php')
    .then(res => res.json())
    .then(dados => {
        dados.forEach(ponto => {
            let lat = parseFloat(ponto.latitude);
            let lng = parseFloat(ponto.longitude);

            if (!lat || !lng) return;

            L.marker([lat, lng], { icon: icon })
                .bindPopup(`
                    <div class="text-sm">
                        <b>${ponto.tprs_desc || 'Local'}</b><br>
                        ${ponto.freguesia || ''}<br>
                        ${ponto.rua || ''}
                    </div>
                `)
                .addTo(pontosCluster);
        });
    });

    var markerPesquisa;

    function searchLocation() {
        var query = document.getElementById("search").value;

        if (!query) return alert("Digite um local");

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${query}`)
        .then(res => res.json())
        .then(data => {

            if (data.length === 0) {
                alert("Local não encontrado");
                return;
            }

            let lat = data[0].lat;
            let lon = data[0].lon;

            map.setView([lat, lon], 14);

            if (markerPesquisa) {
                map.removeLayer(markerPesquisa);
            }

            markerPesquisa = L.marker([lat, lon])
                .addTo(map)
                .bindPopup(`<b>${query}</b>`)
                .openPopup();
        });
    }
</script>

</body>
</html>