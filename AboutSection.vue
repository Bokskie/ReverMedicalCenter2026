<template>
  <div class="main rmci-about-page">
    <div class="main_margin">
      <div class="rmci-about-main-container">
        <!-- 1. BAGONG INTRO SECTION -->
        <section class="rmci-about-intro-container">
          <div class="rmci-about-intro-grid">
            <div class="rmci-about-intro-info">
              <h1 class="about-rmci-home-header">Pioneering Compassionate Healthcare Since 2020</h1>
              <p class="about-rmci-home-paragraph">
                REVER MEDICAL CENTER, INC. is a privately owned, 60-bed Level 1 General Hospital in Jasaan, Misamis Oriental, committed to excellence, reliability, and patient-centered care.
              </p>
              <!-- Key Highlights -->
              <div class="rmci-about-highlights">
                <span v-for="item in highlights" :key="item" class="rmci-highlight-badge">
                  <i class="fa-solid fa-circle-check"></i> {{ item }}
                </span>
              </div>
              <!-- Animated Counters -->
              <div class="rmci-stats-container" ref="statsContainerRef">
                <div v-for="stat in stats" :key="stat.label" class="rmci-stat-item">
                  <div class="rmci-stat-icon"><i :class="stat.icon"></i></div>
                  <div class="rmci-stat-content">
                    <div class="rmci-stat-number">{{ Math.floor(stat.current) }}{{ stat.suffix }}</div>
                    <div class="rmci-stat-label">{{ stat.label }}</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="rmci-about-intro-image">
              <img :src="aboutHomeImage" alt="Rever Medical Center Inc. Building" loading="lazy">
            </div>
          </div>
        </section>

        <!-- 2. ABOUT DETAILS SECTION (Improved Design) -->
        <section class="rmci-about-details-container">
          <div class="rmci-section-header">
              <h2 class="rmci-section-header-title">Our Commitment to the Community</h2>
              <p>Discover our journey, our services, and our dedication to your health.</p>
          </div>
          <div class="rmci-about-details-grid">
            <div class="rmci-about-details-card" ref="setAnimatedElement">
              <div class="rmci-about-details-icon"><i class="fa-solid fa-house-medical"></i></div>
              <h3>Our Foundation</h3>
              <p>As a 60-bed Level 1 General Hospital, we provide comprehensive care, from in-patient and out-patient services to advanced diagnostics and specialty centers, all delivered by our highly trained and compassionate professionals.</p>
            </div>
            <div class="rmci-about-details-card" ref="setAnimatedElement">
              <div class="rmci-about-details-icon"><i class="fa-solid fa-award"></i></div>
              <h3>Pioneering Specialty Care</h3>
              <p>We are the first in the area to offer specialized medical and surgical services in ENT-Head and Neck Surgery, Ophthalmology, Orthopedics, Plastic Surgery, Burn and Wound Care, and Therapeutic Endoscopy.</p>
            </div>
          </div>
        </section>
        
        <!-- 3. OUR HISTORY SECTION -->
        <section class="rmci-history-container">
          <div class="rmci-section-header">
            <h2 class="rmci-section-header-title">Our History</h2>
            <p>A journey of commitment to healthcare excellence.</p>
          </div>
          <div class="rmci-history-timeline">
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2020: Foundation</h4>
                <p>
                  Rever Medical Center Inc. was established as a 60-bed Level 1 Private Hospital in Jasaan, Misamis Oriental, with a vision to provide reliable, accessible, and compassionate healthcare services to the community.
                </p>
              </div>
            </div>

            <!-- 2020–2021 COVID Response -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2020–2021: COVID-19 Frontline Response</h4>
                <p>
                  As the first private hospital in the area, Rever Medical Center Inc. played a crucial role during the COVID-19 pandemic by delivering essential medical services, emergency care, and strict infection control measures to support and protect the community during an unprecedented health crisis.
                </p>
              </div>
            </div>

            <!-- 2021 Expansion -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2021: Expansion of Specialized Care</h4>
                <p>
                  The hospital expanded its range of medical services by introducing specialty care in ENT–Head and Neck Surgery, Ophthalmology, Orthopedics, Plastic Surgery, Burn and Wound Care, and Therapeutic Endoscopy.
                </p>
              </div>
            </div>

            <!-- 2022 Partnerships -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2022: Community and HMO Partnerships</h4>
                <p>
                  Established strategic partnerships with leading Health Maintenance Organizations (HMOs) to ensure more accessible, affordable, and comprehensive healthcare services for patients and partner communities.
                </p>
              </div>
            </div>

            <!-- 2023 Technology -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2023: Technological Advancements</h4>
                <p>
                  Integrated advanced diagnostic tools and telemedicine services to improve clinical efficiency, patient access, and overall quality of care through modern healthcare solutions.
                </p>
              </div>
            </div>

            <!-- 2024 Commitment -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2024: Continuing Commitment to Excellence</h4>
                <p>
                  Continued dedication to patient-centered care, operational excellence, and service reliability, strengthening the hospital’s foundation of competence, integrity, and trust.
                </p>
              </div>
            </div>

            <!-- 2025 Future -->
            <div class="rmci-timeline-item" ref="setAnimatedElement">
              <div class="rmci-timeline-content">
                <h4>2025: Strengthening Healthcare Capacity and Innovation</h4>
                <p>
                  Focused on further improving hospital facilities, expanding medical capabilities, enhancing digital healthcare systems, and investing in workforce development to meet the evolving healthcare needs of the growing community.
                </p>
              </div>
            </div>
          </div>
        </section>
        
        <!-- Mission, Vision, and Values Section (Retained Improved Design) -->
        <section class="rmci-mission-vision-section">
          <div class="rmci-section-header">
              <h2 class="rmci-section-header-title">Our Mission & Vision</h2>
              <p>Our guiding principles for exceptional care.</p>
          </div>
          <div class="rmci-mission-vision-container">
            <!-- Vision Card -->
            <div class="rmci-mv-card" ref="setAnimatedElement">
              <div class="rmci-mv-icon"><i class="fa-solid fa-eye"></i></div>
              <div class="rmci-mv-content">
                <h3>Our Vision</h3>
                <p>A reliable healthcare partner in all stages of a patient's life health journey.</p>
              </div>
            </div>
            <!-- Mission Card -->
            <div class="rmci-mv-card" ref="setAnimatedElement">
              <div class="rmci-mv-icon"><i class="fa-solid fa-bullseye"></i></div>
              <div class="rmci-mv-content">
                <h3>Our Mission</h3>
                <p>To provide Reliable healthcare services with Empathy and Valuable patient's Engagement for better health Result and experience.</p>
              </div>
            </div>
          </div>
          <div class="rmci-core-values-container">
            <div class="rmci-section-header">
                <h2 class="rmci-section-header-title">Our Core Values</h2>
                <p>The principles that guide our every action.</p>
            </div>
            <div class="rmci-core-values-grid">
              <!-- Competence Card -->
              <div class="rmci-value-card" ref="setAnimatedElement">
                <div class="rmci-value-icon"><i class="fa-solid fa-award"></i></div>
                <h4>Competence</h4>
                <p>RMCI aims to constantly improve staff's knowledge and skills to enhance their performance and become consistently efficient in catering the needs of the clients.</p>
              </div>
              <!-- Integrity Card -->
              <div class="rmci-value-card" ref="setAnimatedElement">
                <div class="rmci-value-icon"><i class="fa-solid fa-shield-halved"></i></div>
                <h4>Integrity</h4>
                <p>RMCI promotes the quality of being honest and consistent when it comes to adhering by the values and standards of the institution.</p>
              </div>
              <!-- Accessibility & Affordability Card -->
              <div class="rmci-value-card" ref="setAnimatedElement">
                <div class="rmci-value-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                <h4>Accessibility & Affordability</h4>
                <p>RMCI aspires to become an institution that is close to the heart of the people, being accessible and affordable to cater their needs.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- 4. CALL TO ACTION SECTION -->
        <section class="rmci-cta-container">
          <div class="rmci-cta-content">
            <h2>Ready to Experience Quality Healthcare?</h2>
            <p>Contact us today to schedule an appointment or learn more about our services.</p>
            <div class="rmci-cta-buttons">
              <router-link to="/contact" class="rmci-button-primary">Contact Us</router-link>
              <router-link to="/services" class="rmci-button-secondary">Our Services</router-link>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

