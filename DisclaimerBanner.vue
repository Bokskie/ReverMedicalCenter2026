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
  if (localStorage.getItem('rmci_disclaimer_accepted') !== 'true') {
    // Use a short delay to ensure the page has loaded before showing the banner
    setTimeout(() => {
      showBanner.value = true;
    }, 500);
  }
});

const acceptDisclaimer = () => {
  if (isAgreed.value) {
    // Save the acceptance to localStorage
    localStorage.setItem('rmci_disclaimer_accepted', 'true');
    showBanner.value = false;
  }
};
</script>

<style scoped>
.disclaimer-banner-overlay {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  background-color: rgba(10, 37, 64, 0.95); /* Semi-transparent dark blue */
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  color: #f0f0f0;
  z-index: 3000;
  padding: 20px;
  box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.2);
  border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.disclaimer-banner-content {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  gap: 25px;
}

.disclaimer-icon {
  font-size: 40px;
  color: var(--primary-color);
}

.disclaimer-text h3 {
  font-size: 18px;
  font-weight: 600;
  color: #fff;
  margin: 0 0 5px 0;
}

.disclaimer-text p {
  font-size: 14px;
  line-height: 1.6;
  margin: 0;
  color: #ccc;
}

.disclaimer-text a {
  color: var(--primary-color);
  text-decoration: underline;
  font-weight: 500;
}

.disclaimer-actions {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 15px;
  margin-left: auto;
}

.disclaimer-checkbox {
  display: flex;
  align-items: center;
  gap: 8px;
}

.disclaimer-checkbox label {
  font-size: 13px;
  cursor: pointer;
  color: #bbb;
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
  transform: translateY(100%);
}

@media (max-width: 768px) {
  .disclaimer-banner-content {
    flex-direction: column;
    text-align: center;
  }
  .disclaimer-actions {
    margin-left: 0;
    width: 100%;
  }
}
</style>
