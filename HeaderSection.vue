<template>
    <header class="header" :class="{ 'scrolled': isScrolled, 'menu-open': isMenuOpen }">
        <div class="header_margin">
                <div class="rmci-header-container">
                    <router-link :to="{ name: 'Home' }" class="rmci-header-logo" @click="closeMenu">
                        <img src="@/assets/image/rmci-logo.png" alt="RMCI Logo">
                        <div class="rmci-header-logo-name">Rever Medical Center Inc.</div>
                    </router-link>
                    <div class="rmci-header-navbar" :class="{ 'active': isMenuOpen }">
                        <ul>
                          <li><router-link :to="{ name: 'Home' }" class="rmci-nav" @click="closeMenu">HOME</router-link></li>
                          <li><router-link :to="{ name: 'About' }" class="rmci-nav" @click="closeMenu">ABOUT</router-link></li>
                          <li><router-link :to="{ name: 'Facilities' }" class="rmci-nav" @click="closeMenu">FACILITIES</router-link></li>
                          <li><router-link :to="{ name: 'Services' }" class="rmci-nav" @click="closeMenu">SERVICES</router-link></li>
                          <li class="rmci-dropdown" :class="{ 'active': isDropdownOpen }">
                              <a href="#" class="rmci-nav" @click.prevent="toggleDropdown">
                                  PATIENT RESOURCES <i class="fa-solid fa-caret-down rmci-dropdown-icon"></i>
                              </a>
                              <ul class="rmci-dropdown-menu">
                                  <li><router-link :to="{ name: 'Pricing' }" class="rmci-dropdown-item" @click.stop="closeMenu"><i class="fa-solid fa-file-invoice-dollar"></i> SERVICE RATES</router-link></li>
                                  <li><router-link :to="{ name: 'AdmissionGuide' }" class="rmci-dropdown-item" @click.stop="closeMenu"><i class="fa-solid fa-clipboard-list"></i> ADMISSION GUIDE</router-link></li>
                              </ul>
                          </li>
                          <li><router-link :to="{ name: 'Event' }" class="rmci-nav" @click="closeMenu">EVENTS</router-link></li>
                          <li><router-link :to="{ name: 'Contact' }" class="rmci-nav" @click="closeMenu">CONTACT</router-link></li>
                          <li><a href="/doctors" @click.prevent="handleFindDoctorClick" class="rmci-highlight" @click="closeMenu"><i class="fa-solid fa-magnifying-glass"></i> FIND A DOCTOR</a></li>
                        </ul>
                    </div>
                    <button 
                        class="rmci-mobile-menu-icon" 
                        id="mobile-menu-icon" 
                        @click="toggleMenu"
                        aria-label="Toggle menu"
                        :aria-expanded="isMenuOpen.toString()">
                        <i :class="isMenuOpen ? 'fa-solid fa-times' : 'fa-solid fa-bars'"></i>
                    </button>
                </div>
            </div>
    </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';

const isMenuOpen = ref(false);

const isDropdownOpen = ref(false);

const toggleMenu = () => {
  isMenuOpen.value = !isMenuOpen.value;
};

const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
};

const closeMenu = () => {
  isMenuOpen.value = false;
  isDropdownOpen.value = false;
};

const router = useRouter();
const route = useRoute();

const handleFindDoctorClick = () => {
  closeMenu(); // Isara muna ang mobile menu

  // Kung nasa Doctors page na, i-scroll na lang pababa.
  if (route.name === 'Doctors') {
    const doctorsSection = document.getElementById('doctors-list-section');
    if (doctorsSection) {
      doctorsSection.scrollIntoView({ behavior: 'smooth' });
    }
  } else {
    // Kung wala pa, pumunta sa Doctors page na may hash para sa auto-scrolling.
    router.push({ name: 'Doctors', hash: '#doctors-list-section' });
  }
};

const isScrolled = ref(false);

const handleScroll = () => {
  isScrolled.value = window.scrollY > 50;
};

// Prevent background scrolling when mobile menu is open
watch(isMenuOpen, (isOpen) => {
  document.body.style.overflow = isOpen ? 'hidden' : '';
});

onMounted(() => {
  window.addEventListener('scroll', handleScroll);
});

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll);
});
</script>

<style scoped>
.header
{
    background-color: transparent;
    position: fixed;
    top: 0;
    right: 0;
    left: 0;
    z-index: 1000;
    box-sizing: border-box;
    padding: 15px 0;
    transition: box-shadow 0.3s ease, background-color 0.3s ease, padding 0.3s ease;
}

.header.scrolled
{
    background-color: rgba(255, 255, 255, 0.98);
    background-color: rgba(255, 255, 255, 0.85); /* More transparent */
    backdrop-filter: blur(12px); /* Glassmorphism blur effect */
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    padding: 10px 0;
}

/* Ensure header has background when menu is open on mobile to prevent transparency issues */
.header.menu-open {
    background-color: #fff;
}

.header_margin
{
    width: 1300px;
    max-width: 100%;
    padding-left: 20px;
    padding-right: 20px;
    margin: auto;
}