// --- Import Images ---
import aboutHomeImage from '@/assets/image/home.jpg';

// --- Animated Counters Data & Logic ---
const statsContainerRef = ref(null);
const stats = ref([
    { label: 'Years of Service', value: new Date().getFullYear() - 2020, current: 0, icon: 'fa-solid fa-calendar-check', suffix: '+' },
    { label: 'Bed Capacity', value: 60, current: 0, icon: 'fa-solid fa-bed-pulse', suffix: '' },
    { label: 'Expert Specialists', value: 15, current: 0, icon: 'fa-solid fa-user-doctor', suffix: '+' }
]);

// --- Key Highlights Data ---
const highlights = [
    'Level 1 Hospital',
    'PhilHealth Accredited',
    'DOH Licensed',
    '24/7 Emergency Care',
    'Smart Hospital'
];

const animateCounters = () => {
    stats.value.forEach(stat => {
        const duration = 2000; // 2 seconds
        const start = performance.now();
        const endValue = stat.value;

        const step = (currentTime) => {
            const elapsed = currentTime - start;
            const progress = Math.min(elapsed / duration, 1);
            
            // Ease-out cubic function for smoother effect
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            
            stat.current = easeProgress * endValue;

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                stat.current = endValue;
            }
        };
        
        requestAnimationFrame(step);
    });
};

