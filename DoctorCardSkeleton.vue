<template>
  <div class="rmci-doctor-card-skeleton">
    <div class="skeleton skeleton-avatar"></div>
    <div class="skeleton-info">
      <div class="skeleton skeleton-text skeleton-name"></div>
      <div class="skeleton skeleton-text skeleton-credentials"></div>
      <div class="skeleton skeleton-text skeleton-specialty-pill"></div>
    </div>
    <div class="skeleton-actions">
      <div class="skeleton skeleton-button"></div>
      <div class="skeleton skeleton-button"></div>
    </div>
  </div>
</template>

<style scoped>
.rmci-doctor-card-skeleton {
  background-color: var(--background-color-white);
  border-radius: 16px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
  border: 1px solid #f0f4f8;
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 30px 20px;
  height: 100%; /* Ensure it stretches in the grid */
}

.skeleton {
  background-color: #e9eef2;
  position: relative;
  overflow: hidden;
}

.skeleton::after {
  content: '';
  position: absolute;
  top: 0;
  left: -150%;
  width: 150%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.6), transparent);
  animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
  100% {
    left: 150%;
  }
}

.skeleton-avatar {
  width: 140px;
  height: 140px;
  border-radius: 50%;
  margin-bottom: 15px;
}

.skeleton-info {
  padding: 0;
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 100%;
}

.skeleton-text {
  border-radius: 4px;
}

.skeleton-name { width: 70%; height: 20px; margin-bottom: 10px; }
.skeleton-credentials { width: 40%; height: 12px; margin-bottom: 10px; }
.skeleton-specialty-pill { width: 60%; height: 28px; border-radius: 50px; }

.skeleton-actions {
  margin-top: auto;
  padding-top: 25px;
  border-top: 1px solid #f0f4f8;
  display: flex;
  gap: 10px;
  width: 100%;
}

.skeleton-button {
  flex: 1;
  height: 40px;
  border-radius: 8px;
}

</style>