.rmci-header-container
{
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.rmci-header-logo
{
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
    color: var(--text-color-black);
    transition: transform 0.3s ease;
}

.rmci-header-logo img
{
    border-radius: 50%;
    width: 45px;
    height: 45px;
    transition: width 0.3s ease, height 0.3s ease;
}

.rmci-header-logo-name
{
    font-weight: 600;
    font-size: 18px;
    line-height: 1.2;
}

.rmci-header-navbar ul {
    display: flex;
    gap: 30px;
    align-items: center;
    list-style: none;
}

.rmci-header-navbar ul li {
    font-weight: 500;
    font-size: var(--wp-represent-font-size-x-small);
    font-weight: 550;
}

.rmci-header-navbar ul li a {
    color: var(--text-color-black);
    text-decoration: none;
}

.rmci-nav {
    position: relative;
    display: inline-block;
    padding: 5px 0;
}

.rmci-nav::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    height: 2px;
    width: 100%;
    background-color: var(--primary-color);
    transform: scaleX(0);
    transform-origin: right;
    transition: transform 0.3s ease-in-out;
}

.rmci-nav:hover::after,
.rmci-nav[aria-current="page"]::after {
    transform: scaleX(1);
    transform-origin: left;
}

.rmci-nav[aria-current="page"] {
    color: var(--primary-color);
    font-weight: 600;
}

/* Dropdown Styles */
.rmci-dropdown {
    position: relative;
    cursor: pointer;
}

.rmci-dropdown-icon {
    transition: transform 0.3s ease;
    margin-left: 5px;
}

.rmci-dropdown:hover .rmci-dropdown-icon,
.rmci-dropdown.active .rmci-dropdown-icon {
    transform: rotate(180deg);
}

.rmci-dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    background-color: #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 8px;
    padding: 10px 0;
    min-width: 220px;
    display: flex;
    flex-direction: column;
    gap: 0 !important;
    z-index: 1001;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

@media (min-width: 993px) {
    .rmci-dropdown:hover .rmci-dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
}

.rmci-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    color: var(--text-color-black);
    text-decoration: none;
    transition: all 0.2s ease;
}

.rmci-dropdown-item:hover {
    background-color: #f8f9fa;
    color: var(--primary-color);
    padding-left: 25px;
}

.rmci-highlight {
    background-color: var(--primary-color);
    color: var(--text-color-white);
    padding: 10px 18px;
    border-radius: 25px;
    transition: background-color 0.3s ease;
}

.rmci-highlight:hover {
    background-color: var(--button-background);
}

.rmci-highlight i {
    margin-right: 8px;
}

.rmci-mobile-menu-icon {
    display: none; /* Hidden by default, shown in media query */
    font-size: 24px;
    cursor: pointer;
}

/* --- Responsive Header --- */
@media (max-width: 992px) {
    .rmci-header-navbar {
        display: none; /* Hide the navbar by default on smaller screens */
        position: absolute;
        top: 100%; /* Position it below the header */
        left: 0;
        right: 0;
        width: 100%;
        height: calc(100vh - 70px); /* Full screen height minus header approx height */
        background-color: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 20px 0;
        border-top: 1px solid #eee;
        transform: translateX(-100%); /* Start off-screen using transform */
        transition: transform 0.3s ease-in-out; /* Animate the transform property */
        overflow-y: auto;
    }

    .rmci-header-navbar.active {
        display: flex; /* Show it when the menu is toggled */
        transform: translateX(0); /* Slide in */
    }

    .rmci-header-navbar ul {
        flex-direction: column;
        align-items: center; /* Center the list items */
        width: 100%;
        gap: 0;
    }

    .rmci-header-navbar ul li {
        width: 100%;
        text-align: center;
    }

    .rmci-header-navbar ul li.rmci-dropdown {
        display: flex;
        flex-direction: column;
        align-items: stretch;
    }

    .rmci-header-navbar ul li a {
        display: block; /* Make the whole area clickable */
        padding: 15px 30px;
        width: 100%;
        font-size: 16px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .rmci-header-navbar ul li a:hover {
        background-color: #f8f9fa;
        color: var(--primary-color);
    }

    .rmci-nav::after {
        display: none; /* Hide the underline effect on mobile nav links */
    }

    .rmci-header-navbar ul li a.rmci-highlight {
        border-radius: 0;
        width: 100%;
        display: inline-block;
        background-color: var(--primary-color);
        color: #fff;
        margin-top: 10px;
        width: calc(100% - 60px); /* Add margin on sides */
        border-radius: 8px;
        text-align: center;
        padding: 12px 0;
    }

    .rmci-header-navbar ul li a.rmci-highlight:hover {
        background-color: var(--button-background);
        color: #fff;
    }

    .rmci-mobile-menu-icon {
        display: block; /* Show the hamburger icon */
        background: none;
        border: none;
        color: var(--text-color-black);
        padding: 5px;
    }

    /* Adjust logo size for mobile */
    .rmci-header-logo img {
        width: 40px;
        height: 40px;
    }

    .rmci-header-logo-name {
        font-size: 16px;
        max-width: 200px; /* Prevent text overflow on very small screens */
    }

    .header {
        padding: 10px 0; /* Smaller padding on mobile by default */
    }

    /* Mobile Dropdown */
    .rmci-dropdown-menu {
        position: static;
        box-shadow: none;
        background-color: #f9f9f9;
        width: 100%;
        padding: 0;
        display: none !important; /* Force hide by default on mobile */
        opacity: 1;
        visibility: visible;
        transform: none;
    }

    .rmci-dropdown.active .rmci-dropdown-menu {
        display: flex !important; /* Force show when active */
    }

    /* Active state for the toggle link on mobile */
    .rmci-dropdown.active > a {
        background-color: #f0f0f0;
        color: var(--primary-color);
    }

    /* Specificity fix for dropdown items to ensure indentation works */
    .rmci-header-navbar ul li a.rmci-dropdown-item {
        padding: 15px 30px 15px 60px; /* Indented to show hierarchy */
        background-color: #f9f9f9;
        font-size: 15px;
        border-bottom: 1px solid #eee;
    }
}
</style>
