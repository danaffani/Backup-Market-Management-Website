<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map Pasar</title>

    <style>
        #peta {
            height: 680px;
        }

        .legend {
            background: white;
            line-height: 1.5em;
            padding: 10px;
            margin: 10px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
        }

        .legend h4 {
            margin: 0 0 5px;
            color: #777;
        }

        .legend .item {
            display: flex;
            align-items: center;
        }

        .legend .item img {
            width: 20px;
            height: 30px;
            margin-right: 8px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .legend .item {
            cursor: pointer;
        }

        .leaflet-tooltip {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #666;
            border-radius: 3px;
            color: #222;
            white-space: nowrap;
            font-size: 11px;
            padding: 2px 5px;
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 30px;
            border: none;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .close:hover,
        .close:focus {
            color: #333;
            text-decoration: none;
            cursor: pointer;
        }

        .modal h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        #pasarList, #tenantList {
            list-style-type: none;
            padding: 0;
            max-height: 400px;
            overflow-y: auto;
        }

        #pasarList li, #tenantList li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        #pasarList li:hover, #tenantList li:hover {
            background-color: #f5f5f5;
        }

        #pasarList li img, #tenantList li img {
            width: 24px;
            height: 24px;
            margin-right: 15px;
            object-fit: contain;
        }

        .modal-content {
            /* ... (previous modal-content styles remain the same) ... */
        }

        .search-container {
            margin-bottom: 15px;
        }

        .search-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .no-results {
            padding: 10px;
            color: #666;
            font-style: italic;
        }
    </style>

    <!-- CSS Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A==" crossorigin="" />

    <!-- Leaflet.js -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js" integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA==" crossorigin=""></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.4.1/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
    <!-- Leaflet Geosearch -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-geosearch@3.0.0/dist/geosearch.css">
    <script src="https://unpkg.com/leaflet-geosearch@3.1.0/dist/geosearch.umd.js"></script>
</head>

