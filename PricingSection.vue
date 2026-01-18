<template>
    <div>
        <section class="rmci-pricing-page-container">
            <div class="rmci-pricing-header-container">
                <h1 class="rmci-pricing-header">Service Rates</h1>
                <p class="rmci-pricing-paragraph">Transparent rates for our key medical services. Select services to see your estimated total.</p>
                <div class="rmci-pricing-disclaimer">
                    <i class="fa-solid fa-circle-info"></i>
                    <p>Rates are subject to change without prior notice. The final bill may vary depending on the actual services rendered.</p>
                </div>
            </div>

            <div class="rmci-pricing-layout">
                <!-- Main Content with Service List -->
                <div class="rmci-pricing-main-content">
                    <!-- Filter Buttons -->
                    <div class="rmci-pricing-filter-buttons">
                        <button 
                            v-for="button in filterButtons" 
                            :key="button.filter"
                            class="rmci-pricing-filter-btn"
                            :class="{ active: activeFilter === button.filter }"
                            @click="activeFilter = button.filter">
                            {{ button.label }}
                        </button>
                    </div>

                    <!-- Search Bar -->
                    <div class="rmci-pricing-search-container">
                        <div class="rmci-search-bar">
                            <label for="rmci-pricingSearchInput" class="rmci-visually-hidden">Search for a service</label>
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" id="rmci-pricingSearchInput" placeholder="Search for a service or test..." v-model="searchTerm">
                        </div>
                    </div>

                    <!-- ARIA Live Region for screen reader announcements -->
                    <div class="rmci-visually-hidden" aria-live="polite" aria-atomic="true">
                        {{ liveRegionMessage }}
                    </div>

                    <!-- Pricing Content -->
                    <div class="rmci-pricing-content-container">
                        <div v-for="(categoryData, categoryName) in groupedServices" :key="categoryName" class="rmci-pricing-category">
                            <h2 class="rmci-pricing-category-header">{{ categoryName }}</h2>
                            <table class="rmci-pricing-table">
                                <thead>
                                    <tr>
                                        <th scope="col" class="rmci-col-checkbox"></th>
                                        <th scope="col" class="sortable rmci-col-service" @click="setSort('name')">
                                            Service
                                            <i v-if="sortKey === 'name' && sortDirection === 'asc'" class="fa-solid fa-arrow-up-a-z"></i>
                                            <i v-if="sortKey === 'name' && sortDirection === 'desc'" class="fa-solid fa-arrow-down-z-a"></i>
                                        </th>
                                        <th scope="col" class="sortable rmci-col-price" @click="setSort('price')">
                                            Price (PHP)
                                            <i v-if="sortKey === 'price' && sortDirection === 'asc'" class="fa-solid fa-arrow-up-1-9"></i>
                                            <i v-if="sortKey === 'price' && sortDirection === 'desc'" class="fa-solid fa-arrow-down-9-1"></i>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(services, subcategory) in categoryData" :key="subcategory">
                                        <tr class="rmci-pricing-subheader-row">
                                            <th :id="subcategory.replace(/\s+/g, '-') + '-header'" scope="rowgroup" colspan="3">{{ subcategory }}</th>
                                        </tr>
                                        <tr v-for="service in services" :key="service.id" @click="toggleServiceSelection(service.id)" class="rmci-clickable-row">
                                            <td class="rmci-col-checkbox" data-label="Select">
                                                <input type="checkbox" :id="'service-' + service.id" :value="service.id" v-model="selectedServiceIds" @click.stop>
                                            </td>
                                            <td :headers="subcategory.replace(/\s+/g, '-') + '-header'" data-label="Service">
                                                {{ service.name }}
                                            </td>
                                            <td data-label="Price">{{ service.price }}</td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- No Results Message -->
                        <div v-if="Object.keys(groupedServices).length === 0" id="rmci-pricing-no-results" class="rmci-no-results-message" style="display: block;">
                            <i class="fa-solid fa-file-circle-question"></i>
                            <h3>No Services Found</h3>
                            <p>We couldn't find any services matching your search. Please try a different term.</p>
                        </div>

                        <!-- Pagination Controls -->
                        <div v-if="totalPages > 1" class="rmci-pagination-container">
                            <button @click="changePage(currentPage - 1)" :disabled="currentPage === 1" class="rmci-pagination-btn">
                                &laquo; Prev
                            </button>
                            <span v-for="page in paginationRange" :key="page">
                                <button v-if="page !== '...'" @click="changePage(page)" :class="['rmci-pagination-btn', { active: currentPage === page }]">
                                    {{ page }}
                                </button>
                                <span v-else class="rmci-pagination-ellipsis">...</span>
                            </span>
                            <button @click="changePage(currentPage + 1)" :disabled="currentPage === totalPages" class="rmci-pagination-btn">
                                Next &raquo;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Toggle Button -->
                <button 
                    class="rmci-mobile-calc-toggle" 
                    @click="isMobileCalculatorOpen = true"
                >
                    <div class="rmci-calc-toggle-content">
                        <i class="fa-solid fa-receipt"></i>
                        <span class="rmci-calc-count" v-if="selectedServices.length > 0">{{ selectedServices.length }}</span>
                    </div>
                    <span class="rmci-calc-text">View Selected</span>
                </button>

                <!-- Sidebar for Total Calculation -->
                <aside class="rmci-pricing-sidebar" :class="{ 'mobile-open': isMobileCalculatorOpen, 'desktop-fullscreen': isFullScreen }">
                    <div class="rmci-sidebar-backdrop" @click="closeCalculator"></div>
                    <div class="rmci-sidebar-content-wrapper">
                        <button class="rmci-mobile-close-btn" @click="closeCalculator">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                        <div class="rmci-total-calculator">
                            <div class="rmci-calculator-header">
                                <h3 class="rmci-calculator-title">Selected Services</h3>
                                <button class="rmci-desktop-expand-btn" @click="toggleFullScreen" title="Toggle Full Screen View">
                                    <i class="fa-solid" :class="isFullScreen ? 'fa-compress' : 'fa-expand'"></i>
                                </button>
                            </div>
                            <div v-if="selectedServices.length > 0" class="rmci-selected-list">
                                <ul>
                                    <li v-for="service in selectedServices" :key="'selected-' + service.id">
                                        <span>{{ service.name }}</span>
                                        <span>{{ service.price }}</span>
                                    </li>
                                </ul>
                                <!-- Discount Section -->
                                <div class="rmci-discount-section">
                                    <h4 class="rmci-discount-title">Apply Discount</h4>
                                    <div class="rmci-discount-options">
                                        <label v-for="discount in discounts" :key="discount.value" class="rmci-discount-label">
                                            <input type="radio" :value="discount.value" v-model="selectedDiscount">
                                            <span>{{ discount.label }}</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="rmci-total-summary">
                                    <!-- Subtotal -->
                                    <div class="rmci-summary-row">
                                        <span>Subtotal</span>
                                        <span>₱{{ totalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</span>
                                    </div>
                                    <div class="rmci-summary-row send-out-fee" v-if="sendOutFee > 0">
                                        <span class="rmci-fee-label-with-tooltip">
                                            Send Out Fee
                                            <i class="fa-solid fa-circle-info"></i>
                                            <span class="rmci-tooltip-text">This fee applies to tests processed by a third-party laboratory.</span>
                                        </span>
                                        <span>₱{{ sendOutFee.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</span>
                                    </div>
                                    <!-- Discount Applied -->
                                    <div class="rmci-summary-row discount" v-if="selectedDiscount !== 'none'">
                                        <span>Discount ({{ selectedDiscountLabel }})</span>
                                        <span>- ₱{{ discountAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</span>
                                    </div>
                                    <!-- Grand Total -->
                                    <div class="rmci-total-row">
                                        <div class="rmci-total-label">Estimated Total</div>
                                        <div class="rmci-total-price">₱{{ finalPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) }}</div>
                                    </div>
                                </div>
                                <button @click="resetSelection" class="rmci-reset-button">
                                    <i class="fa-solid fa-rotate-left"></i> Reset Selection
                                </button>
                            </div>
                            <div v-else class="rmci-no-selection">
                                <i class="fa-solid fa-hand-pointer"></i>
                                <p>Check the box next to a service to add it to your list.</p>
                            </div>
                        </div>
                        <div class="rmci-sidebar-contact">
                            <router-link to="/contact" class="rmci-contact-button">
                                <i class="fa-solid fa-envelope"></i> Have Questions? Contact Us
                            </router-link>
                        </div>
                        <div class="rmci-sidebar-disclaimer">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Rates are subject to change without prior notice.</span>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';

// --- State for Calculator ---
const selectedServiceIds = ref([]);
const selectedDiscount = ref('none'); // 'none', 'senior', 'pwd', 'pregnant'
const isMobileCalculatorOpen = ref(false);
const isFullScreen = ref(false);

// --- Original State Variables ---
const allServices = ref([
    // Clinical Chemistry
    { id: 1, name: 'FASTING BLOOD SUGAR (FBS)', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 2, name: 'RANDOM BLOOD SUGAR (RBS)', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 3, name: '2 HOURS POST PRANDIAL', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 4, name: 'CREATININE - SERUM', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 5, name: 'URIC ACID (BUA)', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 6, name: 'UREA (BUN)', price: '₱ 210.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 7, name: 'TOTAL CHOLESTEROL', price: '₱ 195.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 8, name: 'LIPID PROFILE', price: '₱ 990.10', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 9, name: 'SGPT/ALT', price: '₱ 290.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 10, name: 'SGOT/AST', price: '₱ 290.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 11, name: 'SODIUM', price: '₱ 360.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 12, name: 'POTASSIUM', price: '₱ 360.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 13, name: 'HBA1C', price: '₱ 950.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 14, name: 'BILIRUBIN PANEL (SEND OUT)', price: '₱ 565.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 15, name: 'ARTERIAL BLOOD GAS (SEND OUT)', price: '₱ 1,950.05', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 16, name: 'CHLORIDE', price: '₱ 360.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 17, name: 'AMYLASE (SEND OUT)', price: '₱ 695.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 18, name: 'CALCIUM, TOTAL', price: '₱ 360.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 19, name: 'IONIZED CALCIUM', price: '₱ 900.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 20, name: 'LDH SERUM (SEND OUT)', price: '₱ 765.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 21, name: 'PHOSPHOROUS (SEND OUT)', price: '₱ 340.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 22, name: 'ALKALINE PHOSPHATASE (ALP)', price: '₱ 480.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 23, name: 'ALBUMIN', price: '₱ 245.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 24, name: 'URINE SODIUM', price: '₱ 315.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 25, name: 'URINE POTASSIUM', price: '₱ 435.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 26, name: 'IRON (SEND-OUT)', price: '₱ 520.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 27, name: 'TOTAL IRON BINDING CAPACITY', price: '₱ 950.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 28, name: 'TOTAL PROTEIN - SERUM (SEND OUT)', price: '₱ 245.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 29, name: 'CREATININE', price: '₱ 338.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 30, name: 'TOTAL PROTEIN (SEND OUT)', price: '₱ 400.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 31, name: 'MAGNESIUM (SEND OUT)', price: '₱ 335.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },
    { id: 32, name: 'TPAG (SEND OUT)', price: '₱ 455.00', category: 'laboratory', subcategory: 'Clinical Chemistry' },

    // Hematology
    { id: 33, name: 'CBC w/ PLT', price: '₱ 155.05', category: 'laboratory', subcategory: 'Hematology' },
    { id: 34, name: 'ABO RH TYPING (BLOOD TYPING)', price: '₱ 255.05', category: 'laboratory', subcategory: 'Hematology' },
    { id: 35, name: 'CLOTTING TIME/BLEEDING TIME (CT/BT)', price: '₱ 135.05', category: 'laboratory', subcategory: 'Hematology' },
    { id: 36, name: 'RETICULOCYTE COUNT (SEND OUT)', price: '₱ 205.00', category: 'laboratory', subcategory: 'Hematology' },
    { id: 37, name: 'ERYTHROCYTE SEDIMENTATION RATE (ESR)', price: '₱ 340.05', category: 'laboratory', subcategory: 'Hematology' },
    { id: 38, name: 'PERIPHERAL BLOOD SMEAR (PBS) (SEND OUT)', price: '₱ 365.05', category: 'laboratory', subcategory: 'Hematology' },
    { id: 39, name: 'PROTHROMBIN TIME (PT/PTPΑ) (SEND OUT)', price: '₱ 623.00', category: 'laboratory', subcategory: 'Hematology' },
    { id: 40, name: 'APTT (SEND OUT)', price: '₱ 695.00', category: 'laboratory', subcategory: 'Hematology' },

    // Clinical Microscopy
    { id: 41, name: 'URINALYSIS (U/A)', price: '₱ 100.05', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 42, name: 'FECALYSIS (S/E)', price: '₱ 105.05', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 43, name: 'PREGNANCY TEST - URINE', price: '₱ 330.05', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 44, name: 'URINE RBC MORPHOLOGY', price: '₱ 95.05', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 45, name: 'MICRAL TEST (SEND OUT)', price: '₱ 325.00', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 46, name: 'OCCULT BLOOD', price: '₱ 180.05', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 47, name: 'SEMENALYSIS (SEND OUT)', price: '₱ 665.10', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 48, name: 'URINE KETONES', price: '₱ 335.00', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 49, name: 'URINE SODIUM', price: '₱ 315.00', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 50, name: 'URINALYSIS 10 PARA', price: '₱ 150.00', category: 'laboratory', subcategory: 'Clinical Microscopy' },
    { id: 51, name: 'H.PYLORI', price: '₱ 775.00', category: 'laboratory', subcategory: 'Clinical Microscopy' },

    // Immunoserology
    { id: 52, name: 'COVID-19 RAPID ANTIGEN TEST', price: '₱ 724.80', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 53, name: 'THYROID STIMULATING HORMONE (TSH)', price: '₱ 1,000.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 54, name: 'THYROXINE (T4)', price: '₱ 930.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 55, name: 'TRIIODOTHYRONINE (T3)', price: '₱ 930.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 56, name: 'FREE TRIIODOTHYONINE (FT3)', price: '₱ 1,100.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 57, name: 'FREE THYROXINE (FT4)', price: '₱ 1,100.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 58, name: 'SYPHILIS', price: '₱ 200.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 59, name: 'TYPHIDOT', price: '₱ 798.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 60, name: 'HBSAG SCREENING TEST', price: '₱ 270.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 61, name: 'ANTI-HBS (SEND OUT)', price: '₱ 440.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 62, name: 'ANTI-HBS TITER (SEND OUT)', price: '₱ 1,700.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 63, name: 'ANTI-HBc IgG (SEND OUT)', price: '₱ 1,090.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 64, name: 'ANTI-HBc IgM (SEND OUT)', price: '₱ 1,380.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 65, name: 'ANTI-HBE (SEND OUT)', price: '₱ 1,380.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 66, name: 'TOTAL PSA', price: '₱ 1,700.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 67, name: 'CA-125 (SEND OUT)', price: '₱ 1,685.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 68, name: 'CA 19-9 (SEND OUT)', price: '₱ 2,090.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 69, name: 'CA 15-3 (SEND OUT)', price: '₱ 1,685.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 70, name: 'TROPONIN I', price: '₱ 1,700.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 71, name: 'HS TROP I (QUANTI) (SEND OUT)', price: '₱ 1,700.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 72, name: 'CRP', price: '₱ 530.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 73, name: 'HS CRP (SEND OUT)', price: '₱ 645.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 74, name: 'RF/RA (SEND OUT)', price: '₱ 675.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 75, name: 'FERRITIN', price: '₱ 1,000.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 76, name: 'CEA (SEND OUT)', price: '₱ 1,625.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 77, name: 'AFP (SEND OUT)', price: '₱ 1,400.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 78, name: 'SERUM BETA-HCG (SEND OUT)', price: '₱ 1,340.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 79, name: 'LH (SEND OUT)', price: '₱ 1,575.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 80, name: 'FSH (SEND OUT)', price: '₱ 1,706.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 81, name: 'CORTISOL (SEND OUT)', price: '₱ 1,400.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 82, name: 'PROCALCITONIN', price: '₱ 1,470.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 83, name: 'ANA (SEND OUT)', price: '₱ 2,160.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 84, name: 'SERUM C3 (SEND OUT)', price: '₱ 2,249.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 85, name: 'ANTI-HAV IgM SCREENING', price: '₱ 490.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 86, name: 'ANTI-HAV IgG SCREENING', price: '₱ 490.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 87, name: 'ANTI-HCV SCREENING', price: '₱ 408.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 88, name: 'ANTI-HCV EIA (SEND OUT)', price: '₱ 1,850.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 89, name: 'DENGUE NS1 ANTIGEN', price: '₱ 850.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 90, name: 'DENGUE DUO (NS1, IgG, IgM)', price: '₱ 1,300.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 91, name: 'ANTI-HBS (ΕΙΑ) (SEND OUT)', price: '₱ 1,700.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 92, name: 'CK-MB', price: '₱ 1,190.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 93, name: 'PRO-BNP', price: '₱ 2,640.00', category: 'laboratory', subcategory: 'Immunoserology' },
    { id: 94, name: 'D-DIMER', price: '₱ 1,630.00', category: 'laboratory', subcategory: 'Immunoserology' },

    // Drug Test
    { id: 95, name: 'DRUG TEST', price: '₱ 130.00', category: 'laboratory', subcategory: 'Drug Test' },

    // Microbiology
    { id: 96, name: 'ACID FAST BACILLI (SEND OUT)', price: '₱ 215.00', category: 'laboratory', subcategory: 'Microbiology' },
    { id: 97, name: 'BLOOD CULTURE & SENSITIVITY (SEND OUT)', price: '₱ 2,300.00', category: 'laboratory', subcategory: 'Microbiology' },
    { id: 98, name: 'URINE CULTURE & SENSITIVITY', price: '₱ 1,795.00', category: 'laboratory', subcategory: 'Microbiology' },
    { id: 99, name: 'WOUND CULTURE AND SENSITIVITY (SEND OUT)', price: '₱ 2,290.00', category: 'laboratory', subcategory: 'Microbiology' },
    { id: 100, name: 'GRAM STAIN', price: '₱ 215.00', category: 'laboratory', subcategory: 'Microbiology' },
    { id: 101, name: 'KOH (SEND OUT)', price: '₱ 260.00', category: 'laboratory', subcategory: 'Microbiology' },

    // Histopathology
    { id: 102, name: 'PAPSMEAR', price: '₱ 385.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 103, name: 'CELL BLOCK CYTOLOGY (SEND OUT)', price: '₱ 1,300.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 104, name: 'BIOPSY (SMALL) (SEND OUT)', price: '₱ 1,190.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 105, name: 'BIOPSY (MEDIUM) (SEND OUT)', price: '₱ 1,500.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 106, name: 'BIOPSY (LARGE) (SEND OUT)', price: '₱ 1,850.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 107, name: 'BIOPSY (XLARGE) (SEND OUT)', price: '₱ 2,420.00', category: 'laboratory', subcategory: 'Histopathology' },
    { id: 108, name: 'ER/PR/HER2 (SEND OUT)', price: '₱ 10,540.00', category: 'laboratory', subcategory: 'Histopathology' },

    // Radiology
    { id: 109, name: 'ABDOMEN AP', price: '₱ 375.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 110, name: 'ABDOMEN FLATPLATE & UPRIGHT', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 111, name: 'ABDOMINAL SERIES', price: '₱ 500.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 112, name: 'ADDITIONAL SHOT/EXTRA SHOT', price: '₱ 125.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 113, name: 'ANKLE APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 114, name: 'ANKLE APL w/ MORTISE VIEW', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 115, name: 'ANKLE APL w/ OS CALSIS', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 116, name: 'ARM/HUMERUS APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 117, name: 'BABYGRAM', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 118, name: 'CERVICAL SPINE APL', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 119, name: 'CERVICAL SPINE APL w/ OPEN MOUTH', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 120, name: 'CERVICAL SPINE APLO', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 121, name: 'CHEST AP BUCKY/CHEST TBC', price: '₱ 370.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 122, name: 'CHEST APICO-LORDOTIC VIEW', price: '₱ 240.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 123, name: 'CHEST PA', price: '₱ 350.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 124, name: 'CHEST PAL', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 125, name: 'CLAVICLE AP', price: '₱ 370.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 126, name: 'CLAVICLE SERIES', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 127, name: 'ELBOW APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 128, name: 'FACIAL BONE', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 129, name: 'FOOT APLO', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 130, name: 'FOOT APO/APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 131, name: 'FOREARM APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 132, name: 'HAND APL/APO', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 133, name: 'HAND APLO', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 134, name: 'HIP JOINT AP', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 135, name: 'HIP JOINT APL', price: '₱ 450.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 136, name: 'KNEE APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 137, name: 'KNEE APL w/ SUNRISE VIEW', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 138, name: 'LEG APL', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 139, name: 'LUMBAR SPINE APL', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 140, name: 'LUMBO-SACRAL SPINE APL', price: '₱ 470.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 141, name: 'MANDIBLE APL/APO', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 142, name: 'MASTOID SERIES', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 143, name: 'NASAL BONE (soft tissue)', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 144, name: 'NECK APL', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 145, name: 'ORBITAL SERIES', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 146, name: 'PARANASAL SINUSES/PNS', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 147, name: 'PELVIS AP', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 148, name: 'SACRUM/COCCYX CAPL', price: '₱ 410.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 149, name: 'SCOLIOTIC SERIES', price: '₱ 670.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 150, name: 'SHOULDER AP', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 151, name: 'SHOULDER AP (int. & ext. rotation)', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 152, name: 'SHOULDER AP w/ SCAPULAR Y', price: '₱ 400.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 153, name: 'SKELETAL SURVEY', price: '₱ 3,500.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 154, name: 'SKULL APL', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 155, name: 'SKULL SERIES', price: '₱ 470.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 156, name: 'TEMPORO-MANDIBULAR JOINT/TMJ', price: '₱ 440.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 157, name: 'THIGH/FEMUR APL', price: '₱ 420.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 158, name: 'THORACIC SPINE APL', price: '₱ 470.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 159, name: 'THORACOLUMBAR SPINE APL', price: '₱ 640.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 160, name: 'TOWNE\'S VIEW', price: '₱ 370.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 161, name: 'WATER\'S VIEW', price: '₱ 370.00', category: 'radiology', subcategory: 'X-Ray' },
    { id: 162, name: 'WRIST APL', price: '₱ 380.00', category: 'radiology', subcategory: 'X-Ray' },
    
    // Ultrasound
    { id: 163, name: 'CHEST UTZ', price: '₱ 1,260.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 164, name: 'CRANIAL UTZ', price: '₱ 1,200.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 165, name: 'FAST UTZ', price: '₱ 1,563.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 166, name: 'INGUINAL UTZ', price: '₱ 1,237.50', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 167, name: 'LOWER ABDOMEN UTZ', price: '₱ 1,375.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 168, name: 'SINGLE ORGAN UTZ', price: '₱ 990.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 169, name: 'THYROID UTZ', price: '₱ 1,238.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 170, name: 'TRANS VAGINAL UTZ (TVS)', price: '₱ 1,238.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 171, name: 'TRANSRECTAL UTZ (TRS)', price: '₱ 1,150.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 172, name: 'UTZ OF BREAST', price: '₱ 1,437.50', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 173, name: 'UTZ OF HBT', price: '₱ 1,157.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 174, name: 'UTZ OF INGUINO-SCROTAL', price: '₱ 1,500.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 175, name: 'UTZ OF LIVER', price: '₱ 1,000.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 176, name: 'UTZ OF SCROTUM', price: '₱ 1,500.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 177, name: 'UTZ OF SOFT TISSUE (PER AREA)', price: '₱ 990.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 178, name: 'UTZ OF KUB/KUB-P', price: '₱ 1,375.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 179, name: 'UTZ OF TAS/PELVIC', price: '₱ 1,000.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 180, name: 'UTZ OF THE NECK (WHOLE)', price: '₱ 1,500.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 181, name: 'UTZ OF UPPER ABDOMEN', price: '₱ 1,468.75', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 182, name: 'UTZ OF WHOLE ABDOMEN', price: '₱ 2,125.00', category: 'radiology', subcategory: 'Ultrasound' },
    { id: 183, name: 'UTZ PF KIDNEYS', price: '₱ 1,000.00', category: 'radiology', subcategory: 'Ultrasound' },

    // Other Services
    { id: 184, name: 'ECG (Electrocardiogram)', price: '₱ 350.00', category: 'other', subcategory: 'Cardiology' },
    { id: 185, name: '2D Echo', price: '₱ 3,500.00', category: 'other', subcategory: 'Cardiology' },
]);

const route = useRoute();
const searchTerm = ref('');
const activeFilter = ref('laboratory');

const sortKey = ref('name'); // 'name' or 'price'
const sortDirection = ref('asc'); // 'asc' or 'desc'

const currentPage = ref(1);
const itemsPerPage = ref(30); // Show 30 services per page

const filterButtons = [
    { label: 'Laboratory', filter: 'laboratory' },
    { label: 'Radiology', filter: 'radiology' },
    { label: 'Other Services', filter: 'other' },
];
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
// --- Discount Data ---
const discounts = ref([
    { label: 'None', value: 'none', rate: 0 },
    { label: 'Senior Citizen (20%)', value: 'senior', rate: 0.20 },
    { label: 'PWD (20%)', value: 'pwd', rate: 0.20 },
]);
// --- Helper function to parse price string ---
function parsePrice(priceStr) {
    if (typeof priceStr !== 'string') return 0;
    return parseFloat(priceStr.replace(/[₱,]/g, ''));
}

// --- Computed Properties for Calculator ---
const selectedServices = computed(() => {
  return allServices.value
    .filter(service => selectedServiceIds.value.includes(service.id))
    .sort((a, b) => a.name.localeCompare(b.name)); // Sort selected services alphabetically
});

const totalPrice = computed(() => {
  return selectedServices.value.reduce((total, service) => total + parsePrice(service.price), 0);
});

const hasSendOutService = computed(() => {
    return selectedServices.value.some(service => 
        service.name.toUpperCase().includes('SEND OUT') || 
        service.name.toUpperCase().includes('SEND-OUT')
    );
});

const sendOutFee = computed(() => {
    return hasSendOutService.value ? 130 : 0;
});

const discountAmount = computed(() => {
    const discountInfo = discounts.value.find(d => d.value === selectedDiscount.value);
    if (!discountInfo) return 0;
    return totalPrice.value * discountInfo.rate;
});

const finalPrice = computed(() => {
    return totalPrice.value - discountAmount.value + sendOutFee.value;
});

const selectedDiscountLabel = computed(() => {
    const discountInfo = discounts.value.find(d => d.value === selectedDiscount.value);
    return discountInfo ? discountInfo.label.split(' (')[0] : ''; // Get only the name part
});

// --- Original Computed Properties (Modified for Pagination) ---
const groupedServices = computed(() => {
    const searchLower = searchTerm.value.toLowerCase().trim();

    let filtered = [];

    if (searchLower !== '') {
        // Global search: ignore activeFilter
        filtered = allServices.value.filter(service => 
            service.name.toLowerCase().includes(searchLower)
        );
    } else {
        // Filter by category if no search term
        filtered = allServices.value.filter(service => 
            service.category === activeFilter.value
        );
    }

    // Sort the entire filtered list
    sortServices(filtered);

    // Paginate the sorted list
    const start = (currentPage.value - 1) * itemsPerPage.value;
    const end = start + itemsPerPage.value;
    const paginated = filtered.slice(start, end);

    if (filtered.length === 0 && searchTerm.value) {
        return {};
    }

    const groupedResult = {};

    paginated.forEach(service => {
        // Determine category name based on service category
        const catObj = filterButtons.find(b => b.filter === service.category);
        const categoryName = catObj ? catObj.label : 'Other Services';

        if (!groupedResult[categoryName]) {
            groupedResult[categoryName] = {};
        }

        const sub = service.subcategory || 'General';
        if (!groupedResult[categoryName][sub]) {
            groupedResult[categoryName][sub] = [];
        }
        groupedResult[categoryName][sub].push(service);
    });

    return groupedResult;
});

const totalPages = computed(() => {
    const searchLower = searchTerm.value.toLowerCase().trim();
    let filteredCount = 0;

    if (searchLower !== '') {
        filteredCount = allServices.value.filter(service => 
            service.name.toLowerCase().includes(searchLower)
        ).length;
    } else {
        filteredCount = allServices.value.filter(service => 
            service.category === activeFilter.value
        ).length;
    }

    return Math.ceil(filteredCount / itemsPerPage.value);
});

const paginationRange = computed(() => {
    const current = currentPage.value;
    const last = totalPages.value;
    const delta = 1; // Number of pages to show around the current page
    const left = current - delta;
    const right = current + delta + 1;
    const range = [];
    const rangeWithDots = [];

    for (let i = 1; i <= last; i++) {
        if (i === 1 || i === last || (i >= left && i < right)) {
            range.push(i);
        }
    }

    let l;
    for (const i of range) {
        if (l) {
            if (i - l === 2) {
                rangeWithDots.push(l + 1);
            } else if (i - l > 2) {
                rangeWithDots.push('...');
            }
        }
        rangeWithDots.push(i);
        l = i;
    }

    return rangeWithDots;
});

const liveRegionMessage = computed(() => {
    if (searchTerm.value.trim() === '') return '';
    const count = Object.values(groupedServices.value).reduce((total, category) => 
        total + Object.values(category).reduce((subTotal, services) => subTotal + services.length, 0), 0);
    return `${count} service${count !== 1 ? 's' : ''} found.`;
});

function toggleServiceSelection(serviceId) {
    const index = selectedServiceIds.value.indexOf(serviceId);
    if (index > -1) {
        // If it's already selected, remove it
        selectedServiceIds.value.splice(index, 1);
    } else {
        // If not selected, add it
        selectedServiceIds.value.push(serviceId);
    }
}

// --- Methods for Calculator ---
function resetSelection() {
  selectedServiceIds.value = [];
  selectedDiscount.value = 'none';
}

function toggleFullScreen() {
    isFullScreen.value = !isFullScreen.value;
}

function closeCalculator() {
    isMobileCalculatorOpen.value = false;
    isFullScreen.value = false;
}

// --- Original Methods ---
function sortServices(services) {
    services.sort((a, b) => {
        let valA = sortKey.value === 'price' ? parsePrice(a.price) : a.name.toLowerCase();
        let valB = sortKey.value === 'price' ? parsePrice(b.price) : b.name.toLowerCase();

        if (valA < valB) return sortDirection.value === 'asc' ? -1 : 1;
        if (valA > valB) return sortDirection.value === 'asc' ? 1 : -1;
        return 0;
    });
}

function setSort(key) {
    if (sortKey.value === key) {
        // If same key, toggle direction
        sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc';
    } else {
        // If new key, set key and default to ascending
        sortKey.value = key;
        sortDirection.value = 'asc';
    }
    // Reset to page 1 on sort
    currentPage.value = 1;
}

function changePage(page) {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
}

// Reset page to 1 when filter or search term changes
watch([activeFilter, searchTerm], () => {
    currentPage.value = 1;
});

onMounted(() => {
    const categoryParam = route.query.category;
    if (categoryParam && filterButtons.some(b => b.filter === categoryParam)) {
        activeFilter.value = categoryParam;
    }
});

</script>


<style scoped>
/* ==================================================
   PRICING PAGE STYLES
   ================================================== */

/* --- Page Layout & Header --- */
.rmci-pricing-page-container {
    padding: 60px 20px;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    min-height: 100vh;
}

.rmci-pricing-header-container {
    text-align: center;
    margin-bottom: 40px;
}

.rmci-pricing-header {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 10px;
}

.rmci-pricing-paragraph {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 700px;
    margin: 0 auto;
}

.rmci-pricing-disclaimer {
    max-width: 700px;
    margin: 20px auto 0;
    padding: 10px 15px;
    background-color: #fffbe6;
    border: 1px solid #ffe58f;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #8a6d3b;
}

.rmci-pricing-layout {
  display: flex;
  flex-wrap: wrap;
  gap: 40px;
  justify-content: space-between; /* Ensure spacing */
  align-items: flex-start;
}

.rmci-pricing-main-content {
  flex: 2;
  min-width: 300px;
}

.rmci-pricing-sidebar {
  flex: 1;
  min-width: 280px;
  position: sticky;
  top: 100px; /* Adjust based on your header height */
}

/* --- Filter & Search Controls --- */
.rmci-pricing-filter-buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.rmci-pricing-filter-btn {
    background-color: #f0f2f5;
    color: var(--text-color-gray);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
    transition: background-color 0.2s ease, color 0.2s ease, box-shadow 0.3s ease, transform 0.1s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.03);
    -webkit-tap-highlight-color: transparent;
}

.rmci-pricing-filter-btn:hover {
    background-color: #e2e8f0;
    color: var(--primary-color);
}

.rmci-pricing-filter-btn.active {
    background-color: var(--primary-color);
    color: var(--text-color-white);
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px rgba(52, 189, 223, 0.35);
}

.rmci-pricing-filter-btn:active {
    transform: scale(0.97);
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}

.rmci-pricing-search-container {
    margin-bottom: 40px;
}

.rmci-search-bar {
    position: relative;
    max-width: 100%;
}

.rmci-search-bar i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-color-gray);
}

.rmci-search-bar input {
    width: 100%;
    padding: 12px 15px 12px 40px;
    border-radius: 25px;
    border: 1px solid #ccc;
    font-size: 16px;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.rmci-search-bar input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 189, 223, 0.2);
}

/* --- Pricing Tables --- */
.rmci-pricing-category {
    margin-bottom: 40px;
}

.rmci-pricing-category-header {
    font-size: var(--wp-represent-font-size-large);
    color: var(--text-color-black);
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--primary-color);
    display: inline-block;
}

.rmci-pricing-subheader-row th {
    background-color: #f0f4f8;
    font-weight: 600;
    color: var(--text-color-black);
    text-align: left;
    font-size: 1.05em;
    padding-left: 15px;
}

.rmci-pricing-table {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
    border-radius: 10px;
    overflow: hidden;
    table-layout: fixed;
}

.rmci-pricing-table thead tr {
    background-color: var(--primary-color);
    color: var(--text-color-white);
    text-align: left;
    font-weight: bold;
}

.rmci-pricing-table th,
.rmci-pricing-table td {
    padding: 12px 15px;
}

.rmci-pricing-table thead th {
    position: sticky;
    top: 0;
    z-index: 1;
    background-color: var(--primary-color);
}

.rmci-pricing-table thead th.sortable {
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.rmci-pricing-table thead th.sortable:hover {
    background-color: #2c8aab;
}

.rmci-pricing-table thead th i {
    margin-left: 8px;
}

.rmci-pricing-table tbody tr {
    border-bottom: 1px solid #dddddd;
}

.rmci-pricing-table tbody tr:nth-of-type(even) {
    background-color: #fcfcfc;
}

.rmci-pricing-table tbody tr:last-of-type {
    border-bottom: 2px solid var(--primary-color);
}

.rmci-clickable-row {
    transition: background-color 0.2s ease;
}
.rmci-clickable-row:hover {
    background-color: #f1f8ff; /* A lighter, more inviting blue */
}
.rmci-clickable-row:active {
    background-color: #e3f2fd; /* A slightly darker blue for press effect */
}

.rmci-col-checkbox { width: 50px; text-align: center; }
.rmci-col-service { width: auto; }
.rmci-col-price { width: 150px; text-align: right; }

.rmci-pricing-table td[data-label="Price"] {
    font-weight: 600;
    color: var(--text-color-black);
}

.rmci-pricing-table input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: var(--primary-color);
}

/* --- Total Calculator Sidebar --- */
.rmci-total-calculator {
  background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
  border-radius: 12px;
  padding: 25px;
  box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
  border: 1px solid #e9e9e9;
  max-height: 80vh;
  overflow-y: auto;
}

.rmci-discount-section {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid #eee;
}

.rmci-discount-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 15px;
    color: var(--text-color-black);
}

