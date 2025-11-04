<div id="mapModal" class="dialog-overlay">
  <div class="dialog-content">
    <!-- Header -->
    <div class="dialog-header">
      <h2 class="dialog-title">Customer Location</h2>
      <p class="dialog-description">  View the pinned delivery location on the map, or open Google Maps for directions.</p>
    </div>

    <!-- Map Container -->
    <div id="mapModalContainer"></div>

    <!-- Footer -->
    <div class="dialog-footer">
      <button type="button" class="btn btn-outline" onclick="closeMapModal()">Close</button>
      <a id="mapDirectionsBtn" href="#" target="_blank" class="btn btn-primary">
        Open in Google Maps
      </a>
    </div>
  </div>
</div>

<style>
  #mapModalContainer {
    height: 350px;
    width: 100%;
    border-radius: 8px;
    margin-bottom: 1rem;
    margin-top: 1rem;
    overflow: hidden;
  }

  /* Footer spacing */
  .dialog-footer {
    display: flex;
    justify-content: flex-end; /* keep buttons to the right */
    gap: 0.5rem;               /* space between buttons */
    padding: 0.75rem 1rem;     /* add breathing room around the footer */
  }
</style>


<script>
let mapInstance = null;
let markerInstance = null;

function openMapModal(lat, lng) {
    const modal = document.getElementById('mapModal');
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';

    // Give the modal time to render before drawing the map
    setTimeout(() => {
        if (!mapInstance) {
            mapInstance = L.map('mapModalContainer').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(mapInstance);

            markerInstance = L.marker([lat, lng]).addTo(mapInstance);
        } else {
            mapInstance.setView([lat, lng], 15);
            markerInstance.setLatLng([lat, lng]);
        }

        // Force redraw (important for hidden modals)
        mapInstance.invalidateSize();
    }, 200);

    // Update Google Maps link
    document.getElementById('mapDirectionsBtn').href =
      `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
}

function closeMapModal() {
    const modal = document.getElementById('mapModal');
    modal.classList.remove('show');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside or pressing ESC
document.addEventListener('DOMContentLoaded', function() {
    const mapModal = document.getElementById('mapModal');
    if (mapModal) {
        mapModal.addEventListener('click', function(e) {
            if (e.target === mapModal) closeMapModal();
        });
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && mapModal.classList.contains('show')) {
            closeMapModal();
        }
    });
});
</script>
