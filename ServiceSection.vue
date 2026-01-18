<template>
    <section class="rmci-services-page-container">
        <div class="rmci-services-header-content">
            <div class="rmci-services-header">
                Our Healthcare Services
            </div>
            <div class="rmci-services-paragraph">
                Comprehensive and compassionate care tailored to your needs.
            </div>
        </div>

        <!-- Filter and Search Controls -->
        <div class="rmci-controls-container">
            <div class="rmci-services-filter-container">
                <button 
                    v-for="category in filterCategories" 
                    :key="category.value"
                    :class="['rmci-service-filter-btn', { active: activeFilter === category.value }]" 
                    @click="activeFilter = category.value">
                    {{ category.label }}
                </button>
            </div>
            <div class="rmci-services-search-container">
                <div class="rmci-search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" v-model="searchTerm" placeholder="Search for a service...">
                </div>
            </div>
        </div>

        <div class="rmci-services-grid">
            <div 
                v-for="(service, index) in filteredServices" 
                :key="service.name" 
                class="rmci-service-box rmci-animated-content"
                :style="{ 'animation-delay': (index * 0.05) + 's' }"
                :ref="setServiceElement"
                @click="openServiceModal(service)"
                role="button"
                tabindex="0">
                <i :class="service.icon"></i>
                <div class="rmci-service-box-header">
                    {{ service.name }}
                </div>
                <div class="rmci-service-box-paragraph">
                    {{ service.description }}
                </div>
                <div class="rmci-service-box-footer">
                    <span>View Details <i class="fa-solid fa-arrow-right"></i></span>
                </div>
            </div>
        </div>

        <div v-if="filteredServices.length === 0" class="rmci-no-results-message">
            <i class="fa-solid fa-folder-open"></i>
            <h3>No Services Found</h3>
            <p>We couldn't find any services matching your criteria. Please try a different filter or search term.</p>
        </div>
    </section>

    <!-- Service Details Modal -->
    <div v-if="isModalOpen && selectedService" class="rmci-modal-overlay" @click.self="closeServiceModal">
        <div class="rmci-modal-content">
            <span class="rmci-close-button" @click="closeServiceModal">&times;</span>
            <div class="rmci-modal-body">
                <div class="rmci-modal-icon">
                    <i :class="selectedService.icon"></i>
                </div>
                <div class="rmci-modal-details">
                    <h2 id="modalServiceTitle">{{ selectedService.name }}</h2>
                    <p class="rmci-modal-description">{{ selectedService.details }}</p>
                    
                    <div class="rmci-modal-info-group" v-if="selectedService.preparation">
                        <p><i class="fa-solid fa-notes-medical"></i> <strong>Patient Preparation:</strong> <span>{{ selectedService.preparation }}</span></p>
                    </div>
                    <div class="rmci-modal-info-group">
                        <p><i class="fa-solid fa-hospital"></i> <strong>Department:</strong> <span>{{ selectedService.department }}</span></p>
                    </div>

                    <router-link :to="{ name: 'Doctors' }" class="rmci-button rmci-modal-action-btn">
                        Find a Specialist
                    </router-link>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';

const activeFilter = ref('all');
const searchTerm = ref('');
let serviceElements = [];

const setServiceElement = (el) => {
    if (el) {
        serviceElements.push(el);
    }
};

// --- Modal State ---
const isModalOpen = ref(false);
const selectedService = ref(null);

const filterCategories = [
    { label: 'All Services', value: 'all' },
    { label: 'General Care', value: 'general' },
    { label: 'Diagnostics', value: 'diagnostics' },
    { label: 'Specialty Centers', value: 'specialty' },
    { label: 'Women & Children', value: 'women-children' },
    { label: 'Other', value: 'other' },
];

