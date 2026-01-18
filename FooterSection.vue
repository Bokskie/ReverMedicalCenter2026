<template>
  <footer class="rmci-footer">
    <div class="rmci-footer-container">
      <!-- Column 1: Logo and About -->
      <div class="rmci-footer-col rmci-footer-about">
        <div class="rmci-footer-logo">
          <img src="@/assets/image/rmci-logo.png" alt="Rever Medical Center Inc. Logo">
          <h3>Rever Medical Center Inc.</h3>
        </div>
        <p>Your trusted partner in health and wellness, committed to providing high-quality medical services with compassion and excellence.</p>
      </div>

      <!-- Column 2: Quick Links -->
      <div class="rmci-footer-col rmci-footer-links rmci-footer-accordion">
        <h4 @click="toggleAccordion('links')" :class="{ active: activeAccordions.includes('links') }">
          <span>Quick Links</span>
          <i class="fa-solid fa-chevron-down"></i>
        </h4>
        <div class="rmci-accordion-content" :class="{ open: activeAccordions.includes('links') }">
          <ul>
            <li><router-link to="/">Home</router-link></li>
            <li><router-link :to="{ name: 'About' }">About Us</router-link></li>
            <li><router-link :to="{ name: 'Services' }">Services</router-link></li>
            <li><router-link :to="{ name: 'Doctors' }">Find a Doctor</router-link></li>
            <li><router-link :to="{ name: 'Facilities' }">Facilities</router-link></li>
            <li><router-link :to="{ name: 'PrivacyPolicy' }">Privacy Policy</router-link></li>
            <li><router-link :to="{ name: 'TermsOfService' }">Terms of Service</router-link></li>
          </ul>
        </div>
      </div>

      <!-- Column 3: Operating Hours -->
      <div class="rmci-footer-col rmci-footer-hours-col rmci-footer-accordion">
        <h4 @click="toggleAccordion('hours')" :class="{ active: activeAccordions.includes('hours') }">
          <span>Operating Hours</span>
          <i class="fa-solid fa-chevron-down"></i>
        </h4>
        <div class="rmci-accordion-content" :class="{ open: activeAccordions.includes('hours') }">
          <div class="rmci-footer-hours">
            <div class="rmci-hours-card">
              <ul class="rmci-hours-list">
                <li><i class="fa-solid fa-check"></i> Emergency Room</li>
                <li><i class="fa-solid fa-check"></i> Radiology</li>
                <li><i class="fa-solid fa-check"></i> Laboratory</li>
                <li><i class="fa-solid fa-check"></i> Pharmacy</li>
                <li><i class="fa-solid fa-check"></i> Operating Room</li>
              </ul>
              <div class="rmci-hours-header">
                <img src="@/assets/image/24hrs logo.png" alt="24 Hours Open">
                <p>24 Hours Service</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Column 4: Contact Info -->
      <div class="rmci-footer-col rmci-footer-contact rmci-footer-accordion">
        <h4 @click="toggleAccordion('contact')" :class="{ active: activeAccordions.includes('contact') }">
          <span>Contact Us</span>
          <i class="fa-solid fa-chevron-down"></i>
        </h4>
        <div class="rmci-accordion-content" :class="{ open: activeAccordions.includes('contact') }">
          <ul>
            <li><i class="fa-solid fa-location-dot"></i><a href="https://www.google.com/maps/search/?api=1&query=Rever+Medical+Center+Inc.,+Jasaan,+Misamis+Oriental" target="_blank" rel="noopener noreferrer">National Highway, Jasaan, Misamis Oriental</a></li>
            <li><i class="fa-solid fa-phone"></i><a href="tel:0888904412">(088) 890 4412</a></li>
            <li><i class="fa-solid fa-envelope"></i><a href="mailto:revermedicalcenter.hr1@gmail.com">revermedicalcenter.hr1@gmail.com</a></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- NEW Secondary Actions Row -->
    <div class="rmci-footer-secondary-actions">
      <div class="rmci-footer-social">
        <h4>Follow Us</h4>
        <div class="rmci-social-icons">
          <a href="https://www.facebook.com" target="_blank" class="rmci-facebook-btn" aria-label="Visit our Facebook Page">
            <i class="fa-brands fa-facebook-f"></i>
            <span>Visit our Facebook Page</span>
          </a>
        </div>
      </div>
    </div>

    <!-- HMO Partners Section -->
    <div class="rmci-hmo-partners-section">
      <div class="rmci-hmo-container">
        <div class="rmci-hmo-layout">
            <div class="rmci-philhealth-accreditation">
                <h4 class="rmci-hmo-header">Accredited by</h4>
                <div class="rmci-hmo-logo rmci-philhealth-logo">
                    <img src="@/assets/image/HMO/philhealth.png" alt="PhilHealth logo">
                </div>
            </div>
            <div class="rmci-hmo-group">
                <h4 class="rmci-hmo-header">Our HMO Partners</h4>
                <div class="rmci-hmo-grid">
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/Assicurazioni_Generali_logo.svg_.png" alt="Generali logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/AVEGA.png" alt="Avega logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/COCOLIFE LOGO_0.png" alt="Cocolife logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/INTELLICARE.png" alt="Intellicare logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/lacson logo and text.png" alt="Lacson & Lacson logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/MAXICARE.png" alt="Maxicare logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/MEDICARD.jpg" alt="Medicard logo"></div>
                  <div class="rmci-hmo-logo"><img src="@/assets/image/HMO/PACIFIC.png" alt="Pacific Cross logo"></div>
                </div>
            </div>
        </div>
      </div>
    </div>

    <!-- Footer Bottom Bar -->
    <div class="rmci-footer-bottom">
      <p>&copy; {{ currentYear }} Rever Medical Center Inc. All Rights Reserved.</p>
    </div>
  </footer>
