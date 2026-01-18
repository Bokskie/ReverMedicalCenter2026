<template>
  <header class="rmci-main-header" :class="{ 'menu-open': isMenuOpen }">
    <nav class="rmci-navbar">
      <div class="rmci-logo">
        <router-link :to="{ name: 'Home' }" @click="closeMenu">
          <img src="@/assets/image/logo.PNG" alt="Rever Medical Center Inc. Logo">
        </router-link>
      </div>

      <div class="rmci-nav-links-container" :class="{ 'active': isMenuOpen }">
        <ul class="rmci-nav-links">
          <li><router-link :to="{ name: 'Home' }" class="rmci-nav-link" @click="closeMenu">Home</router-link></li>
          <li><router-link :to="{ name: 'About' }" class="rmci-nav-link" @click="closeMenu">About Us</router-link></li>
          <li><router-link :to="{ name: 'Services' }" class="rmci-nav-link" @click="closeMenu">Services</router-link></li>
          <li><router-link :to="{ name: 'Doctors' }" class="rmci-nav-link" @click="closeMenu">Doctors</router-link></li>
          <li><router-link :to="{ name: 'Facilities' }" class="rmci-nav-link" @click="closeMenu">Facilities</router-link></li>
          <li><router-link :to="{ name: 'Contact' }" class="rmci-nav-link" @click="closeMenu">Contact</router-link></li>
        </ul>
      </div>

      <button 
        class="rmci-hamburger-menu" 
        @click="toggleMenu" 
        aria-label="Toggle menu" 
        :aria-expanded="isMenuOpen.toString()">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
      </button>
    </nav>
  </header>
</template>

<script setup>
import { ref } from 'vue';

const isMenuOpen = ref(false);

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};

const closeMenu = () => {
  isMenuOpen.value = false;
};
</script>

<style scoped>
.rmci-main-header {
  background-color: var(--background-color-white);
  padding: 10px 20px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  z-index: 100;
  transition: background-color 0.3s ease;
}

.rmci-navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1280px;
  margin: 0 auto;
}

.rmci-logo img {
  height: 50px;
  width: auto;
}

.rmci-nav-links {
  list-style: none;
  display: flex;
  gap: 25px;
  margin: 0;
  padding: 0;
}

.rmci-nav-link {
  text-decoration: none;
  color: var(--text-color-black);
  font-weight: 500;
  position: relative;
  padding: 5px 0;
  transition: color 0.3s ease;
}

.rmci-nav-link::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 2px;
  background-color: var(--primary-color);
  transition: width 0.3s ease;
}

.rmci-nav-link:hover,
.rmci-nav-link.router-link-exact-active {
  color: var(--primary-color);
}

.rmci-nav-link:hover::after,
.rmci-nav-link.router-link-exact-active::after {
  width: 100%;
}

/* Hamburger Menu Button */
.rmci-hamburger-menu {
  display: none; /* Hidden on desktop */
  flex-direction: column;
  justify-content: space-around;
  width: 30px;
  height: 25px;
  background: transparent;
  border: none;
  cursor: pointer;
  padding: 0;
  z-index: 10;
}

.rmci-hamburger-menu .bar {
  display: block;
  width: 100%;
  height: 3px;
  background-color: var(--text-color-black);
  border-radius: 2px;
  transition: all 0.3s ease-in-out;
}

/* --- Mobile Responsive Styles --- */
@media (max-width: 992px) {
  .rmci-nav-links-container {
    position: fixed;
    top: 70px; /* Height of the header */
    left: -100%; /* Start off-screen */
    width: 100%;
    height: calc(100vh - 70px);
    background-color: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(5px);
    transition: left 0.4s ease-in-out;
    padding-top: 40px;
  }

  .rmci-nav-links-container.active {
    left: 0; /* Slide in */
  }

  .rmci-nav-links {
    flex-direction: column;
    align-items: center;
    gap: 20px;
  }

  .rmci-nav-link {
    font-size: 24px;
  }

  .rmci-hamburger-menu {
    display: flex; /* Show on mobile */
  }
}

/* Hamburger Animation when active */
.rmci-main-header.menu-open .rmci-hamburger-menu .bar:nth-child(1) {
  transform: translateY(11px) rotate(45deg);
}

.rmci-main-header.menu-open .rmci-hamburger-menu .bar:nth-child(2) {
  opacity: 0;
}

.rmci-main-header.menu-open .rmci-hamburger-menu .bar:nth-child(3) {
  transform: translateY(-11px) rotate(-45deg);
}

/* Adjust main content padding to avoid being overlapped by the fixed header */
/* You should place this in your main App.vue or a global CSS file */
/*
  #app > main {
    padding-top: 70px;
  }
*/
</style>