// --- Active Scrolling and Animation Logic ---
let animatedElements = [];
let animationObserver;
let statsObserver;

const setAnimatedElement = (el) => { if (el) animatedElements.push(el); };

onMounted(() => {
  // --- Observer for General Scroll-triggered Animations ---
  animationObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        animationObserver.unobserve(entry.target); // Animate only once
      }
    });
  }, { threshold: 0.1 });

  animatedElements.forEach(el => animationObserver.observe(el));

  // --- Observer for Animated Counters ---
  statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
          if (entry.isIntersecting) {
              animateCounters();
              statsObserver.unobserve(entry.target); // Animate only once
          }
      });
  }, { threshold: 0.5 });

  if (statsContainerRef.value) {
      statsObserver.observe(statsContainerRef.value);
  }
});

onUnmounted(() => {
  if (animationObserver) animationObserver.disconnect();
  if (statsObserver) statsObserver.disconnect();
});
</script>

<style scoped>
.rmci-about-page {
  background-color: var(--background-color-white);
}

.rmci-about-intro-container {
  padding: 60px 20px;
  border-bottom: 1px solid #e0e0e0;
  margin-bottom: 80px; /* Added spacing below the intro section */
}

.rmci-about-intro-grid {
  display: grid;
  grid-template-columns: 1.2fr 1fr; /* Give more space to text */
  justify-content: space-between;
  gap: 50px;
  flex-wrap: wrap;
  align-items: center;
}

.rmci-about-intro-image img {
  width: 100%;
  border-radius: 1rem; /* Softer radius */
  box-shadow: 0 15px 30px rgba(0,0,0,0.1);
}

.rmci-about-intro-info .about-rmci-home-header {
  font-size: var(--wp-represent-font-size-x-large);
  font-weight: 700;
  color: var(--text-color-black);
  margin-bottom: 15px;
  line-height: 1.3;
}

.rmci-about-intro-info .about-rmci-home-paragraph {
  font-size: var(--wp-represent-font-size-normal);
  color: var(--text-color-gray);
  line-height: 1.7;
  margin-bottom: 40px; /* Increased margin */
}

/* --- Highlights --- */
.rmci-about-highlights {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 30px;
}

.rmci-highlight-badge {
    background-color: #eaf8fb;
    color: var(--primary-color);
    padding: 8px 15px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* --- Animated Counters --- */
.rmci-stats-container {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    border-top: 1px solid #eee;
    padding-top: 30px;
}

.rmci-stat-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px;
}

.rmci-stat-icon {
    font-size: 36px;
    color: var(--primary-color);
}

.rmci-stat-number {
    font-size: 32px;
    font-weight: 700;
    color: var(--text-color-black);
}