const allServices = ref([
    { name: 'General Consultation', description: 'Expert medical advice and primary care for your day-to-day health concerns.', icon: 'fa-solid fa-stethoscope', category: 'general', details: 'Our general practitioners offer comprehensive consultations for a wide range of health issues, providing initial diagnosis, treatment plans, and referrals to specialists when necessary.', preparation: 'Please bring any previous medical records if available.', department: 'Out-Patient Department (OPD)' },
    { name: 'In-Patient Care', description: 'Comfortable and comprehensive care for patients requiring hospital admission.', icon: 'fa-solid fa-bed-pulse', category: 'general', details: 'We provide 24/7 nursing care, comfortable rooms, and coordinated treatment from our multidisciplinary team to ensure a smooth recovery process for admitted patients.', preparation: 'Please coordinate with the admissions office for room availability and requirements.', department: 'Admitting Section / Nursing Ward' },
    { name: 'Diagnostic Radiology', description: 'Advanced imaging services including X-ray and Ultrasound for accurate diagnosis.', icon: 'fa-solid fa-x-ray', category: 'diagnostics', details: 'Our Radiology department is equipped with modern X-ray and Ultrasound machines, operated by skilled radiologic technologists and interpreted by expert radiologists to support accurate medical diagnoses.', preparation: 'Some procedures may require fasting or a full bladder. Please follow your doctor\'s instructions.', department: 'Radiology Department' },
    { name: 'Clinical Laboratory', description: 'State-of-the-art laboratory for precise and timely diagnostic tests.', icon: 'fa-solid fa-microscope', category: 'diagnostics', details: 'We offer a wide range of tests including hematology, clinical chemistry, and microbiology. Our laboratory is committed to providing accurate and reliable results to aid in patient care.', preparation: 'Fasting for 8-10 hours is required for certain blood tests like FBS and Lipid Profile.', department: 'Laboratory Department' },
    { name: 'E.N.T-Head and Neck Center', description: 'Specialized care for ear, nose, throat, and head & neck conditions.', icon: 'fa-solid fa-ear-listen', category: 'specialty', details: 'Our ENT specialists handle conditions such as hearing loss, sinusitis, tonsillitis, and other disorders of the head and neck region, offering both medical and surgical treatments.', preparation: 'None for general consultation. Specific preparations may be needed for procedures.', department: 'ENT Center' },
    { name: 'Ophthalmology (Eye Center)', description: 'Complete eye care services from routine exams to advanced surgical procedures.', icon: 'fa-solid fa-eye', category: 'specialty', details: 'The Eye Center provides comprehensive services including vision testing, glaucoma screening, and cataract surgery, using the latest technology to protect and restore your vision.', preparation: 'Avoid wearing contact lenses on the day of your check-up if possible.', department: 'Eye Center' },
    { name: 'Rever Medical Center in Partnership with Smile Train', description: 'Life-changing surgical care for patients with cleft conditions.', icon: 'fa-solid fa-face-smile-beam', category: 'specialty', details: 'In partnership with organizations like Smile Train, we provide free, high-quality surgical care for children with cleft lip and palate, helping them lead fuller, healthier lives.', preparation: 'Patient must undergo pre-surgical screening and evaluation.', department: 'Surgery Department / Social Service' },
    { name: 'Plastic Surgery & Wound Care', description: 'Specialized procedures for reconstruction, burn and wound management.', icon: 'fa-solid fa-band-aid', category: 'specialty', details: 'Our plastic surgeons offer a range of reconstructive procedures and manage complex wounds, burns, and diabetic foot cases to promote healing and restore function.', preparation: 'Consultation is required to assess the case and provide specific instructions.', department: 'Surgery Department' },
    { name: 'Orthopedic Surgery', description: 'Treatment for musculoskeletal trauma, sports injuries, and degenerative diseases.', icon: 'fa-solid fa-bone', category: 'specialty', details: 'Our orthopedic team specializes in the diagnosis and treatment of bone, joint, ligament, and tendon injuries and disorders, offering both surgical and non-surgical options.', preparation: 'Bring any previous X-rays or imaging results related to your condition.', department: 'Out-Patient Department (OPD)' },
    { name: 'Pediatrics', description: 'Compassionate healthcare for infants, children, and adolescents.', icon: 'fa-solid fa-baby', category: 'women-children', details: 'From routine check-ups and vaccinations to management of childhood illnesses, our pediatricians provide expert and gentle care for your little ones.', preparation: 'Please bring your child\'s vaccination record book.', department: 'Out-Patient Department (OPD)' },
    { name: 'Obstetrics & Gynecology', description: 'Comprehensive care for women\'s health, from maternity to general wellness.', icon: 'fa-solid fa-person-pregnant', category: 'women-children', details: 'Our OB-GYN specialists offer a full spectrum of services including prenatal and postnatal care, family planning, and management of gynecological health issues.', preparation: 'Depends on the type of consultation. Please inquire upon booking.', department: 'Out-Patient Department (OPD)' },
    { name: 'Industrial & Occupational Medicine', description: 'Healthcare services tailored for the needs of companies and their employees.', icon: 'fa-solid fa-helmet-safety', category: 'other', details: 'We provide pre-employment medical exams, annual physical exams, and other occupational health services to ensure a healthy and safe workforce for our corporate partners.', preparation: 'Please bring a valid ID and any forms provided by your company.', department: 'Out-Patient Department (OPD)' },
]);