<body>
    <div id="peta"></div>

    <div id="pasarModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Pasar Locations</h2>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search locations...">
            </div>
            <ul id="pasarList"></ul>
        </div>
    </div>

    <div id="tenantModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Tenant Locations</h2>
            <div class="search-container">
                <input type="text" class="search-input" placeholder="Search locations...">
            </div>
            <ul id="tenantList"></ul>
        </div>
    </div>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const providerOSM = new GeoSearch.OpenStreetMapProvider();

            var Map = L.map('peta', {
                fullscreenControl: true,
                minZoom: 2
            }).setView([-2.5489, 118.0149], 5);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(Map);

            function createIconMarker() {
                return L.icon({
                    iconUrl: `https://static-00.iconduck.com/assets.00/map-marker-icon-342x512-gd1hf1rz.png`,
                    iconSize: [21, 37],
                    iconAnchor: [10, 30],
                    popupAnchor: [-10, -30]
                });
            }

            function createPasarMarker() {
                return L.icon({
                    iconUrl: `https://www.svgrepo.com/show/302636/map-marker.svg`,
                    iconSize: [30, 50], // Increased size
                    iconAnchor: [15, 40], // Adjusted anchor to keep icon centered
                    popupAnchor: [-10, -30]
                });
            }

            var tenantMarkers = [];
            var pasarMarkers = [];

            @foreach ($markers as $marker)
                var tenantIcon = createIconMarker();
                var tenantMarker = L.marker([{{ $marker['latitude_tenant'] }}, {{ $marker['longitude_tenant'] }}], {
                    icon: tenantIcon
                }).addTo(Map);

                tenantMarker.bindTooltip("{{ $marker['annotation_tenant'] }}", {
                    permanent: true, 
                    direction: 'top',
                    offset: L.point(0, -30)
                });
                tenantMarkers.push(tenantMarker);
            @endforeach

            @foreach ($pasarMarkers as $marker)
                var pasarIcon = createPasarMarker();
                var pasarMarker = L.marker([{{ $marker['latitude_pasar'] }}, {{ $marker['longitude_pasar'] }}], {
                    icon: pasarIcon
                }).addTo(Map);

                pasarMarker.bindTooltip("{{ $marker['annotation_pasar'] }}", {
                    permanent: true, 
                    direction: 'top',
                    offset: L.point(0, -40)
                });
                pasarMarkers.push(pasarMarker);
            @endforeach
            const search = new GeoSearch.GeoSearchControl({
                provider: providerOSM,
                style: 'icon',
                searchLabel: 'Search Location',
            });
            Map.addControl(search);

            var popup = L.popup();

            Map.on('contextmenu', (e) => {
                popup
                    .setLatLng(e.latlng)
                    .setContent("You clicked the map at " + e.latlng.toString())
                    .openOn(Map);
            });

            // Add custom legend
            var legend = L.control({ position: 'topright' });

                     // Modify the legend creation
                     legend.onAdd = function(map) {
                var div = L.DomUtil.create('div', 'legend');
                div.innerHTML = '<h4>Legends</h4>' +
                    '<div class="item" id="tenantLegend"><img src="https://static-00.iconduck.com/assets.00/map-marker-icon-342x512-gd1hf1rz.png" alt="Marker icon"> Tenant Locations</div>' +
                    '<div class="item" id="pasarLegend"><img src="https://www.svgrepo.com/show/302636/map-marker.svg" alt="Pasar icon"> Pasar Locations</div>';
                return div;
            };

            legend.addTo(Map);

            // Add event listeners for legend items
            document.getElementById('tenantLegend').addEventListener('click', function() {
                showModal('tenantModal', @json($markers));
            });

            document.getElementById('pasarLegend').addEventListener('click', function() {
                showModal('pasarModal', @json($pasarMarkers));
            });

            function showModal(modalId, data) {
                var modal = document.getElementById(modalId);
                var list = modal.querySelector('ul');
                var searchInput = modal.querySelector('.search-input');
                
                function renderList(items) {
                    list.innerHTML = '';
                    if (items.length === 0) {
                        list.innerHTML = '<li class="no-results">No matching locations found</li>';
                        return;
                    }
                    items.forEach(function(item) {
                        var li = document.createElement('li');
                        var annotation = modalId === 'tenantModal' ? item.annotation_tenant : item.annotation_pasar;
                        li.innerHTML = `<img src="${modalId === 'tenantModal' ? 'https://static-00.iconduck.com/assets.00/map-marker-icon-342x512-gd1hf1rz.png' : 'https://www.svgrepo.com/show/302636/map-marker.svg'}" alt="Location icon"> ${annotation}`;
                        li.style.cursor = 'pointer';
                        li.onclick = function() {
                            zoomToLocation(item, modalId);
                        };
                        list.appendChild(li);
                    });
                }

                renderList(data);

                searchInput.value = ''; // Clear previous search
                searchInput.oninput = function() {
                    var searchTerm = this.value.toLowerCase();
                    var filteredData = data.filter(function(item) {
                        var annotation = modalId === 'tenantModal' ? item.annotation_tenant : item.annotation_pasar;
                        return annotation.toLowerCase().includes(searchTerm);
                    });
                    renderList(filteredData);
                };

                modal.style.display = "block";
            }

            function zoomToLocation(item, modalId) {
                var lat, lng;
                if (modalId === 'tenantModal') {
                    lat = item.latitude_tenant;
                    lng = item.longitude_tenant;
                } else {
                    lat = item.latitude_pasar;
                    lng = item.longitude_pasar;
                }
                
                Map.setView([lat, lng], 18);  // Zoom level set to 18, adjust as needed
                
                // Close the modal
                document.getElementById(modalId).style.display = "none";
            }

            function findMarker(lat, lng) {
                var foundMarker = null;
                Map.eachLayer(function(layer) {
                    if (layer instanceof L.Marker) {
                        var markerLatLng = layer.getLatLng();
                        if (markerLatLng.lat === lat && markerLatLng.lng === lng) {
                            foundMarker = layer;
                        }
                    }
                });
                return foundMarker;
            }

            // Close modal when clicking on <span> (x)
            document.querySelectorAll('.close').forEach(function(closeBtn) {
                closeBtn.onclick = function() {
                    this.closest('.modal').style.display = "none";
                }
            });

            // Map.on('zoomend', function() {
            //     var currentZoom = Map.getZoom();
            //     var showLabels = currentZoom > 10;  // Adjust this threshold as needed

            //     tenantMarkers.concat(pasarMarkers).forEach(function(marker) {
            //         if (showLabels) {
            //             marker.openTooltip();
            //         } else {
            //             marker.closeTooltip();
            //         }
            //     });
            // });

            // Close modal when clicking outside of it
            window.onclick = function(event) {
                if (event.target.className === 'modal') {
                    event.target.style.display = "none";
                }
            }
            
            @if ($admin)
                // Zoom in to city
                providerOSM.search({ query: '{{ $location }}' }).then((result) => {
                    if (result && result.length > 0) {
                        const { x, y } = result[0];
                        Map.setView([y, x], 13); 
                    } else {
                        console.error('Location not found: {{ $location }}');
                    }
                }).catch((error) => {
                    console.error('Error occurred while searching:', error);
                });
            @endif 
        });
    </script>
</body>

</html>