</template>

<script setup>
import { computed, ref } from 'vue';

const currentYear = computed(() => new Date().getFullYear());

// --- Accordion Logic ---
const activeAccordions = ref(['contact', 'hours']); // Default na nakabukas ang Contact at Hours

const toggleAccordion = (section) => {
    if (activeAccordions.value.includes(section)) {
        activeAccordions.value = activeAccordions.value.filter(s => s !== section); // Close
    } else {
        activeAccordions.value.push(section); // Open
    }
};

</script>

<style scoped>
.rmci-footer {
  background: linear-gradient(135deg, #1a253c 0%, #2a3b5c 100%); /* Dark blue gradient for more depth */
  color: #a9b3c9; /* Lighter text color for readability */
  padding-top: 60px;
  font-size: 15px;
}

.rmci-footer-container {
  max-width: 1280px;
  margin: 0 auto;
  padding: 0 20px;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 40px;
}

.rmci-footer-col h4 {
  color: var(--text-color-white);
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 25px;
  position: relative;
}

.rmci-footer-col h4::after {
  content: '';
  position: absolute;
  bottom: -8px;
  left: 0;
  width: 40px;
  height: 2px;
  background-color: var(--primary-color);
}

.rmci-footer-accordion h4 i {
  display: none;
}

.rmci-footer-col ul {
  list-style: none;
  padding: 0;
  margin: 0;
}

.rmci-footer-col li {
  margin-bottom: 12px;
}

/* Column 1: About */
.rmci-footer-about .rmci-footer-logo {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 20px;
}

.rmci-footer-about .rmci-footer-logo img {
  width: 50px;
  height: 50px;
  border-radius: 50%;
}

.rmci-footer-about .rmci-footer-logo h3 {
  color: var(--text-color-white);
  font-size: 20px;
  margin: 0;
}

.rmci-footer-about p {
  line-height: 1.8;
}

/* Column 2: Links */
.rmci-footer-links a {
  color: #a9b3c9;
  text-decoration: none;
  transition: color 0.3s ease, padding-left 0.3s ease;
}

.rmci-footer-links a:hover {
  color: var(--primary-color);
  padding-left: 5px;
}

/* Column 3: Contact */
.rmci-footer-contact li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
}

.rmci-footer-contact i {
  color: var(--primary-color);
  margin-top: 4px;
  width: 16px; /* Para pantay-pantay */
  text-align: center;
}

.rmci-footer-contact a {
  color: inherit;
  text-decoration: none;
  transition: color 0.3s ease;
}

.rmci-footer-contact a:hover {
  color: var(--primary-color);
  text-decoration: underline;
}

/* Column 4: Social */
.rmci-social-icons {
  display: flex;
  justify-content: center;
}

