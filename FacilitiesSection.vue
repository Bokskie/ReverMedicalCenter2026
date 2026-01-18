<template>
  <div class="main">
    <div class="main_margin">
      <section class="rmci-facilities-page-container">
        <div class="rmci-facilities-header-content">
          <div class="rmci-facility-header">
            Our State-of-the-Art Facilities
          </div>
          <div class="rmci-facility-paragraph">
            Designed for patient comfort, safety, and delivering the highest quality of care. Click on a gallery to see more photos.
          </div>
        </div>

        <div class="rmci-facilities-gallery-grid">
            <div 
                v-for="facility in facilities" 
                :key="facility.name" 
                class="rmci-facility-group-card" 
                @click="openGallery(facility)"
                role="button"
                tabindex="0"
                @keydown.enter="openGallery(facility)"
                @keydown.space.prevent="openGallery(facility)">
                <img :src="facility.images[0].src" :alt="facility.name + ' cover image'">
                <div class="rmci-facility-group-overlay">
                    <h3>{{ facility.name }}</h3>
                    <p><i class="fa-solid fa-images"></i> {{ facility.images.length }} Images</p>
                </div>
            </div>
          </div>

      </section>
    </div>
  </div>

  <!-- Lightbox Structure -->
    <transition name="lightbox-fade">
        <div v-if="isLightboxOpen" class="rmci-lightbox-overlay" @click.self="handleOverlayClick">
            <button class="rmci-lightbox-close" @click="closeGallery" aria-label="Close gallery">&times;</button>
            <button v-show="!isZoomed" class="rmci-lightbox-nav rmci-lightbox-prev" @click="prevImage" aria-label="Previous image"><i class="fa-solid fa-chevron-left"></i></button>
            
            <div class="rmci-lightbox-content" :class="{ 'is-zoomed': isZoomed }">
                <transition name="lightbox-image-fade" mode="out-in">
                    <img 
                        :key="currentImage.src" 
                        :src="currentImage.src" 
                        :alt="currentImage.caption"
                        :style="imageStyle"
                        @click.stop="toggleZoom"
                        @mousedown.prevent="onPanStart"
                    >
                </transition>
                <transition name="lightbox-fade">
                    <div v-show="!isZoomed" class="rmci-lightbox-info">
                        <div class="rmci-lightbox-caption">{{ currentImage.caption }}</div>
                        <div class="rmci-lightbox-counter">{{ currentIndex + 1 }} / {{ currentImages.length }}</div>
                    </div>
                </transition>
            </div>

            <button v-show="!isZoomed" class="rmci-lightbox-nav rmci-lightbox-next" @click="nextImage" aria-label="Next image"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </transition>
</template>

<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue';

// --- Import Facility Images ---
import clinic1 from '@/assets/image/facilities/CLINIC-1.jpeg';
import clinic2 from '@/assets/image/facilities/CLINIC-2.jpeg';
import clinic3 from '@/assets/image/facilities/CLINIC-3.jpeg';
import clinic4 from '@/assets/image/facilities/CLINIC-4.jpg';
import clinic5 from '@/assets/image/facilities/CLINIC-5.jpg';
import clinic6 from '@/assets/image/facilities/CLINIC-6.jpg';
import er1 from '@/assets/image/facilities/EMERGENCY-ROOM-1.jpg';
import er2 from '@/assets/image/facilities/EMERGENCY-ROOM-2.jpg';
import er3 from '@/assets/image/facilities/EMERGENCY-ROOM-3.jpg';
import er4 from '@/assets/image/facilities/EMERGENCY-ROOM-4.jpg';
import er5 from '@/assets/image/facilities/EMERGENCY-ROOM-5.jpg';
import finance1 from '@/assets/image/facilities/FINANCE-1.jpg';
import finance2 from '@/assets/image/facilities/FINANCE-2.jpg';
import finance3 from '@/assets/image/facilities/FINANCE-3.jpg';
import finance4 from '@/assets/image/facilities/FINANCE-4.jpg';
import isolationRoom1 from '@/assets/image/facilities/ISOLATION-ROOM-1.jpeg';
import isolationRoom2 from '@/assets/image/facilities/ISOLATION-ROOM-2.jpg';
import isolationRoom3 from '@/assets/image/facilities/ISOLATION-ROOM-3.jpg';
import konsulta from '@/assets/image/facilities/konsulta-1.jpg';

