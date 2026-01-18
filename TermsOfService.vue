<template>
  <div class="main">
    <div class="main_margin">
      <div class="rmci-legal-page-container">
        <div class="rmci-section-header">
          <h1 class="rmci-section-header-title">Terms of Service</h1>
          <p>Last Updated: {{ lastUpdated }}</p>
        </div>

        <div class="rmci-details-layout">
          <!-- Sidebar Component -->
          <LegalSidebar :sections="termsSections" :active-section="activeSection"/>

          <!-- Policy Content -->
          <div class="details-content">
            <section v-for="section in termsSections" :key="section.id" :id="section.id" class="content-section" :ref="setSectionElement">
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
import { useScrollSpy } from './useScrollSpy.js';
import LegalSidebar from './LegalSidebar.vue';

const lastUpdated = new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

const termsSections = ref([
  {
    id: 'agreement',
    title: '1. Agreement to Terms',
    content: `By accessing and using the Rever Medical Center Inc. ("RMCI") website, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by these terms, please do not use this site.`
  },
  {
    id: 'medical-disclaimer',
    title: '2. Medical Disclaimer',
    content: `The information provided on this website, including but not limited to text, graphics, images, and other material, is for informational purposes only. It is not intended to be a substitute for professional medical advice, diagnosis, or treatment. Always seek the advice of your physician or other qualified health provider with any questions you may have regarding a medical condition. Never disregard professional medical advice or delay in seeking it because of something you have read on this website.`
  },
  {
    id: 'use-of-site',
    title: '3. Use of the Site',
    content: `You agree to use this site for lawful purposes only. You are prohibited from using the site:
      <ul>
        <li>For any unlawful purpose.</li>
        <li>To solicit others to perform or participate in any unlawful acts.</li>
        <li>To violate any international, federal, provincial, or state regulations, rules, laws, or local ordinances.</li>
        <li>To infringe upon or violate our intellectual property rights or the intellectual property rights of others.</li>
        <li>To submit false or misleading information, such as in appointment or review forms.</li>
      </ul>`
  },
  {
    id: 'intellectual-property',
    title: '4. Intellectual Property',
    content: `The Service and its original content, features, and functionality are and will remain the exclusive property of Rever Medical Center Inc. and its licensors. The content is protected by copyright, trademark, and other laws of the Philippines. Our trademarks and trade dress may not be used in connection with any product or service without the prior written consent of RMCI.`
  },
  {
    id: 'user-submissions',
    title: '5. User Submissions',
    content: `When you submit information through forms on our website (e.g., Appointment Requests, Reviews), you grant us the right to use this information for its intended purpose, such as scheduling or displaying testimonials. You are responsible for the accuracy and legality of the information you provide. For reviews, you agree that your name, location, and message may be publicly displayed.`
  },
  {
    id: 'limitation-of-liability',
    title: '6. Limitation of Liability',
    content: `In no event shall Rever Medical Center Inc., nor its directors, employees, partners, agents, suppliers, or affiliates, be liable for any indirect, incidental, special, consequential or punitive damages, including without limitation, loss of profits, data, use, goodwill, or other intangible losses, resulting from your access to or use of or inability to access or use the Service.`
  },
  {
    id: 'changes-to-terms',
    title: '7. Changes to These Terms',
    content: `We reserve the right, at our sole discretion, to modify or replace these Terms at any time. We will notify you of any changes by posting the new Terms of Service on this page and updating the "Last Updated" date. It is your responsibility to review this page periodically for changes.`
  },
  {
    id: 'contact-us',
    title: '8. Contact Us',
    content: `If you have any questions about these Terms, please contact us at: <br><strong>Email:</strong> <a href="mailto:revermedicalcenter.hr1@gmail.com">revermedicalcenter.hr1@gmail.com</a>`
  }
]);

// --- Sidebar Scrolling Logic ---
const TOP_OFFSET = 120;
const { activeSection, setSectionElement } = useScrollSpy(termsSections, TOP_OFFSET);
</script>

<style scoped>
/* Reusing styles from PrivacyPolicy.vue for consistency */
.rmci-legal-page-container {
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
  scroll-margin-top: 120px;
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
    border-left: none;
  }

  .details-sidebar .details-nav ul li a.active { /* This style is now in LegalSidebar.vue */
    background-color: var(--primary-color);
    color: var(--text-color-white);
    border-color: var(--primary-color);
    padding-left: 15px;
  }
}
</style>