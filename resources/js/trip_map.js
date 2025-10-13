function escapeHtml(s) {
    return String(s ?? '')
      .replaceAll('&','&amp;').replaceAll('<','&lt;')
      .replaceAll('>','&gt;').replaceAll('"','&quot;')
      .replaceAll("'",'&#39;');
  }

  function initTripMap() {
    const center = window.TRIP_MAP_CENTER || { lat: 35.681236, lng: 139.767125 };
    const points = Array.isArray(window.TRIP_POINTS) ? window.TRIP_POINTS : [];
    if (window.__tripMapInited) return;
    const el = document.getElementById('trip-map');
    if (!el) return;

    const map = new google.maps.Map(el, { center, zoom: 12, mapTypeControl: false });
    const bounds = new google.maps.LatLngBounds();
    const markers = [];
    const path = [];

    points.forEach(p => {
      if (typeof p.lat !== 'number' || typeof p.lng !== 'number') return;
      const pos = { lat: p.lat, lng: p.lng };
      const mk = new google.maps.Marker({ map, position: pos, title: p.name || '' });

      const html = `
        <div style="max-width:240px">
          <strong>${escapeHtml(p.name)}</strong><br>
          ${p.address ? `<small>${escapeHtml(p.address)}</small><br>` : ''}
          ${p.date ? `<small>${escapeHtml(p.date)}</small><br>` : ''}
          ${p.note ? `<div style="margin-top:4px;white-space:pre-wrap;">${escapeHtml(p.note)}</div>` : ''}
        </div>`;
      const info = new google.maps.InfoWindow({ content: html });
      mk.addListener('click', () => info.open({ anchor: mk, map }));

      markers.push(mk);
      bounds.extend(pos);
      path.push(pos);
    });

    if (!bounds.isEmpty()) map.fitBounds(bounds);
    else { map.setCenter(center); map.setZoom(10); }

    if (path.length >= 2) {

        const polyline = new google.maps.Polyline({
          path,
          geodesic: true,
          strokeOpacity: 0.7,
          strokeWeight: 1,
        });
        polyline.setMap(map);
    }

    window.__tripMapInited = true;
    }

  window.initTripMap = initTripMap;


function maybeInitMap() {
    const hasTarget = !!document.getElementById('trip-map');
    const gmapReady = !!(window.google && window.google.maps);
    if (hasTarget && gmapReady && !window.__tripMapInited) {
      initTripMap();
    }
  }


  window.addEventListener('pageshow', (e) => {

    maybeInitMap();
  });


  document.addEventListener('visibilitychange', () => {
    if (!document.hidden) maybeInitMap();
  });


  document.addEventListener('DOMContentLoaded', maybeInitMap);