.rmci-stat-label {
    font-size: 14px;
    color: var(--text-color-gray);
}

/*------------ RMCI DETAILS LAYOUT ---------------*/
.rmci-about-details-container {
  padding: 60px 20px;
  margin-bottom: 80px; /* Added spacing below the details section */
}

.rmci-about-details-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
}

.rmci-about-details-card {
  background-color: #f9f9f9;
  border: 1px solid #eee;
  padding: 35px;
  border-radius: 15px;
  text-align: center;
}

.rmci-about-details-icon {
  font-size: 42px;
  color: var(--primary-color);
  margin-bottom: 20px;
}

.rmci-about-details-card h3 {
  font-size: var(--wp-represent-font-size-medium);
  color: var(--text-color-black);
  margin-bottom: 15px;
}

.rmci-about-details-card p {
  font-size: var(--wp-represent-font-size-small);
  line-height: 1.7;
  color: var(--text-color-gray);
  margin-bottom: 0;
}

/* --- History Timeline --- */
.rmci-history-container {
  padding: 60px 20px;
  margin-bottom: 80px;
  background-color: #f8f9fa;
}

.rmci-history-timeline {
  max-width: 800px;
  margin: 0 auto;
  position: relative;
}

.rmci-history-timeline::before {
  content: '';
  position: absolute;
  left: 30px;
  top: 0;
  bottom: 0;
  width: 2px;
  background-color: var(--primary-color);
}

.rmci-timeline-item {
  margin-bottom: 40px;
  position: relative;
}

.rmci-timeline-item::before {
  content: '';
  position: absolute;
  left: 22px;
  top: 10px;
  width: 16px;
  height: 16px;
  background-color: var(--primary-color);
  border-radius: 50%;
  border: 3px solid #fff;
}

.rmci-timeline-content {
  margin-left: 70px;
  background-color: #fff;
  padding: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.rmci-timeline-content h4 {
  font-size: 18px;
  font-weight: 700;
  color: var(--text-color-black);
  margin-bottom: 10px;
}

.rmci-timeline-content p {
  font-size: var(--wp-represent-font-size-small);
  line-height: 1.6;
  color: var(--text-color-gray);
  margin: 0;
}

.rmci-mission-vision-container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(450px, 1fr));
  gap: 40px;
  max-width: 1200px;
  margin: 0 auto 80px auto;
}

.rmci-mv-card {
  background-color: var(--background-color-white);
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
  display: flex;
  align-items: center;
  gap: 30px;
}

.rmci-core-values-container {
  max-width: 1200px;
  margin: 0 auto;
}

.rmci-core-values-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px;
}

.rmci-value-card h4 {
  font-size: 22px;
  font-weight: 700;
  color: var(--text-color-black);
  margin-bottom: 15px;
}

.rmci-value-card p {
  font-size: var(--wp-represent-font-size-small);
  line-height: 1.7;
  color: var(--text-color-gray);
  font-style: italic;
}

/* --- Mission, Vision, and Values Section --- */
.rmci-about-main-container .rmci-mission-vision-section {
  padding: 80px 20px;
  background-color: var(--background-color-light-blue-accent);
}

.rmci-section-header {
    margin-bottom: 60px;
    text-align: center;
}

.rmci-section-header-title {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 10px;
}

.rmci-section-header p {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 700px;
    margin: 0 auto;
}

/* --- Animation Styles (FIXED) --- */
.rmci-mv-card, .rmci-value-card, .rmci-about-details-card, .rmci-timeline-item {
  /* Default state: Laging visible para hindi na mawala */
  opacity: 1;
  transform: translateY(0);
  transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.rmci-mv-card.is-visible, .rmci-value-card.is-visible, .rmci-about-details-card.is-visible, .rmci-timeline-item.is-visible {
  /* Ang animation ay mag-a-apply lang kapag idinagdag ang class na ito */
}

.rmci-mv-card:hover, .rmci-value-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
}

.rmci-mv-icon {
  font-size: 48px;
  color: var(--primary-color);
  background-color: #eaf8fb;
  border-radius: 50%;
  width: 100px;
  height: 100px;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-shrink: 0;
}

