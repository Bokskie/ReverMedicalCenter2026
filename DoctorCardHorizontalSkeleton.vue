<template>
  <div class="rmci-doctor-card-horizontal-skeleton">
    <div class="skeleton skeleton-image"></div>
    <div class="skeleton-info">
      <div class="skeleton skeleton-text skeleton-title"></div>
      <div class="skeleton skeleton-text skeleton-subtitle"></div>
      <div class="skeleton skeleton-text"></div>
      <div class="skeleton skeleton-text skeleton-text-short"></div>
    </div>
    <div class="skeleton-actions">
        <div class="skeleton skeleton-button"></div>
        <div class="skeleton skeleton-button"></div>
    </div>
  </div>
</template>

<style scoped>
.rmci-doctor-card-horizontal-skeleton {
  display: flex;
  border: 1px solid #e1e4e8;
  border-radius: 8px;
  padding: 25px;
  margin-bottom: 20px;
  background: white;
  overflow: hidden;
}

.skeleton {
  background-color: #eef2f7;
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
  background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
  animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
  100% {
    left: 150%;
  }
}

.skeleton-image {
  width: 140px;
  height: 140px;
  flex-shrink: 0;
  margin-right: 30px;
  border-radius: 50%;
}

.skeleton-info {
  flex: 1;
  padding-right: 20px;
}

.skeleton-actions {
    display: flex;
    flex-direction: column;
    gap: 10px;
    justify-content: center;
    min-width: 180px;
    border-left: 1px solid #eee;
    padding-left: 25px;
}

.skeleton-text {
  border-radius: 4px;
  height: 1em;
  margin-bottom: 15px;
}

.skeleton-title { width: 70%; height: 24px; margin-bottom: 10px; }
.skeleton-subtitle { width: 50%; height: 16px; margin-bottom: 20px; }
.skeleton-text-short { width: 80%; }

.skeleton-button {
    height: 45px;
    width: 100%;
    border-radius: 5px;
}

@media (max-width: 992px) {
    .skeleton-actions {
        border-left: none;
        padding-left: 0;
    }
}
</style>