.rmci-facebook-btn {
  display: inline-flex;
  align-items: center;
  gap: 15px;
  background-color: #1877F2; /* Facebook Brand Color */
  color: #fff !important;
  padding: 15px 30px;
  border-radius: 50px;
  text-decoration: none;
  font-size: 16px;
  font-weight: 600;
  transition: all 0.3s ease;
  box-shadow: 0 5px 15px rgba(24, 119, 242, 0.3);
}

.rmci-facebook-btn:hover {
  background-color: #166fe5;
  transform: translateY(-5px) scale(1.05);
  box-shadow: 0 8px 20px rgba(24, 119, 242, 0.4);
}

.rmci-facebook-btn i {
  font-size: 20px;
}

/* --- Operating Hours --- */
.rmci-footer-hours {
  /* Styles moved to be more direct */
}

.rmci-hours-card {
  border: 1px solid rgba(255, 255, 255, 0.15);
  background-color: rgba(255, 255, 255, 0.05);
  border-radius: 12px;
  padding: 20px;
  text-align: center;
  transition: transform 0.3s ease, border-color 0.3s ease;
}

.rmci-hours-card:hover {
  transform: translateY(-5px);
  border-color: var(--primary-color);
}

.rmci-hours-header img {
  width: 70px;
  height: auto;
  margin-bottom: 8px;
}

.rmci-hours-header p {
  color: #fff;
  font-weight: 700;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 1px;
  animation: rmci-blink 2s infinite ease-in-out;
  text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
  margin-bottom: 0;
}

.rmci-hours-list {
  list-style: none;
  padding: 0;
  margin: 15px 0 0 0;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  padding-top: 15px;
  display: grid;
  grid-template-columns: 1fr;
  gap: 10px;
  text-align: left;
}

.rmci-hours-list li {
  font-size: 13px;
  color: #ccc;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  font-weight: 500;
}

.rmci-hours-list li i {
  color: var(--primary-color);
  margin-right: 6px;
  font-size: 12px;
}

@keyframes rmci-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}

.rmci-footer-hours p {
  margin-bottom: 10px;
  font-size: 15px;
  line-height: 1.5;
  color: #a9b3c9;
}

.rmci-footer-hours p > span {
    font-weight: normal;
}

.rmci-footer-hours strong {
  color: var(--primary-color);
  display: block;
  margin-bottom: 2px;
  font-weight: 600;
}

.rmci-clinic-schedule-group {
    display: flex;
    flex-direction: column;
    margin-top: 8px;
    padding-left: 15px;
    border-left: 2px solid var(--primary-color);
}

.rmci-clinic-schedule-group span {
    margin-bottom: 5px;
}

.rmci-schedule-note {
    font-style: italic;
    font-size: 14px;
    opacity: 0.8;
    margin-top: 5px;
}

.rmci-footer-hours-col h4 {
  color: var(--text-color-white);
}

/* --- Secondary Actions Row --- */
.rmci-footer-secondary-actions {
  max-width: 1280px;
  margin: 40px auto 0 auto;
  padding: 30px 20px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  display: flex;
  justify-content: center;
}
.rmci-footer-secondary-actions .rmci-footer-social {
  text-align: center;
}
.rmci-footer-secondary-actions .rmci-footer-social h4 {
    margin-bottom: 15px;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* --- HMO Partners Section --- */
.rmci-hmo-partners-section {
  background-color: #f4f7f9; /* Light background to separate from footer */
  padding: 40px 20px;
  margin-top: 50px;
}

.rmci-hmo-container {
  max-width: 1280px;
  margin: 0 auto;
}

.rmci-hmo-header {
  text-align: center;
  color: var(--text-color-black);
  font-size: 20px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 1px;
  margin-bottom: 20px;
}

.rmci-hmo-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  justify-items: center;
  align-items: center;
  gap: 30px;
}

