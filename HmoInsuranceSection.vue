<template>
    <div>
        <section class="rmci-hmo-page-container">
            <div class="rmci-hmo-header-container">
                <h1 class="rmci-hmo-header">Accredited HMO & Insurance</h1>
                <p class="rmci-hmo-paragraph">We partner with leading Health Maintenance Organizations and insurance providers to make your healthcare experience seamless and cashless.</p>
            </div>

            <div class="rmci-hmo-grid">
                <div v-for="partner in partners" :key="partner.name" class="rmci-hmo-card">
                    <div class="rmci-hmo-logo-container">
                        <!-- In a real application, replace src with actual logo paths -->
                        <img :src="partner.logoUrl" :alt="partner.name" class="rmci-hmo-logo">
                    </div>
                    <div class="rmci-hmo-name">{{ partner.name }}</div>
                </div>
            </div>

            <div class="rmci-hmo-footer">
                <i class="fa-solid fa-circle-info"></i>
                <p>Approval for coverage is subject to the terms and conditions of your specific health plan. For verification, please present your card at our information desk or contact us beforehand.</p>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const partners = ref([
    { name: 'Maxicare', logoUrl: 'https://placehold.co/300x150/png?text=Maxicare' },
    { name: 'Intellicare', logoUrl: 'https://placehold.co/300x150/png?text=Intellicare' },
    { name: 'PhilCare', logoUrl: 'https://placehold.co/300x150/png?text=PhilCare' },
    { name: 'Medicard', logoUrl: 'https://placehold.co/300x150/png?text=Medicard' },
    { name: 'ValuCare', logoUrl: 'https://placehold.co/300x150/png?text=ValuCare' },
    { name: 'Caritas Health', logoUrl: 'https://placehold.co/300x150/png?text=Caritas' },
    { name: 'Cocolife', logoUrl: 'https://placehold.co/300x150/png?text=Cocolife' },
    { name: 'Etiqa', logoUrl: 'https://placehold.co/300x150/png?text=Etiqa' },
    { name: 'Pacific Cross', logoUrl: 'https://placehold.co/300x150/png?text=Pacific+Cross' },
    { name: 'Avega', logoUrl: 'https://placehold.co/300x150/png?text=Avega' },
    { name: 'Generali', logoUrl: 'https://placehold.co/300x150/png?text=Generali' },
    { name: 'Insular Health', logoUrl: 'https://placehold.co/300x150/png?text=Insular' },
]);
</script>

<style scoped>
.rmci-hmo-page-container {
    --primary-color: #34bdde;
    --text-color-black: #1a1a1a;
    --text-color-gray: #666;
    --text-color-white: #fff;
    padding: 80px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.rmci-hmo-header-container {
    text-align: center;
    margin-bottom: 50px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.rmci-hmo-header {
    font-size: var(--wp-represent-font-size-x-large, 2.5rem);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-hmo-paragraph {
    font-size: var(--wp-represent-font-size-normal, 1rem);
    color: var(--text-color-gray);
    line-height: 1.6;
}

.rmci-hmo-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.rmci-hmo-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 1px solid #eee;
}

.rmci-hmo-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(52, 189, 223, 0.15);
    border-color: var(--primary-color);
}

.rmci-hmo-logo-container {
    width: 100%;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    padding: 10px;
}

.rmci-hmo-logo {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
    filter: grayscale(100%);
    opacity: 0.7;
    transition: all 0.3s ease;
}

.rmci-hmo-card:hover .rmci-hmo-logo {
    filter: grayscale(0%);
    opacity: 1;
}

.rmci-hmo-name {
    font-weight: 600;
    color: var(--text-color-black);
    font-size: 16px;
    text-align: center;
}

.rmci-hmo-footer {
    max-width: 800px;
    margin: 60px auto 0;
    padding: 20px;
    background-color: #eaf8fb;
    border-radius: 8px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
    color: var(--text-color-gray);
    border: 1px solid rgba(52, 189, 223, 0.2);
}

.rmci-hmo-footer i {
    color: var(--primary-color);
    font-size: 20px;
    margin-top: 3px;
}

.rmci-hmo-footer p {
    margin: 0;
    font-size: 15px;
    line-height: 1.5;
}

@media (max-width: 768px) {
    .rmci-hmo-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    
    .rmci-hmo-card {
        padding: 20px 10px;
    }
    
    .rmci-hmo-logo-container {
        height: 80px;
    }
}

@media (max-width: 480px) {
    .rmci-hmo-grid {
        grid-template-columns: 1fr;
    }
}
</style>