// New imports from user request
import lab1 from '@/assets/image/facilities/LABORATORY-1.jpeg';
import lab2 from '@/assets/image/facilities/LABORATORY-2.jpg';
import lab3 from '@/assets/image/facilities/LABORATORY-3.jpg';
import lab4 from '@/assets/image/facilities/LABORATORY-4.jpeg';
import lab5 from '@/assets/image/facilities/LABORATORY-5.jpeg';
import lab6 from '@/assets/image/facilities/LABORATORY-6.jpg';
import nurseStation1 from '@/assets/image/facilities/NURSING-STATION-1.jpeg';
import nurseStation2 from '@/assets/image/facilities/NURSING-STATION-2.jpeg';
import nurseStation3 from '@/assets/image/facilities/NURSING-STATION-3.jpeg';
import nurseStation4 from '@/assets/image/facilities/NURSING-STATION-4.jpeg';
import nurseStation5 from '@/assets/image/facilities/NURSING-STATION-5.jpeg';
import nurseStation6 from '@/assets/image/facilities/NURSING-STATION-6.jpeg';
import optha1 from '@/assets/image/facilities/OPTHA-1.jpg';
import patientRoom1 from '@/assets/image/facilities/PATIENTS-ROOM-1.jpeg';
import patientRoom2 from '@/assets/image/facilities/PATIENTS-ROOM-2.jpeg';
import patientRoom3 from '@/assets/image/facilities/PATIENTS-ROOM-3.jpeg';
import pharmacy1 from '@/assets/image/facilities/PHARMACY-1.jpeg';
import pharmacy2 from '@/assets/image/facilities/PHARMACY-2.jpeg';
import pharmacy3 from '@/assets/image/facilities/PHARMACY-3.jpeg';
import radiology1 from '@/assets/image/facilities/RADIOLOGY-1.jpg';
import radiology2 from '@/assets/image/facilities/RADIOLOGY-2.jpg';
import radiology3 from '@/assets/image/facilities/RADIOLOGY-3.jpg';
import radiology4 from '@/assets/image/facilities/RADIOLOGY-4.jpg';
import radiology5 from '@/assets/image/facilities/radiology-5.jpg';
import triage1 from '@/assets/image/facilities/TRIAGE-1.jpg';


// --- Facility Data with Categories ---
const facilities = ref([
    {
        name: 'Emergency Room',
        images: [
            { src: er1, caption: 'Emergency Room Entrance' },
            { src: er2, caption: 'Emergency Room Patient Area' },
            { src: er3, caption: 'Patient Treatment Bay' },
            { src: er4, caption: 'Emergency Room Overview' },
            { src: er5, caption: 'ER Nurse Station' },
        ]
    },
    {
        name: 'Laboratory',
        images: [
            { src: lab1, caption: 'Clinical Laboratory Department' },
            { src: lab2, caption: 'Laboratory Reception' },
            { src: lab3, caption: 'Automated Analyzers' },
            { src: lab4, caption: 'Sample Processing Unit' },
            { src: lab5, caption: 'Pathologist\'s Workstation' },
            { src: lab6, caption: 'Laboratory Storage' },
        ]
    },
    {
        name: 'Radiology',
        images: [
            { src: radiology1, caption: 'Radiology Department' },
            { src: radiology2, caption: 'X-Ray Room' },
            { src: radiology3, caption: 'Radiologist Control Console' },
            { src: radiology4, caption: 'Diagnostic Imaging Equipment' },
            { src: radiology5, caption: 'CT Scan Suite' },
        ]
    },
    {
        name: 'Outpatient Clinics',
        images: [
            { src: clinic1, caption: 'OPD Hallway' },
            { src: clinic2, caption: 'Doctor\'s Consultation Room' },
            { src: clinic3, caption: 'Outpatient Department' },
            { src: clinic4, caption: 'Multi-Specialty Clinics' },
            { src: clinic5, caption: 'Specialist Consultation Rooms' },
            { src: clinic6, caption: 'Medical Specialty Clinics' },
        ]
    },
    {
        name: 'Ophthalmology (Eye) Clinic',
        images: [
            { src: optha1, caption: 'Eye Center & Diagnostics' },
        ]
    },
    {
        name: 'PhilHealth Yakap',
        images: [
            { src: konsulta, caption: 'PhilHealth Yakap Provider' },
        ]
    },
    {
        name: 'Patient Rooms',
        images: [
            { src: patientRoom1, caption: 'Private Patient Room' },
            { src: patientRoom2, caption: 'Semi-Private / Ward' },
            { src: patientRoom3, caption: 'Suite Room' },
            { src: isolationRoom1, caption: 'Isolation Unit Exterior' },
            { src: isolationRoom2, caption: 'Isolation Unit Interior' },
            { src: isolationRoom3, caption: 'Isolation Patient Bed' },
        ]
    },
    {
        name: 'Nursing Station',
        images: [
            { src: nurseStation1, caption: 'Central Nursing Station' },
            { src: nurseStation2, caption: 'Nurse\'s Station Desk' },
            { src: nurseStation3, caption: '3B Nursing Station' },
            { src: nurseStation4, caption: '3B Nursing Station' },
            { src: nurseStation5, caption: '3A Nursing Station' },
            { src: nurseStation6, caption: '3A Nursing Station' },
        ]
    },
    {
        name: 'Triage Area',
        images: [
            { src: triage1, caption: 'Main Triage Area' },
        ]
    },
    {
        name: 'Pharmacy',
        images: [
            { src: pharmacy1, caption: 'Main Pharmacy' },
            { src: pharmacy2, caption: 'Pharmacy Department' },
            { src: pharmacy3, caption: 'Dispensing Area' },
        ]
    },
    {
        name: 'Finance',
        images: [
            { src: finance1, caption: 'Cashier & Billing Section' },
            { src: finance2, caption: 'HMO & Insurance, Medical Record Services' },
            { src: finance3, caption: 'Finance Department' },
            { src: finance4, caption: 'Finance Office Area' },
        ]
    }
]);


