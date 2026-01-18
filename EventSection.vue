<template>
  <div>
    <div class="main_margin">
      <section class="rmci-events-page-container">
        <div class="rmci-events-header-content">
          <div class="rmci-events-header">
            Our Community Events & Programs
          </div>
          <div class="rmci-events-paragraph">
            At Rever Medical Center, we believe in fostering a healthy and vibrant community both inside and outside our walls. Here’s a look at our recent events that bring us together.
          </div>
        </div>

        <!-- Dynamically rendered events -->
        <div v-for="(event, eventIndex) in events" :key="event.title" class="rmci-event-section" :class="{ 'image-right': eventIndex % 2 !== 0 }" ref="eventElements">
          <div class="rmci-event-image">
            <img :src="event.mainImage.src" :alt="event.mainImage.alt" @click="openLightbox(event.gallery, 0)" role="button" tabindex="0" loading="lazy">
          </div>
          <div class="rmci-event-details">
            <div class="rmci-event-title">{{ event.title }}</div>
            <div class="rmci-event-date">{{ event.date }}</div>
            <p class="rmci-event-description">{{ event.description }}</p>
            <div class="rmci-event-gallery-grid">
              <div v-for="(item, galleryIndex) in event.gallery" :key="galleryIndex" class="rmci-facility-image" @click="openLightbox(event.gallery, galleryIndex)" role="button" tabindex="0">
                <img :src="item.src" :alt="item.alt" loading="lazy">
                <div class="rmci-facility-name">{{ item.caption }}</div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </div>

  <!-- Lightbox Structure -->
  <div v-if="isLightboxOpen" class="rmci-lightbox-overlay" @click.self="closeLightbox" role="dialog" aria-modal="true">
    <span class="rmci-lightbox-close" @click="closeLightbox" role="button" tabindex="0" aria-label="Close lightbox">&times;</span>
    <button class="rmci-lightbox-nav rmci-lightbox-prev" @click="navigateLightbox(-1)" aria-label="Previous image"><i class="fa-solid fa-chevron-left"></i></button>
    <div class="rmci-lightbox-content">
      <img :src="currentLightboxImage" :alt="currentLightboxCaption" id="lightboxImage">
      <div id="lightboxCaption" class="rmci-lightbox-caption">{{ currentLightboxCaption }}</div>
    </div>
    <button class="rmci-lightbox-nav rmci-lightbox-next" @click="navigateLightbox(1)" aria-label="Next image"><i class="fa-solid fa-chevron-right"></i></button>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';

// --- Import Event Images ---
import doh1 from '@/assets/image/events/DOH/DOH-1.jpg';
import doh2 from '@/assets/image/events/DOH/DOH-2.jpg';
import doh3 from '@/assets/image/events/DOH/DOH-3.jpg';
import doh4 from '@/assets/image/events/DOH/DOH-4.jpg';

import wpsd1 from '@/assets/image/events/world-patient-safety-day/wpsd-1.jpg';
import wpsd2 from '@/assets/image/events/world-patient-safety-day/wpsd-2.jpg';
import wpsd3 from '@/assets/image/events/world-patient-safety-day/wpsd-3.jpg';
import wpsd4 from '@/assets/image/events/world-patient-safety-day/wpsd-4.jpg';

import anniversary1 from '@/assets/image/events/rmci-anniversary/rmci-anniversary-1.jpg';
import anniversary2 from '@/assets/image/events/rmci-anniversary/rmci-anniversary-2.jpg';
import anniversary3 from '@/assets/image/events/rmci-anniversary/rmci-anniversary-3.jpg';
import anniversary4 from '@/assets/image/events/rmci-anniversary/rmci-anniversary-4.jpg';

