(function () {
  'use strict';

  var cfg = window.SK_CHECKOUT || {};
  var mapEl = document.getElementById('deliveryMap');
  if (!mapEl || typeof L === 'undefined') return;

  var latInput = document.getElementById('latitude');
  var lngInput = document.getElementById('longitude');
  var addressInput = document.getElementById('shippingAddress');
  var useBtn = document.getElementById('useMyLocation');
  var form = document.getElementById('checkoutForm');

  var startLat = cfg.oldLat != null ? cfg.oldLat : cfg.defaultLat;
  var startLng = cfg.oldLng != null ? cfg.oldLng : cfg.defaultLng;

  var map = L.map(mapEl, { scrollWheelZoom: true }).setView([startLat, startLng], 14);

  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors',
  }).addTo(map);

  var marker = L.marker([startLat, startLng], { draggable: true }).addTo(map);

  function setCoords(lat, lng) {
    latInput.value = Number(lat).toFixed(7);
    lngInput.value = Number(lng).toFixed(7);
  }

  function reverseGeocode(lat, lng) {
    if (!addressInput || addressInput.value.trim() !== '') return;

    fetch(
      'https://nominatim.openstreetmap.org/reverse?format=json&lat=' +
        lat +
        '&lon=' +
        lng +
        '&zoom=18&addressdetails=1',
      { headers: { Accept: 'application/json' } }
    )
      .then(function (r) {
        return r.json();
      })
      .then(function (data) {
        if (data && data.display_name && !addressInput.value.trim()) {
          addressInput.value = data.display_name;
        }
      })
      .catch(function () {});
  }

  function onLocationPick(lat, lng, zoom) {
    marker.setLatLng([lat, lng]);
    if (zoom) map.setView([lat, lng], zoom);
    setCoords(lat, lng);
    reverseGeocode(lat, lng);
  }

  if (cfg.oldLat != null && cfg.oldLng != null) {
    setCoords(cfg.oldLat, cfg.oldLng);
  }

  marker.on('dragend', function () {
    var pos = marker.getLatLng();
    onLocationPick(pos.lat, pos.lng, false);
  });

  map.on('click', function (e) {
    onLocationPick(e.latlng.lat, e.latlng.lng, false);
  });

  if (useBtn) {
    useBtn.addEventListener('click', function () {
      if (!navigator.geolocation) {
        window.showSiteToast?.('Geolocation is not supported by your browser.', 'error');
        return;
      }

      useBtn.disabled = true;
      useBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Locating…';

      navigator.geolocation.getCurrentPosition(
        function (pos) {
          onLocationPick(pos.coords.latitude, pos.coords.longitude, 16);
          useBtn.disabled = false;
          useBtn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Use my location';
        },
        function () {
          window.showSiteToast?.('Unable to get your location. Please allow location access or pick on the map.', 'error');
          useBtn.disabled = false;
          useBtn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Use my location';
        },
        { enableHighAccuracy: true, timeout: 12000 }
      );
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      if (!latInput.value || !lngInput.value) {
        e.preventDefault();
        window.showSiteToast?.('Please pick your delivery location on the map.', 'error');
        mapEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  }

  setTimeout(function () {
    map.invalidateSize();
  }, 200);
})();