// --- Lightbox State & Logic ---
const isLightboxOpen = ref(false);
const currentImages = ref([]);
const currentIndex = ref(0);
const isZoomed = ref(false);
const pan = reactive({
    isPanning: false,
    startX: 0,
    startY: 0,
    translateX: 0,
    translateY: 0,
    lastX: 0,
    lastY: 0,
});

const currentImage = computed(() => {
    return currentImages.value[currentIndex.value] || {};
});

const imageStyle = computed(() => {
    const scale = isZoomed.value ? 1.5 : 1;
    const transform = `scale(${scale}) translate(${pan.translateX}px, ${pan.translateY}px)`;
    return {
        transform,
        transition: pan.isPanning ? 'none' : 'transform 0.3s ease',
        cursor: isZoomed.value ? (pan.isPanning ? 'grabbing' : 'grab') : 'zoom-in'
    };
});

function resetZoomAndPan() {
    isZoomed.value = false;
    pan.isPanning = false;
    pan.translateX = 0;
    pan.translateY = 0;
    pan.lastX = 0;
    pan.lastY = 0;
}

function openGallery(facility) {
    currentImages.value = facility.images;
    currentIndex.value = 0;
    resetZoomAndPan();
    isLightboxOpen.value = true;
    document.body.style.overflow = 'hidden'; // Prevent background scroll
}

function closeGallery() {
    isLightboxOpen.value = false;
    resetZoomAndPan();
    document.body.style.overflow = ''; // Restore background scroll
}

function nextImage() {
    resetZoomAndPan();
    currentIndex.value = (currentIndex.value + 1) % currentImages.value.length;
}

function prevImage() {
    resetZoomAndPan();
    currentIndex.value = (currentIndex.value - 1 + currentImages.value.length) % currentImages.value.length;
}

function toggleZoom() {
    isZoomed.value = !isZoomed.value;
    if (!isZoomed.value) {
        resetZoomAndPan();
    }
}

function handleOverlayClick() {
    if (isZoomed.value) {
        resetZoomAndPan();
    } else {
        closeGallery();
    }
}

function handleKeydown(e) {
  if (!isLightboxOpen.value) return;
    if (e.key === 'Escape') {
        if (isZoomed.value) {
            resetZoomAndPan();
        } else {
            closeGallery();
        }
    }
    if (isZoomed.value) return; // Disable arrow navigation when zoomed
    if (e.key === 'ArrowRight') nextImage();
    if (e.key === 'ArrowLeft') prevImage();
}

onMounted(() => {
  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown);
  // Ensure scroll is restored if component is unmounted while lightbox is open
  if (isLightboxOpen.value) {
    document.body.style.overflow = '';
  }
  window.removeEventListener('mousemove', onPanMove);
  window.removeEventListener('mouseup', onPanEnd);
});

function onPanStart(e) {
    if (!isZoomed.value) return;
    e.preventDefault();
    pan.isPanning = true;
    pan.startX = e.clientX - pan.lastX;
    pan.startY = e.clientY - pan.lastY;
    window.addEventListener('mousemove', onPanMove);
    window.addEventListener('mouseup', onPanEnd);
}

function onPanMove(e) {
    if (!pan.isPanning) return;
    pan.translateX = e.clientX - pan.startX;
    pan.translateY = e.clientY - pan.startY;
}