// --- Event Data ---
const events = ref([
  {
    title: 'Department of Health (DOH) Visit',
    date: 'August 22, 2025',
    description: 'Rever Medical Center Inc. welcomed the Department of Health (DOH) for an official visit and inspection. This event highlights our continuous compliance with national health standards and our dedication to providing safe, quality healthcare to our community.',
    mainImage: { src: doh1, alt: 'DOH Visit Main Image' },
    gallery: [
      { src: doh1, alt: 'DOH Inspection Team', caption: 'DOH Inspection Team' },
      { src: doh2, alt: 'Facility Tour', caption: 'Facility Tour' },
      { src: doh3, alt: 'Staff Interaction', caption: 'Staff Interaction' },
      { src: doh4, alt: 'Closing Remarks', caption: 'Closing Remarks' },
    ],
  },
  {
    title: 'World Patient Safety Day',
    date: 'September 17, 2024',
    description: 'In observance of World Patient Safety Day, we reaffirmed our commitment to "Engaging patients for patient safety." Our team held seminars and interactive sessions to empower patients and their families, ensuring they are active partners in their own care. Safety is, and always will be, our shared priority.',
    mainImage: { src: wpsd1, alt: 'RMCI team participating in a patient safety seminar' },
    gallery: [
      { src: wpsd1, alt: 'RMCI team participating in a patient safety seminar', caption: 'WPSD Team Photo' },
      { src: wpsd2, alt: 'Patient Safety Seminar', caption: 'Patient Safety Seminar' },
      { src: wpsd3, alt: 'Team building activity', caption: 'Team Building Activity' },
      { src: wpsd4, alt: 'Pledge for Patient Safety', caption: 'Pledge for Safety' },
    ],
  },
  {
    title: 'RMCI Hospital Anniversary',
    date: 'April 15, 2024',
    description: 'We proudly celebrated another year of service to the community! From our humble beginnings to becoming a trusted healthcare partner, this journey has been incredible. We marked this milestone with a special ceremony honoring our pioneering staff and reaffirming our commitment to providing reliable and compassionate care.',
    mainImage: { src: anniversary1, alt: 'Celebrating Rever Medical Center\'s Anniversary' },
    gallery: [
      { src: anniversary1, alt: 'Celebrating Rever Medical Center\'s Anniversary', caption: '5th Anniversary Celebration' },
      { src: anniversary2, alt: 'Thanksgiving Mass', caption: 'Thanksgiving Mass' },
      { src: anniversary3, alt: 'Blessing Ceremony', caption: 'Blessing Ceremony' },
      { src: anniversary4, alt: 'Service Awards for Staff', caption: 'Service Awards' },
    ],
  },
]);

// --- Ref for event section elements for animation ---
const eventElements = ref([]);

// --- Lightbox State & Logic ---
const isLightboxOpen = ref(false);
const currentGallery = ref([]);
const currentImageIndex = ref(0);

const currentLightboxImage = computed(() => currentGallery.value[currentImageIndex.value]?.src || '');
const currentLightboxCaption = computed(() => currentGallery.value[currentImageIndex.value]?.caption || '');

function openLightbox(gallery, index) {
  currentGallery.value = gallery;
  currentImageIndex.value = index;
  isLightboxOpen.value = true;
  document.body.classList.add('modal-open');
  document.body.style.overflow = 'hidden';
}

function closeLightbox() {
  isLightboxOpen.value = false;
  document.body.classList.remove('modal-open');
  document.body.style.overflow = '';
}

function navigateLightbox(direction) {
  const newIndex = currentImageIndex.value + direction;
  if (newIndex < 0) {
    currentImageIndex.value = currentGallery.value.length - 1; // Wrap to last
  } else if (newIndex >= currentGallery.value.length) {
    currentImageIndex.value = 0; // Wrap to first
  } else {
    currentImageIndex.value = newIndex;
  }
}

function handleKeydown(e) {
  if (!isLightboxOpen.value) return;
  if (e.key === 'Escape') {
    closeLightbox();
  } else if (e.key === 'ArrowRight') {
    navigateLightbox(1);
  } else if (e.key === 'ArrowLeft') {
    navigateLightbox(-1);
  }
}