const filteredServices = computed(() => {
    const search = searchTerm.value.toLowerCase().trim();
    let services = allServices.value;

    if (activeFilter.value !== 'all') {
        services = services.filter(service => service.category === activeFilter.value);
    }

    if (search) {
        services = services.filter(service => 
            service.name.toLowerCase().includes(search) ||
            service.description.toLowerCase().includes(search)
        );
    }

    return services;
});

let observer;

const setupObserver = () => {
    if (observer) {
        observer.disconnect();
    }

    observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target); // Animate only once
            }
        });
    }, {
        threshold: 0.1
    });

    serviceElements.forEach(el => {
        if (el) observer.observe(el);
    });
};

function openServiceModal(service) {
    selectedService.value = service;
    isModalOpen.value = true;
    document.body.style.overflow = 'hidden';
}

function closeServiceModal() {
    isModalOpen.value = false;
    document.body.style.overflow = '';
}

onMounted(() => {
    setupObserver();
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isModalOpen.value) {
            closeServiceModal();
        }
    });
});

onBeforeUnmount(() => {
    if (observer) {
        observer.disconnect();
    }
    // IMPORTANT FIX: Ensure body scroll is restored if the component
    // is unmounted while the modal is open (e.g., navigating away).
    if (isModalOpen.value) {
        document.body.style.overflow = '';
    }
});

watch(filteredServices, () => {
    serviceElements = [];
}, { flush: 'pre' });

watch(filteredServices, () => {
    setupObserver();
}, { flush: 'post' });
</script>

<style scoped>
.rmci-services-page-container {
    padding: 60px 20px;
    max-width: 1200px;
    margin: 0 auto;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.rmci-services-header-content {
    text-align: center;
    margin-bottom: 40px;
}

.rmci-services-header {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-services-paragraph {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 600px;
    margin: 0 auto;
}

/* --- Controls --- */
.rmci-controls-container {
    display: flex;
    flex-direction: column;
    gap: 30px;
    margin-bottom: 40px;
}

.rmci-services-filter-container {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
}

.rmci-service-filter-btn {
    padding: 8px 18px;
    border: 1px solid #ddd;
    background-color: var(--background-color-white);
    color: var(--text-color-gray);
    border-radius: 20px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s ease;
}

.rmci-service-filter-btn:hover {
    background-color: #f0f0f0;
    color: var(--primary-color);
}

.rmci-service-filter-btn.active {
    background-color: var(--primary-color);
    color: var(--text-color-white);
    border-color: var(--primary-color);
}

.rmci-search-bar {
    position: relative;
    max-width: 500px;
    margin: 0 auto;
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
}

/* --- Services Grid --- */
.rmci-services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.rmci-service-box {
    background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
    padding: 30px;
    text-align: center;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    border: 1px solid #eee;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.rmci-service-box.is-visible {
    opacity: 1;
    transform: translateY(0);
}

.rmci-service-box:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.1);
}

.rmci-service-box i {
    font-size: 48px;
    color: var(--primary-color);
    margin-bottom: 20px;
    transition: transform 0.3s ease, color 0.3s ease;
}

.rmci-service-box:hover i {
    transform: scale(1.1);
    color: var(--secondary-color);
}

.rmci-service-box-header {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 10px;
    flex-grow: 1;
}