function onPanEnd() {
    if (!pan.isPanning) return;
    pan.isPanning = false;
    pan.lastX = pan.translateX;
    pan.lastY = pan.translateY;
    window.removeEventListener('mousemove', onPanMove);
    window.removeEventListener('mouseup', onPanEnd);
}

</script>

<style scoped>
.rmci-facilities-page-container {
    padding: 60px 20px;
}

.rmci-facilities-header-content {
    text-align: center;
    margin-bottom: 60px;
}

.rmci-facility-header {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-facility-paragraph {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 600px;
    margin: 0 auto;
}

/* --- Gallery Grid --- */
.rmci-facilities-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
}

.rmci-facility-group-card {
    position: relative;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    cursor: pointer;
    height: 280px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-facility-group-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.15);
}

.rmci-facility-group-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s ease;
}

.rmci-facility-group-card:hover img {
    transform: scale(1.05);
}

.rmci-facility-group-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 40px 20px 20px;
    background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);
    color: var(--text-color-white);
    text-align: left;
}

.rmci-facility-group-overlay h3 {
    font-size: 22px;
    font-weight: 600;
    margin: 0 0 5px 0;
}

.rmci-facility-group-overlay p {
    margin: 0;
    font-size: 15px;
    opacity: 0.8;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ==================================================
   LIGHTBOX STYLES
   ================================================== */
.rmci-lightbox-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.85);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 2000;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.rmci-lightbox-content {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 10px;
    max-width: 90vw;
    max-height: 90vh;
    overflow: hidden;
}

.rmci-lightbox-content.is-zoomed {
    cursor: zoom-out;
}

.rmci-lightbox-content img {
    max-width: 100%;
    max-height: 80vh;
    object-fit: contain;
    border-radius: 5px;
    box-shadow: 0 0 50px rgba(0, 0, 0, 0.5);
}

.rmci-lightbox-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    max-width: 800px;
    color: #fff;
    margin-top: 15px;
    padding: 0 10px;
    transition: opacity 0.3s ease;
}

.rmci-lightbox-caption {
    font-size: 16px;
    text-align: left;
}

.rmci-lightbox-counter {
    font-size: 14px;
    opacity: 0.8;
    text-align: right;
}

.rmci-lightbox-close {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 40px;
    color: #fff;
    cursor: pointer;
    transition: transform 0.2s ease, color 0.2s ease;
    z-index: 2001;
    background: none;
    border: none;
}

.rmci-lightbox-close:hover {
    transform: scale(1.2);
    color: #ddd;
}

.rmci-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 24px;
    color: rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: transform 0.2s ease, color 0.2s ease;
    z-index: 2001;
    background: rgba(0,0,0,0.2);
    border: none;
    width: 50px;
    height: 80px;
    border-radius: 5px;
}

.rmci-lightbox-nav:hover {
    color: #fff;
    background: rgba(0,0,0,0.4);
}

.rmci-lightbox-prev { left: 15px; }
.rmci-lightbox-next { right: 15px; }

/* ==================================================
   RESPONSIVE STYLES
   ================================================== */

@media (max-width: 768px) {
    .rmci-facilities-page-container {
        padding: 40px 15px;
    }

    .rmci-facility-header {
        font-size: 28px;
    }

    .rmci-facility-paragraph {
        font-size: 16px;
    }

    .rmci-facilities-gallery-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
    }

    .rmci-facility-group-card {
        height: 250px;
    }

    .rmci-lightbox-nav {
        width: 40px;
        height: 60px;
        font-size: 20px;
    }

    .rmci-lightbox-prev { left: 5px; }
    .rmci-lightbox-next { right: 5px; }

    .rmci-lightbox-close {
        top: 10px;
        right: 10px;
        font-size: 30px;
    }

    .rmci-lightbox-info {
        flex-direction: column;
        text-align: center;
        gap: 5px;
    }

    .rmci-lightbox-caption {
        text-align: center;
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .rmci-facility-header {
        font-size: 24px;
    }
    
    .rmci-facilities-gallery-grid {
        grid-template-columns: 1fr;
    }
}

/* --- Vue Transition for Lightbox --- */
.lightbox-fade-enter-active,
.lightbox-fade-leave-active {
    transition: opacity 0.3s ease;
}

.lightbox-fade-enter-from,
.lightbox-fade-leave-to {
    opacity: 0;
}

.lightbox-image-fade-enter-active,
.lightbox-image-fade-leave-active {
    transition: opacity 0.2s ease;
}
.lightbox-image-fade-enter-from,
.lightbox-image-fade-leave-to {
    opacity: 0;
}
</style>