.rmci-mv-content h3 {
  font-size: var(--wp-represent-font-size-large);
  font-weight: 700;
  color: var(--text-color-black);
  margin-bottom: 10px;
}

.rmci-mv-content p {
  font-size: var(--wp-represent-font-size-normal);
  line-height: 1.8;
  color: var(--text-color-gray);
  font-style: italic;
}

.rmci-value-card {
  background-color: var(--background-color-white);
  padding: 30px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
  text-align: center;
  border-bottom: 5px solid transparent;
  transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
}

.rmci-value-icon {
    font-size: 48px;
    color: var(--primary-color);
    margin-bottom: 20px;
}


/* ---------- RESPONSIVE DESIGN ---------- */
/* Tablet (max-width: 1024px) */
@media (max-width: 1024px) {
  .rmci-about-intro-info .about-rmci-home-header {
    font-size: 32px;
  }
  .rmci-section-header-title {
    font-size: 28px;
  }
  .rmci-about-details-grid, .rmci-core-values-grid {
    gap: 20px;
  }
}

@media (max-width: 992px) {
  .rmci-about-intro-grid {
    grid-template-columns: 1fr;
    gap: 40px;
    text-align: center;
  }

  .rmci-about-intro-image {
    order: -1; /* Ilipat ang image sa taas sa mobile */
    width: 85%;
    margin: 0 auto 30px auto;
    display: block;
  }

  .rmci-stats-container {
      grid-template-columns: repeat(3, 1fr);
      text-align: center;
  }
  
  .rmci-stat-item {
      flex-direction: column;
      text-align: center;
      justify-content: center;
  }
}

@media (max-width: 768px) {
  /* General Section Padding */
  .rmci-about-intro-container,
  .rmci-about-details-container,
  .rmci-history-container,
  .rmci-about-main-container .rmci-mission-vision-section,
  .rmci-cta-container {
    padding: 40px 20px;
    margin-bottom: 40px;
  }

  .rmci-about-intro-info .about-rmci-home-header {
    font-size: 28px;
  }
  .rmci-section-header-title {
    font-size: 24px;
  }
  .rmci-section-header p {
    font-size: 14px;
  }

  /* Intro Section */
  .rmci-about-intro-image {
    width: 100%;
  }
  
  .rmci-stats-container {
      grid-template-columns: 1fr; /* Stack on mobile */
      gap: 20px;
  }
  
  .rmci-stat-item {
      flex-direction: row;
      text-align: left;
      justify-content: flex-start;
      padding: 15px;
      background-color: #f9f9f9;
      border-radius: 10px;
  }

  .rmci-mission-vision-container {
    grid-template-columns: 1fr; /* For single column layout */
    gap: 30px;
  }
  .rmci-mv-card {
    flex-direction: column;
    text-align: center;
    gap: 20px;
  }
  
  .rmci-core-values-grid {
      grid-template-columns: 1fr;
  }

  /* Timeline adjustments for mobile */
  .rmci-history-timeline::before {
    left: 15px;
  }

  .rmci-timeline-item::before {
    left: 7px;
  }

  .rmci-timeline-content {
    margin-left: 40px;
    padding: 15px;
  }
}

/* --- Call to Action --- */
.rmci-cta-container {
  padding: 80px 20px;
  background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
  color: white;
  text-align: center;
}

.rmci-cta-content h2 {
  font-size: var(--wp-represent-font-size-x-large);
  font-weight: 700;
  margin-bottom: 15px;
}

.rmci-cta-content p {
  font-size: var(--wp-represent-font-size-normal);
  margin-bottom: 30px;
  max-width: 600px;
  margin-left: auto;
  margin-right: auto;
}

.rmci-cta-buttons {
  display: flex;
  gap: 20px;
  justify-content: center;
  flex-wrap: wrap;
}

.rmci-button-primary, .rmci-button-secondary {
  padding: 15px 30px;
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-button-primary {
  background-color: white;
  color: var(--primary-color);
}

.rmci-button-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.rmci-button-secondary {
  background-color: transparent;
  color: white;
  border: 2px solid white;
}

.rmci-button-secondary:hover {
  background-color: white;
  color: var(--primary-color);
  transform: translateY(-3px);
}

</style>