onMounted(() => {
  // --- Intersection Observer for scroll animations ---
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        observer.unobserve(entry.target); // Animate only once
      }
    });
  }, {
    threshold: 0.1 // Trigger when 10% of the element is visible
  });

  // Observe each event section
  eventElements.value.forEach(el => {
    if (el) observer.observe(el);
  });

  window.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  // The observer is automatically cleaned up, but good practice for more complex scenarios
  window.removeEventListener('keydown', handleKeydown);
});
</script>

<style scoped>
/* ==================================================
   EVENTS PAGE STYLES
   ================================================== */
.main {
    width: 100%;
}
.main_margin {
    max-width: 1200px;
    margin: 0 auto;
}
.rmci-events-page-container {
    padding: 60px 20px;
}

.rmci-events-header-content {
    text-align: center;
    margin-bottom: 60px;
}

.rmci-events-header {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-events-paragraph {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 700px;
    margin: 0 auto;
}

/* --- Event Section Layout --- */
.rmci-event-section {
    display: flex;
    align-items: center;
    gap: 40px;
    margin-bottom: 80px;
    /* Initial state for animation */
    opacity: 0;
    transform: translateY(30px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.rmci-event-section.image-right {
    flex-direction: row-reverse;
}

/* State when element becomes visible */
.rmci-event-section.visible {
    opacity: 1;
    transform: translateY(0);
}

.rmci-event-image {
    flex: 1;
    min-width: 40%;
}

.rmci-event-image img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-event-image img:hover {
    transform: scale(1.03);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.rmci-event-details {
    flex: 1.2;
}

.rmci-event-title {
    font-size: var(--wp-represent-font-size-large);
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 5px;
}

.rmci-event-date {
    font-size: 14px;
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 20px;
}

.rmci-event-description {
    font-size: var(--wp-represent-font-size-small);
    line-height: 1.8;
    color: var(--text-color-gray);
    margin-bottom: 30px;
}

/* --- Mini Gallery Grid --- */
.rmci-event-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: 15px;
}

.rmci-facility-image {
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
}

.rmci-facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.rmci-facility-image:hover img {
    transform: scale(1.1);
}

.rmci-facility-name {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
    color: #fff;
    padding: 20px 10px 8px 10px;
    font-size: 13px;
    text-align: center;
    transition: opacity 0.3s ease;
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
    animation: fadeIn 0.3s ease;
}

.rmci-lightbox-content {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    padding: 10px; /* Add some padding for safety */
    max-width: 90vw;
    max-height: 85vh;
}

.rmci-lightbox-content img {
    max-width: 100%;
    max-height: 80vh; /* Set a max-height to ensure caption is visible */
    object-fit: contain; /* Ito ang susi! */
    border-radius: 5px;
    box-shadow: 0 0 50px rgba(0, 0, 0, 0.5);
    height: auto; /* Allow image to determine its height based on aspect ratio */
}

.rmci-lightbox-caption {
    color: #fff;
    text-align: center;
    margin-top: 15px;
    font-size: 16px;
}

.rmci-lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 40px;
    color: #fff;
    cursor: pointer;
    transition: transform 0.2s ease;
    z-index: 2001;
}

.rmci-lightbox-close:hover {
    transform: scale(1.2);
}

.rmci-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background-color: rgba(255, 255, 255, 0.1);
    border: none;
    color: #fff;
    font-size: 24px;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    cursor: pointer;
    transition: background-color 0.3s ease;
    z-index: 2001;
}

.rmci-lightbox-nav:hover {
    background-color: rgba(255, 255, 255, 0.2);
}

.rmci-lightbox-prev {
    left: 20px;
}

.rmci-lightbox-next {
    right: 20px;
}

/* --- Responsive Design --- */
@media (max-width: 768px) {
    .rmci-event-section,
    .rmci-event-section.image-right {
        flex-direction: column;
    }

    .rmci-event-details {
        text-align: center;
    }

    .rmci-lightbox-content img {
        height: 100%; /* Make image fill the container height on mobile */
        width: auto; /* Adjust width based on aspect ratio */
    }
}

.modal-open {
    overflow: hidden;
}
</style>
