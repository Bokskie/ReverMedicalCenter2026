<template>
  <aside class="details-sidebar">
    <nav class="details-nav">
      <ul>
        <li v-for="section in sections" :key="section.id">
          <a 
            :href="'#' + section.id" 
            :class="{ active: activeSection === section.id }"
            @click.prevent="scrollToSection(section.id)"
          >
            {{ section.title }}
          </a>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<script setup>
// eslint-disable-next-line no-undef
defineProps({
  sections: {
    type: Array,
    required: true,
  },
  activeSection: {
    type: String,
    required: true,
  }
});

const scrollToSection = (id) => {
  const element = document.getElementById(id);
  if (element) {
    element.scrollIntoView({ behavior: 'smooth' });
  }
};
</script>

<style scoped>
/* --- STYLES COPIED DIRECTLY FROM PrivacyPolicy.vue --- */
.details-sidebar {
  flex: 0 0 250px;
  position: sticky;
  top: 120px; /* Match scroll-margin-top */
  align-self: flex-start;
}

.details-sidebar .details-nav ul {
  list-style: none;
  padding: 0;
}

.details-sidebar .details-nav ul li a {
  display: block;
  padding: 10px 15px;
  color: var(--text-color-gray);
  text-decoration: none;
  border-left: 3px solid transparent;
  transition: all 0.2s ease;
  font-size: 15px;
}

.details-sidebar .details-nav ul li a:hover {
  color: var(--text-color-black);
  background-color: #f5f5f5;
}

.details-sidebar .details-nav ul li a.active {
  color: var(--primary-color);
  font-weight: 600;
  border-left-color: var(--primary-color);
  background-color: #f0f8ff;
  transform: translateX(5px);
}

@media (max-width: 992px) {
  .details-sidebar {
    position: static;
    width: 100%;
    text-align: center;
    margin-bottom: 40px;
  }
  /* Add other responsive styles if needed, they are already in the parent component */
}
</style>