.rmci-discount-options {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.rmci-discount-label {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 15px;
    cursor: pointer;
}

.rmci-discount-label input[type="radio"] {
    accent-color: var(--primary-color);
    width: 16px;
    height: 16px;
}

.rmci-calculator-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
    margin-bottom: 20px;
}

.rmci-calculator-title {
  font-size: 20px;
  margin-bottom: 0;
  text-align: center;
  font-weight: 700;
}

.rmci-desktop-expand-btn {
    background-color: #f0f4f8;
    border: 1px solid #dce3e8;
    cursor: pointer;
    font-size: 15px;
    color: var(--primary-color);
    transition: all 0.2s ease;
    display: none; /* Hidden by default, shown on desktop */
    padding: 8px 12px;
    border-radius: 6px;
}

.rmci-desktop-expand-btn:hover {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
    box-shadow: 0 2px 6px rgba(52, 189, 223, 0.2);
    transform: translateY(-1px);
}

@media (min-width: 993px) {
    .rmci-desktop-expand-btn {
        display: block;
    }
}

.rmci-selected-list ul {
  list-style: none;
  padding: 0;
  margin: 0 0 20px 0;
  max-height: 300px;
  overflow-y: auto;
}

.rmci-selected-list li {
  display: flex;
  justify-content: space-between;
  padding: 8px 5px;
  font-size: 15px;
  border-bottom: 1px dashed #eee;
}
.rmci-selected-list li span:first-child {
    flex-grow: 1;
    padding-right: 10px;
}
.rmci-selected-list li span:last-child {
    flex-shrink: 0;
    font-weight: 500;
}

