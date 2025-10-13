
let map, marker, geocoder, autocomplete;

function initTripMap() {

  const center = { lat: 35.681236, lng: 139.767125 };

  map = new google.maps.Map(document.getElementById('map'), {
    center, zoom: 13, mapTypeControl: false
  });

  geocoder = new google.maps.Geocoder();


  map.addListener('click', (e) => {
    setMarker(e.latLng);
    reverseGeocode(e.latLng);
  });

  const input = document.getElementById('place_name');
  autocomplete = new google.maps.places.Autocomplete(input, {
    fields: ['place_id','name','geometry','formatted_address'],
    types: ['establishment','geocode']
  });

  autocomplete.addListener('place_changed', () => {
    const p = autocomplete.getPlace();
    if (!p.geometry) return;
    const loc = p.geometry.location;
    setMarker(loc);
    map.panTo(loc); map.setZoom(16);


    document.getElementById('lat').value = loc.lat();
    document.getElementById('lng').value = loc.lng();
    document.getElementById('address').value = p.formatted_address || '';
    document.getElementById('place_id').value = p.place_id || '';


    if (p.name && !input.value) input.value = p.name;
  });
}


function setMarker(latLng) {
  if (!marker) {
    marker = new google.maps.Marker({ map, position: latLng, draggable: true });

    marker.addListener('dragend', () => {
      const pos = marker.getPosition();
      document.getElementById('lat').value = pos.lat();
      document.getElementById('lng').value = pos.lng();
      reverseGeocode(pos);
    });
  } else {
    marker.setPosition(latLng);
  }

  document.getElementById('lat').value = latLng.lat();
  document.getElementById('lng').value = latLng.lng();
}


function reverseGeocode(latLng) {
  geocoder.geocode({ location: latLng }).then(({ results }) => {
    if (!results || !results.length) return;

    const best = results[0];
    document.getElementById('address').value = best.formatted_address || '';

    const input = document.getElementById('place-input');
    if (!input.value) input.value = best.address_components?.[0]?.long_name || best.formatted_address;


    document.getElementById('place_id').value = best.place_id || '';
  }).catch(() => {});
}

window.initTripMap = initTripMap;


if (window.google?.maps) {
    window.initTripMap?.();
  }


  window.addEventListener('google-maps-loaded', () => {
    window.initTripMap?.();
  });


  window.addEventListener('pageshow', (e) => {
    if (e.persisted || performance?.navigation?.type === 2) {
      if (window.google?.maps) window.initTripMap?.();
    }
  });

const init = window.WAYPOINT_INITIAL;
if (init && typeof init.lat === 'number' && typeof init.lng === 'number') {
  const pos = new google.maps.LatLng(init.lat, init.lng);
  setMarker(pos);
  map.setCenter(pos);
  map.setZoom(16);
  setVal('lat', init.lat);
  setVal('lng', init.lng);
  if (init.address) setVal('address', init.address);
  if (init.place_id) setVal('place_id', init.place_id);
  
  const inputEl = document.getElementById('place_name');
  if (inputEl && !inputEl.value && init.name) inputEl.value = init.name;
}
