<template>
  <transition name="banner-fade">
    <div v-if="showBanner" class="disclaimer-banner-overlay">
      <div class="disclaimer-banner-content">
        <div class="disclaimer-icon">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="disclaimer-text">
          <h3>Disclaimer & Cookie Policy</h3>
          <p>
            This website uses cookies to enhance user experience and for analytics purposes. The information provided on this site is for general informational purposes only and is not a substitute for professional medical advice. By continuing to use this site, you acknowledge our
            <router-link :to="{ name: 'PrivacyPolicy' }" @click="acceptDisclaimer">Privacy Policy</router-link>.
          </p>
        </div>
        <div class="disclaimer-actions">
          <div class="disclaimer-checkbox">
            <input type="checkbox" id="agree-checkbox" v-model="isAgreed" />
            <label for="agree-checkbox">I understand and agree to the terms.</label>
          </div>
          <button @click="acceptDisclaimer" :disabled="!isAgreed" class="rmci-button">
            Accept & Continue
          </button>
        </div>
      </div>
    </div>
  </transition>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const showBanner = ref(false);
const isAgreed = ref(false);

onMounted(() => {
  // Check if the user has already accepted the disclaimer
  const hasAccepted = sessionStorage.getItem('rmci_disclaimer_accepted') === 'true';
  if (!hasAccepted) {
    // Use a short delay to ensure the page has loaded before showing the banner
    setTimeout(() => {
      document.body.style.overflow = 'hidden'; // Prevent background scrolling
      showBanner.value = true;
    }, 500);
  }
});

const acceptDisclaimer = () => {
  if (isAgreed.value) {
    // Save the acceptance to localStorage
    sessionStorage.setItem('rmci_disclaimer_accepted', 'true');
    showBanner.value = false;
    document.body.style.overflow = ''; // Re-enable scrolling
  }
};
</script>

<style scoped>
.disclaimer-banner-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(10, 37, 64, 0.85); /* Slightly more transparent */
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  z-index: 3000;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.disclaimer-banner-content {
  background-color: var(--background-color-white);
  color: var(--text-color-gray);
  max-width: 550px;
  width: 100%;
  padding: 30px 35px;
  border-radius: 15px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
  text-align: center;
}

.disclaimer-icon {
  margin: 0 auto 15px auto;
  font-size: 40px;
  color: var(--primary-color);
}

.disclaimer-text h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-color-black);
  margin: 0 0 5px 0;
}

.disclaimer-text p {
  font-size: 14px;
  line-height: 1.6;
  margin: 0 0 25px 0;
}

.disclaimer-text a {
  color: var(--primary-color);
  text-decoration: underline;
  font-weight: 500;
}

.disclaimer-actions {
  display: flex;
  flex-direction: column;
  align-items: stretch; /* Make button full-width */
  gap: 15px;
}

.disclaimer-checkbox {
  display: flex;
  align-items: center;
  gap: 8px;
}

.disclaimer-checkbox label {
  font-size: 13px;
  cursor: pointer;
  color: var(--text-color-gray);
}

.disclaimer-actions .rmci-button {
  padding: 10px 20px;
  white-space: nowrap;
}

.disclaimer-actions .rmci-button:disabled {
  background-color: #555;
  cursor: not-allowed;
  opacity: 0.6;
}

/* Transition Styles */
.banner-fade-enter-active,
.banner-fade-leave-active {
  transition: opacity 0.5s ease, transform 0.5s ease;
}

.banner-fade-enter-from,
.banner-fade-leave-to {
  opacity: 0;
  transform: scale(0.95);
}

@media (max-width: 768px) {
  /* No specific changes needed anymore as it's already mobile-friendly */
}
</style>