.rmci-selected-list li:last-child {
  border-bottom: none;
}

.rmci-total-summary {
  margin-top: 20px;
  padding-top: 20px;
  border-top: 2px solid var(--text-color-black);
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.rmci-summary-row {
    display: flex;
    justify-content: space-between;
    font-size: 16px;
}

.rmci-summary-row.discount span {
    color: #008000; /* Green color for discount text */
}

.rmci-summary-row.send-out-fee span {
    color: #d35400; /* Orange/Red color for extra fee */
    font-weight: 600;
}

.rmci-fee-label-with-tooltip {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.rmci-fee-label-with-tooltip .fa-circle-info {
    cursor: help;
    color: #888;
    font-size: 14px;
}

.rmci-tooltip-text {
    visibility: hidden;
    width: 220px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 8px;
    position: absolute;
    z-index: 1;
    bottom: 125%; /* Position the tooltip above the icon */
    left: 50%;
    margin-left: -110px; /* Use half of the width to center the tooltip */
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 13px;
    font-weight: normal;
    line-height: 1.4;
}

.rmci-tooltip-text::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}

.rmci-fee-label-with-tooltip:hover .rmci-tooltip-text {
    visibility: visible;
    opacity: 1;
}

.rmci-total-row {
  margin-top: 10px;
  padding-top: 10px;
  border-top: 1px solid #ddd;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.rmci-total-label {
  font-weight: 600;
  font-size: 18px;
}

.rmci-total-price {
  font-weight: 700;
  font-size: 24px;
  color: var(--primary-color);
}

.rmci-reset-button {
  width: 100%;
  margin-top: 20px;
  padding: 12px;
  background-color: #f1f1f1;
  color: var(--text-color-gray);
  border: 1px solid #ddd;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  transition: all 0.2s ease;
}

.rmci-reset-button:hover {
  background-color: #e7e7e7;
  color: var(--text-color-black);
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.rmci-reset-button:active {
    transform: translateY(0) scale(0.98);
    box-shadow: 0 2px 5px rgba(0,0,0,0.08);
}

.rmci-no-selection {
  text-align: center;
  padding: 30px 10px;
  color: var(--text-color-gray);
  background-color: #f9f9f9;
  border-radius: 8px;
}

.rmci-no-selection i {
  font-size: 36px;
  margin-bottom: 15px;
  color: #ccc;
}

/* --- Mobile Elements (Hidden by default) --- */
.rmci-mobile-calc-toggle {
    display: none;
}

.rmci-sidebar-backdrop {
    display: none;
}

.rmci-mobile-close-btn {
    display: none;
}

/* --- Responsive Styles --- */
@media (max-width: 992px) {
  .rmci-pricing-layout {
    flex-direction: column;
  }
  
  .rmci-pricing-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 2000;
    display: flex;
    justify-content: center;
    align-items: flex-end; /* Bottom sheet style */
    pointer-events: none; /* Let clicks pass through when hidden */
    visibility: hidden;
    margin-bottom: 0;
  }

  .rmci-pricing-sidebar.mobile-open {
    pointer-events: auto;
    visibility: visible;
  }

  .rmci-sidebar-backdrop {
    display: block;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .rmci-pricing-sidebar.mobile-open .rmci-sidebar-backdrop {
    opacity: 1;
  }

  .rmci-sidebar-content-wrapper {
    background: #fff;
    width: 100%;
    max-height: 85vh;
    overflow-y: auto;
    border-radius: 20px 20px 0 0;
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    position: relative;
    box-shadow: 0 -5px 25px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
  }

  .rmci-pricing-sidebar.mobile-open .rmci-sidebar-content-wrapper {
    transform: translateY(0);
  }

  /* Mobile Toggle Button */
  .rmci-mobile-calc-toggle {
    display: flex;
    align-items: center;
    gap: 10px;
    position: fixed;
    bottom: 20px;
    left: 20px;
    background-color: var(--primary-color);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 50px;
    box-shadow: 0 4px 15px rgba(52, 189, 223, 0.4);
    z-index: 1500;
    cursor: pointer;
    font-weight: 600;
    transition: transform 0.2s ease;
  }

  .rmci-mobile-calc-toggle:active {
    transform: scale(0.95);
  }

  .rmci-calc-toggle-content {
    position: relative;
    display: flex;
    align-items: center;
  }

  .rmci-calc-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background-color: #ffc107;
    color: #333;
    font-size: 10px;
    font-weight: bold;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .rmci-mobile-close-btn {
    display: block;
    position: absolute;
    top: 15px;
    right: 15px;
    background: none;
    border: none;
    font-size: 24px;
    color: #999;
    cursor: pointer;
    z-index: 10;
  }

  /* Adjust internal spacing for mobile modal */
  .rmci-total-calculator {
    box-shadow: none;
    border: none;
    padding: 0;
    background: transparent;
  }
}

/* Desktop Fullscreen Mode */
.rmci-pricing-sidebar.desktop-fullscreen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 3000;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px;
    pointer-events: auto;
}

.rmci-pricing-sidebar.desktop-fullscreen .rmci-sidebar-backdrop {
    display: block;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    z-index: -1;
}

.rmci-pricing-sidebar.desktop-fullscreen .rmci-total-calculator {
    width: 100%;
    max-width: 800px;
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    max-height: 90vh;
    overflow-y: auto;
}

.rmci-pricing-sidebar.desktop-fullscreen .rmci-selected-list ul {
    max-height: 50vh; /* Taller list in fullscreen */
}

/* --- Additional Styles --- */
.rmci-sidebar-contact {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px dashed #eee;
    text-align: center;
}

.rmci-contact-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 12px;
    background-color: #eaf8fb;
    color: var(--primary-color);
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.rmci-contact-button:hover {
    background-color: var(--primary-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(52, 189, 223, 0.25);
}

.rmci-contact-button:active {
    transform: translateY(0);
    box-shadow: none;
}
</style>
