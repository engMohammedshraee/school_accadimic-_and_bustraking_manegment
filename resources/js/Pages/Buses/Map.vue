<template>
    <Head title="الموقع الحالي" />
    <DashboardLayouts>
        <Banner />

        <div class="p-4">
            <h1 class="text-lg font-semibold mb-4">
                موقع الباص رقم: {{ props.bus.id }}
            </h1>

            <div class="mb-4 p-3 bg-gray-100 rounded-lg flex gap-4">
                <p><strong>Lat:</strong> {{ currentLat.toFixed(6) }}</p>
                <p><strong>Lng:</strong> {{ currentLng.toFixed(6) }}</p>
            </div>

            <div 
                id="bus-map" 
                class="rounded-lg shadow-inner border border-gray-300"
                style="height: 1000px; width: 100%; z-index: 1;"
            ></div>
        </div>
    </DashboardLayouts>
</template>

<script setup>
import Banner from "@/Components/Banner.vue";
import DashboardLayouts from "@/Layouts/DashboardLayouts.vue";
import { onMounted, onBeforeUnmount, ref, nextTick } from "vue";
import { Head } from "@inertiajs/vue3";
import L from "leaflet";

// Import Leaflet CSS
import "leaflet/dist/leaflet.css";

const props = defineProps({
    bus: {
        type: Object,
        required: true,
    },
});

// Initial Coordinates
const currentLat = ref(Number(props.bus.latitude) || 15.3547);
const currentLng = ref(Number(props.bus.longitude) || 44.2067);

let map = null;
let marker = null;
let path = null;
let lastUpdateTime = 0;
const UPDATE_INTERVAL = 2000; 

// Fix for Leaflet default icon paths in build tools
const fixLeafletIcons = () => {
    delete L.Icon.Default.prototype._getIconUrl;
    L.Icon.Default.mergeOptions({
        iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
        iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
        shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
    });
};

onMounted(async () => {
    // Wait for DOM to be fully ready
    await nextTick();
    fixLeafletIcons();

    // 1. Initialize Map
    map = L.map("bus-map").setView([currentLat.value, currentLng.value], 14);

    // 2. Add Tile Layer
   L.tileLayer("https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}.png", {
    attribution: '© CartoDB',
    maxZoom: 20
}).addTo(map);

    // 3. Force resize check (Fixes gray map issue)
    setTimeout(() => {
        if (map) map.invalidateSize();
    }, 500);

    // 4. Initial Marker and Path setup
    const startPoint = [currentLat.value, currentLng.value];
    
    marker = L.marker(startPoint)
        .addTo(map)
        .bindPopup(`الباص: ${props.bus.id}`)
        .openPopup();

    path = L.polyline([startPoint], {
        color: "blue",
        weight: 4,
        opacity: 0.7
    }).addTo(map);

    // 5. Listen for Real-time Updates
    if (window.Echo) {
        window.Echo.channel(`bus.location.${props.bus.id}`).listen(
            "BuslocationUpdateEvent",
            (e) => {
                const now = Date.now();
                if (now - lastUpdateTime < UPDATE_INTERVAL) return;
                lastUpdateTime = now;

                const lat = Number(e.latitude);
                const lng = Number(e.longitude);

                if (!isFinite(lat) || !isFinite(lng)) return;

                // Update Reactive Refs
                currentLat.value = lat;
                currentLng.value = lng;
                const newPoint = [lat, lng];

                // Update Map Elements
                if (marker) marker.setLatLng(newPoint);
                if (path) path.addLatLng(newPoint);

                // Smoothly pan map
                if (map) {
                    map.panTo(newPoint, { animate: true, duration: 1 });
                }
            }
        );
    }
});

onBeforeUnmount(() => {
    // Clean up to prevent memory leaks and Echo ghost listeners
    if (window.Echo) {
        window.Echo.leave(`bus.tracking.${props.bus.id}`);
    }
    if (map) {
        map.remove();
    }
});
</script>

<style scoped>
/* Ensure the leaflet container is visible */
#bus-map {
    background-color: #f0f0f0; /* Temporary background to see if div exists */
}
</style>