.rmci-hmo-logo img {
  max-height: 100px;
  width: auto;
  max-width: 200px;
  opacity: 0.7; /* Start with a bit of transparency */
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.rmci-hmo-grid .rmci-hmo-logo img:hover {
  opacity: 1; /* Full opacity on hover */
  transform: scale(1.1); /* Slightly enlarge on hover */
}

.rmci-hmo-layout {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 60px;
  flex-wrap: wrap;
}

.rmci-hmo-group {
  flex: 1;
  min-width: 300px;
}

.rmci-philhealth-accreditation {
  margin-top: 0;
  text-align: center;
  flex: 0 0 auto;
}

.rmci-philhealth-logo {
  display: inline-block;
  background-color: #ffc107; /* Yellow background */
  padding: 15px 25px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-philhealth-logo:hover {
  transform: scale(1.05);
  box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.rmci-philhealth-logo img {
  max-height: 100px;
  max-width: 200px;
  opacity: 1;
}

/* --- Accreditations Section --- */
.rmci-accreditations-section {
  background-color: #ffffff; /* White background for contrast */
  padding: 40px 20px;
  margin-top: 20px;
}

.rmci-accreditations-container {
  max-width: 1280px;
  margin: 0 auto;
}

.rmci-accreditations-header {
  text-align: center;
  color: var(--text-color-black);
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 30px;
}

.rmci-accreditations-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  align-items: center;
  gap: 30px;
}

.rmci-accreditation-logo img {
  max-height: 50px;
  width: auto;
  max-width: 120px;
  opacity: 0.8;
  transition: opacity 0.3s ease, transform 0.3s ease;
}

.rmci-accreditation-logo img:hover {
  opacity: 1;
  transform: scale(1.05);
}

.rmci-text-accreditation {
  font-weight: 600;
  color: var(--text-color-black);
  font-size: 16px;
  text-align: center;
}

/* Footer Bottom */
.rmci-footer-bottom {
  padding: 25px 20px;
  text-align: center;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.rmci-footer-bottom p {
  margin: 0;
  font-size: 14px;
}

/* Responsive Styles */
@media (max-width: 1024px) {
  .rmci-hmo-grid {
    grid-template-columns: repeat(3, 1fr);
  }
  .rmci-hmo-logo img {
    max-height: 80px;
    max-width: 160px;
  }
}

@media (max-width: 768px) {
  .rmci-footer-container {
    grid-template-columns: 1fr; /* Stack columns on mobile */
    text-align: center;
  }
  
  .rmci-footer-about .rmci-footer-logo,
  .rmci-social-icons {
    justify-content: center;
  }

  .rmci-footer-secondary-actions {
    flex-direction: column;
    text-align: center;
    align-items: center;
  }

  /* --- Accordion Styles --- */
  .rmci-footer-col {
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    padding-bottom: 10px;
    margin-bottom: 10px;
  }
  .rmci-footer-col:last-child {
    border-bottom: none;
  }

  .rmci-footer-col.rmci-footer-accordion {
    text-align: left;
  }

  .rmci-footer-accordion > h4 {
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    margin-bottom: 0;
    padding: 10px 0;
  }

  .rmci-footer-accordion > h4::after {
    display: none; /* Hide underline on accordion headers */
  }

  .rmci-footer-accordion > h4 i {
    display: block;
    transition: transform 0.3s ease;
    font-size: 14px;
  }

  .rmci-footer-accordion > h4.active i {
    transform: rotate(180deg);
  }

  .rmci-accordion-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease-out, padding-top 0.4s ease-out, padding-bottom 0.4s ease-out;
  }

  .rmci-accordion-content.open {
    max-height: 500px; /* Safe large value */
    padding-top: 15px;
    padding-bottom: 15px;
  }

  .rmci-footer-accordion .rmci-footer-contact li {
    justify-content: flex-start;
  }

  .rmci-hmo-grid {
    gap: 20px;
    grid-template-columns: repeat(2, 1fr);
  }

  /* Resize images for mobile */
  .rmci-hmo-logo img {
    max-height: 60px;
    max-width: 120px;
  }

  .rmci-philhealth-logo img {
    max-height: 70px;
    max-width: 160px;
  }

  .rmci-hours-header img {
    width: 50px;
  }

  .rmci-footer-about .rmci-footer-logo img {
    width: 40px;
    height: 40px;
  }

  .rmci-footer-about .rmci-footer-logo h3 {
    font-size: 18px;
  }

  .rmci-accreditations-grid {
    gap: 20px;
  }

  .rmci-hmo-layout {
    flex-direction: column;
    gap: 40px;
  }
}

.rmci-btn-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>