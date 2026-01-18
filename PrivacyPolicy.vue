<template>
  <div class="main">
    <div class="main_margin">
      <div class="rmci-privacy-policy-container">
        <div class="rmci-section-header">
          <h1 class="rmci-section-header-title">Privacy Policy</h1>
          <p>Last Updated: {{ lastUpdated }}</p>
        </div>

        <div class="rmci-details-layout">
          <!-- Sidebar Component -->
          <LegalSidebar :sections="policySections" :active-section="activeSection"/>

          <!-- Policy Content -->
          <div class="details-content">
            <section v-for="section in policySections" :key="section.id" :id="section.id" class="content-section" :ref="setSectionElement">
              <h2 class="content-header">{{ section.title }}</h2>
              <div class="content-paragraph" v-html="section.content"></div>
            </section>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import LegalSidebar from './LegalSidebar.vue';
import { useScrollSpy } from './useScrollSpy.js';

const lastUpdated = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

const policySections = ref([
  {
    id: 'introduction',
    title: '1. Introduction',
    content: `Welcome to Rever Medical Center Inc. ("RMCI", "we", "our", "us"). We are committed to protecting your privacy and handling your personal data in an open and transparent manner. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website, including any other media form, media channel, mobile website, or mobile application related or connected thereto.`
  },
  {
    id: 'information-collection',
    title: '2. Information We Collect',
    content: `We may collect personal identification information from you in a variety of ways, including, but not limited to, when you:
      <ul>
        <li>Fill out an appointment request form.</li>
        <li>Submit a review or feedback through our "Leave a Review" form.</li>
        <li>Contact us via our contact forms or email.</li>
      </ul>
      The information we may collect includes your name, email address, phone number, location, and any other information you voluntarily provide to us.`
  },
  {
    id: 'use-of-information',
    title: '3. How We Use Your Information',
    content: `Having accurate information about you permits us to provide you with a smooth, efficient, and customized experience. Specifically, we may use information collected about you via the Site to:
      <ul>
        <li>Facilitate appointment scheduling and confirmations.</li>
        <li>Send you an auto-reply confirmation for your submissions.</li>
        <li>Display your reviews (name, location, and message) on our website's testimonial section.</li>
        <li>Improve our website, services, and customer support.</li>
        <li>Respond to your inquiries and offer support.</li>
      </ul>`
  },
  {
    id: 'cookie-policy',
    title: '4. Cookie Policy',
    content: `Our website uses "cookies" to enhance user experience. A cookie is a small file placed on your device. We use cookies for functionality and analytics purposes. For instance, we use <strong>sessionStorage</strong> to remember your acceptance of our disclaimer so it does not appear on every page during a single session. You can instruct your browser to refuse all cookies or to indicate when a cookie is being sent. However, if you do not accept cookies, you may not be able to use some portions of our Service.`
  },
  {
    id: 'data-security',
    title: '5. Data Security',
    content: `We use administrative, technical, and physical security measures to help protect your personal information. While we have taken reasonable steps to secure the personal information you provide to us, please be aware that despite our efforts, no security measures are perfect or impenetrable, and no method of data transmission can be guaranteed against any interception or other type of misuse.`
  },
  {
    id: 'user-rights',
    title: '6. Your Rights',
    content: `In accordance with the Data Privacy Act of 2012, you have the right to access, correct, and request the deletion of your personal data. If you wish to exercise these rights, or if you have submitted a review that you would like to be removed from our website, please contact us using the information below.`
  },
  {
    id: 'changes-to-policy',
    title: '7. Changes to This Privacy Policy',
    content: `We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last Updated" date. You are advised to review this Privacy Policy periodically for any changes.`
  },
  {
    id: 'contact-us',
    title: '8. Contact Us',
    content: `If you have any questions or concerns about this Privacy Policy, please contact us at: <br><strong>Email:</strong> <a href="mailto:revermedicalcenter.hr1@gmail.com">revermedicalcenter.hr1@gmail.com</a>`
  }
]);

// --- Sidebar Scrolling Logic ---
const TOP_OFFSET = 120; // Match sticky header height + extra space
const { activeSection, setSectionElement } = useScrollSpy(policySections, TOP_OFFSET);
</script>

<style scoped>
.rmci-privacy-policy-container {
  padding: 60px 20px;
}

.rmci-section-header {
  text-align: center;
  margin-bottom: 50px;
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
}

.rmci-details-layout {
  display: flex;
  gap: 50px;
  align-items: flex-start;
  max-width: 1200px;
  margin: 0 auto;
}
 
.details-content {
  flex: 1;
  min-width: 0;
}

.content-section {
  margin-bottom: 40px;
  scroll-margin-top: 120px; /* Match TOP_OFFSET */
}

.content-header {
  font-size: 24px;
  font-weight: 600;
  color: var(--text-color-black);
  margin-bottom: 15px;
  padding-bottom: 10px;
  border-bottom: 1px solid #e0e0e0;
}

.content-paragraph {
  font-size: var(--wp-represent-font-size-normal);
  line-height: 1.8;
  color: var(--text-color-gray);
}

.content-paragraph :deep(ul) {
  list-style-position: outside;
  padding-left: 20px;
  margin-top: 15px;
  margin-bottom: 15px;
}

.content-paragraph :deep(li) {
  margin-bottom: 10px;
}

.content-paragraph :deep(a) {
  color: var(--primary-color);
  text-decoration: none;
}
.content-paragraph :deep(a:hover) {
  text-decoration: underline;
}

@media (max-width: 992px) {
  .rmci-details-layout {
    flex-direction: column;
  }

  .details-sidebar { /* This style is now in LegalSidebar.vue, but we keep the media query here for layout context */
    position: static;
    width: 100%;
    text-align: center;
    margin-bottom: 40px;
  }

  .details-sidebar .details-nav ul {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 10px;
    justify-content: flex-start;
  }

  .details-sidebar .details-nav ul li a { /* This style is now in LegalSidebar.vue */
    padding: 8px 15px;
    border: 1px solid #e0e0e0;
    border-radius: 20px;
    font-size: 14px;
    white-space: nowrap;
    border-left: none; /* Remove left border on mobile */
  }

  .details-sidebar .details-nav ul li a.active { /* This style is now in LegalSidebar.vue */
    background-color: var(--primary-color);
    color: var(--text-color-white);
    border-color: var(--primary-color);
    padding-left: 15px;
  }
}
</style>