.rmci-service-box-paragraph {
    font-size: 15px;
    color: var(--text-color-gray);
    line-height: 1.6;
    margin-bottom: 20px;
}

.rmci-service-box-footer {
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
    font-weight: 500;
    color: var(--primary-color);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.rmci-service-box:hover .rmci-service-box-footer {
    opacity: 1;
}

/* --- Modal Styles --- */
.rmci-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
    padding: 20px;
}

.rmci-modal-content {
    background-color: #fff;
    border-radius: 15px;
    width: 100%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
}

.rmci-close-button {
    position: absolute;
    top: 15px;
    right: 20px;
    font-size: 30px;
    font-weight: bold;
    color: #aaa;
    cursor: pointer;
}

.rmci-modal-body {
    display: flex;
    align-items: flex-start;
    gap: 30px;
    padding: 40px;
}

.rmci-modal-icon {
    font-size: 52px;
    color: var(--primary-color);
    margin-bottom: 20px;
    background-color: #f8fafd;
    padding: 20px;
    border-radius: 12px;
    flex-shrink: 0;
}

.rmci-modal-details h2 {
    text-align: left;
    font-size: 28px;
    margin-bottom: 15px;
}

.rmci-modal-description {
    font-size: 16px;
    color: var(--text-color-gray);
    line-height: 1.7;
    margin-bottom: 30px;
}

.rmci-modal-info-group {
    text-align: left;
    margin-bottom: 15px;
    background-color: #f9fafb;
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #eee;
}

.rmci-modal-info-group p {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 0;
}

.rmci-modal-info-group i {
    color: var(--primary-color);
    margin-top: 4px;
}

.rmci-modal-info-group strong {
    color: var(--text-color-black);
}

.rmci-modal-info-group span {
    color: var(--text-color-gray);
}

.rmci-modal-action-btn {
    width: 100%;
    margin-top: 30px;
    padding: 12px;
}

/* --- No Results Message --- */
.rmci-no-results-message {
    text-align: center;
    padding: 60px 20px;
    color: var(--text-color-gray);
}

.rmci-no-results-message i { font-size: 48px; margin-bottom: 20px; color: #ccc; }
.rmci-no-results-message h3 { font-size: 22px; color: var(--text-color-black); margin-bottom: 10px; }

/* =========================================
   RESPONSIVE DESIGN (Tablet & Mobile)
   ========================================= */

/* Tablet (max-width: 1024px) */
@media (max-width: 1024px) {
    .rmci-services-header {
        font-size: 32px;
    }
    .rmci-services-grid {
        gap: 20px;
    }
}

/* Mobile (max-width: 768px) */
@media (max-width: 768px) {
    .rmci-services-page-container {
        padding: 40px 20px;
    }
    .rmci-services-header {
        font-size: 28px;
    }
    .rmci-services-paragraph {
        font-size: 14px;
    }

    .rmci-services-grid {
        grid-template-columns: 1fr; /* Stack on mobile */
        gap: 20px;
    }

    /* Filter Buttons Mobile */
    .rmci-service-filter-btn {
        padding: 10px 15px;
        font-size: 14px;
        flex: 1 1 auto; /* Allow buttons to grow */
        text-align: center;
    }

    .rmci-service-box {
        padding: 25px;
    }
    .rmci-service-box i {
        font-size: 40px;
    }

    /* Modal Adjustments */
    .rmci-modal-content {
        width: 95%;
        max-height: 85vh;
    }

    .rmci-modal-body {
        flex-direction: column;
        align-items: center;
        padding: 25px 20px;
    }

    .rmci-modal-details {
        width: 100%;
        text-align: center; /* Center content by default on mobile */
    }
    
    .rmci-modal-details h2 { 
        text-align: center; 
        font-size: 24px;
    }

    .rmci-modal-description {
        text-align: center; /* Center description */
        font-size: 15px;
    }

    .rmci-modal-info-group {
        text-align: center;
    }

    .rmci-modal-info-group p {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }
    
    .rmci-modal-icon {
        font-size: 50px; /* Mas malaki para mas visible at balanced */
        padding: 20px;
        margin-bottom: 20px;
    }
}

</style>
