<template>
  <div class="DoctorSection" id="main-content">
    <section class="rmci-doctors-page-container">
      <div class="rmci-section-header">
        <h1 class="rmci-section-header-title">Find a Doctor</h1>
        <p>Search for a doctor by name or specialization. You can also filter our roster of experts by choosing from the list of specialties.</p>
      </div>

      <!-- ARIA Live Region for screen reader announcements -->
      <div class="rmci-visually-hidden" aria-live="polite" aria-atomic="true">
        {{ liveRegionMessage }}
      </div>

      <!-- Filter Categories -->
      <div class="rmci-category-grid-container">
        <!-- Moved Header -->
        <div class="rmci-category-grid">
          <button v-for="cat in filterCategories" :key="cat.value"
            class="rmci-category-card" 
            @click="handleCategoryClick(cat.value)">
            <div class="rmci-category-icon-wrapper"><i :class="cat.icon"></i></div>
            <span class="rmci-category-name">{{ cat.name }}</span>
          </button>
        </div>
      </div>
    </section>
  </div>

    <!-- Category Doctors Modal -->
    <div v-if="isCategoryModalOpen" class="rmci-modal-overlay" role="dialog" aria-modal="true" @click.self="closeCategoryModal">
        <div class="rmci-modal-content rmci-category-modal-content">
            <button class="rmci-close-button" @click="closeCategoryModal" aria-label="Close dialog">&times;</button>
            <div class="rmci-category-modal-header">
                <h2>{{ getCategoryName(selectedCategory) }} Specialists</h2>
            </div>
            <div class="rmci-category-modal-search">
                <div class="rmci-search-bar">
                    <label for="rmci-modalSearchInput" class="rmci-visually-hidden">Search in this category</label>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="rmci-modalSearchInput" placeholder="Search doctor in this category..." v-model="modalSearchTerm">
                </div>
            </div>
            <div class="rmci-category-modal-body">
                <div v-if="doctorsByCategory.length > 0" class="rmci-doctors-grid modal-grid">
                     <div v-for="doctor in doctorsByCategory" :key="doctor.id"
                        class="rmci-doctor-card"
                        @click="openDetailsModal(doctor)">
                        <div class="rmci-doctor-card-image">
                            <img :src="doctor.image" :alt="`Photo of ${doctor.name}`" loading="lazy">
                        </div>
                        <div class="rmci-doctor-info">
                            <h3 class="rmci-doctor-name">{{ doctor.name }}</h3>
                            <p class="rmci-doctor-credentials">M.D.<span v-if="doctor.rank">, {{ doctor.rank }}</span></p>
                            <p class="rmci-doctor-specialty">{{ doctor.specialty }}</p>
                        </div>
                        <div class="rmci-doctor-actions">
                             <button class="rmci-button rmci-view-profile-btn" @click.stop="openDetailsModal(doctor)">View Profile</button>
                             <button class="rmci-button rmci-book-now-btn" @click.stop="openAppointmentFromCard(doctor)">
                                Book Appointment
                            </button>
                        </div>
                     </div>
                </div>
                <div v-else class="rmci-no-results-message">
                    <p>No specialists found in this category.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Structure (Moved here for correct positioning) -->
    <div v-if="isDetailsModalOpen && selectedDoctor" class="rmci-modal-overlay" role="dialog" aria-modal="true"
        aria-labelledby="modalDoctorName" aria-describedby="modalDoctorBio" @click.self="closeDetailsModal">
        <div class="rmci-modal-content" ref="detailsModalRef">
            <button v-if="returnToCategoryModal" class="rmci-back-button" @click="closeDetailsModal" aria-label="Back to list">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            <button class="rmci-close-button" @click="closeDetailsModal" aria-label="Close dialog">&times;</button>
            <div class="rmci-modal-body">
                <img :src="selectedDoctor.image" :alt="`Photo of ${selectedDoctor.name}`">
                <div class="rmci-modal-details">
                    <h2 id="modalDoctorName">{{ selectedDoctor.name }}</h2>
                    <p class="rmci-doctor-credentials">M.D.<span v-if="selectedDoctor.rank">, {{ selectedDoctor.rank }}</span></p>
                    <p id="modalDoctorSpecialty">{{ selectedDoctor.specialty }}</p>
                    <div class="rmci-modal-info-group">
                        <p><i class="fa-solid fa-hospital"></i> <strong>Clinic:</strong> <span>{{ selectedDoctor.room }}</span></p>
                        <p><i class="fa-solid fa-phone"></i> <strong>Contact:</strong> <span>{{ selectedDoctor.contact }}</span></p>
                        <p><i class="fa-solid fa-clock"></i> <strong>Clinic Schedule:</strong> <span>{{ selectedDoctor.schedule }}</span></p>
                    </div>
                    <p id="modalDoctorBio">{{ selectedDoctor.bio }}</p>
                    <button class="rmci-button rmci-modal-appointment-btn" @click="openAppointmentModal">Request an Appointment</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointment Request Modal (Moved here for correct positioning) -->
    <div v-if="isAppointmentModalOpen && selectedDoctor" class="rmci-modal-overlay" role="dialog" aria-modal="true"
        aria-labelledby="appointmentModalTitle" @click.self="closeAppointmentModal" @keydown="trapFocus">
        <div class="rmci-modal-content rmci-appointment-modal-content" ref="appointmentModalRef">
            <button v-if="returnToCategoryModal" class="rmci-back-button" @click="closeAppointmentModal" aria-label="Back to list">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>
            <button class="rmci-close-button" @click="closeAppointmentModal" aria-label="Close dialog">&times;</button>
            <div class="rmci-appointment-form-container">
                <h2 id="appointmentModalTitle">Appointment Request</h2>
                <p>You are requesting an appointment with <strong>{{ selectedDoctor.name }}</strong>. Please fill out the form below.</p>
                
                <div v-if="appointmentSuccess" class="rmci-form-success-message" style="display: block;">
                  <i class="fa-solid fa-circle-check"></i>
                  <h3>Request Sent!</h3>
                  <p>Thank you! Your appointment request has been sent. Our staff will contact you shortly to confirm your schedule.</p>
                </div>

                <form v-if="!appointmentSuccess" @submit.prevent="handleAppointmentSubmit">
                    <div class="rmci-form-group"><label for="patientName">Full Name</label><input type="text" id="patientName" v-model="appointmentData.Patient_Name" required /></div>
                    <div class="rmci-form-group-row">
                        <div class="rmci-form-group"><label for="patientEmail">Email Address</label><input type="email" id="patientEmail" v-model="appointmentData.Patient_Email" required /></div>
                        <div class="rmci-form-group"><label for="patientPhone">Phone Number</label><input type="tel" id="patientPhone" v-model="appointmentData.Patient_Phone" required /></div>
                    </div>
                    <div class="rmci-form-group"><label for="preferredDate">Preferred Date</label><input type="date" id="preferredDate" v-model="appointmentData.Preferred_Date" :min="minDate" required /></div>
                    <div class="rmci-form-group" >
                        <label for="appointmentMessage">Additional Message (Optional)</label>
                        <textarea id="appointmentMessage" v-model="appointmentData.MESSAGE" rows="4" maxlength="500"></textarea>
                        <div class="rmci-char-counter">{{ appointmentMessageLength }} / 500</div>
                    </div>
                    <div class="rmci-form-error-message" v-if="appointmentError">
                        {{ appointmentError }}
                    </div>
                    <div class="rmci-form-button-group" >
                        <button type="submit" class="rmci-button rmci-form-submit-btn" :class="{ 'loading': isSubmittingAppointment }" :disabled="isSubmittingAppointment">
                            <span class="rmci-btn-text">Submit Request</span>
                            <span class="rmci-btn-spinner"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div v-if="isConfirmModalOpen" class="rmci-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="confirmationModalTitle" @click.self="closeConfirmModal" @keydown="trapFocus">
        <div class="rmci-modal-content rmci-confirmation-modal-content" ref="confirmModalRef">
            <h2 id="confirmationModalTitle">Confirm Your Request</h2>
            <p>Are you sure you want to request an appointment with <strong>{{ selectedDoctor.name }}</strong> on <strong>{{ formattedPreferredDate }}</strong>?</p>
            <div class="rmci-form-button-group">
                <button type="button" class="rmci-button rmci-form-cancel-btn" @click="closeConfirmModal">Go Back</button>
                <button type="button" class="rmci-button rmci-form-submit-btn" @click="confirmAndSubmitAppointment" :class="{ 'loading': isSubmittingAppointment }" :disabled="isSubmittingAppointment">
                    <span class="rmci-btn-text">Confirm</span>
                    <span class="rmci-btn-spinner"></span>
                </button>
            </div>
        </div>
    </div>

    <!-- Invalid Date Modal -->
    <div v-if="isDateErrorModalOpen" class="rmci-modal-overlay" role="alertdialog" aria-modal="true" aria-labelledby="dateErrorModalTitle" @click.self="closeDateErrorModal" @keydown="trapFocus">
        <div class="rmci-modal-content rmci-confirmation-modal-content" ref="dateErrorModalRef">
            <h2 id="dateErrorModalTitle">Invalid Date Selected</h2>
            <p>You cannot select a past date for an appointment. Please choose a future date.</p>
            <button type="button" class="rmci-button rmci-form-submit-btn" @click="closeDateErrorModal">Okay</button>
        </div>
    </div>

    <!-- Category Doctors Modal -->
    <div v-if="isCategoryModalOpen" class="rmci-modal-overlay" role="dialog" aria-modal="true" @click.self="closeCategoryModal">
        <div class="rmci-modal-content rmci-category-modal-content">
            <button class="rmci-close-button" @click="closeCategoryModal" aria-label="Close dialog">&times;</button>
            <div class="rmci-category-modal-header">
                <h2>{{ getCategoryName(selectedCategory) }} Specialists</h2>
            </div>
            <div class="rmci-category-modal-search">
                <div class="rmci-search-bar">
                    <label for="rmci-modalSearchInput" class="rmci-visually-hidden">Search in this category</label>
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="rmci-modalSearchInput" placeholder="Search doctor by name or specialty..." v-model="modalSearchTerm">
                    <button v-if="modalSearchTerm" class="rmci-search-clear-btn" @click="modalSearchTerm = ''" aria-label="Clear search">
                        <i class="fa-solid fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="rmci-category-modal-body" ref="categoryModalBodyRef">
                <div v-if="doctorsByCategory.length > 0" class="rmci-doctors-grid modal-grid">
                     <div v-for="doctor in doctorsByCategory" :key="doctor.id"
                        class="rmci-doctor-card"
                        :class="{ 'active-card': selectedDoctor && selectedDoctor.id === doctor.id }"
                        @click="openDetailsModal(doctor)">
                        <div v-if="selectedDoctor && selectedDoctor.id === doctor.id" class="rmci-selected-checkmark">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <div class="rmci-doctor-card-image">
                            <img :src="doctor.image" :alt="`Photo of ${doctor.name}`" loading="lazy">
                        </div>
                        <div class="rmci-doctor-info">
                            <h3 class="rmci-doctor-name">{{ doctor.name }}</h3>
                            <p class="rmci-doctor-credentials">M.D.<span v-if="doctor.rank">, {{ doctor.rank }}</span></p>
                            <p class="rmci-doctor-specialty">{{ doctor.specialty }}</p>
                        </div>
                        <div class="rmci-doctor-actions">
                             <button class="rmci-button rmci-view-profile-btn">View Profile</button>
                             <button class="rmci-button rmci-book-now-btn" @click.stop="openAppointmentFromCard(doctor)">
                                Book Appointment
                            </button>
                        </div>
                     </div>
                </div>
                <div v-else class="rmci-no-results-message">
                    <p>No specialists found in this category.</p>
                </div>
            </div>
        </div>
    </div>

</template>


<script setup>
import { ref, reactive, computed, onMounted, onUnmounted, nextTick } from 'vue';
// Import doctor images
import drJessJardinImg from '@/assets/image/doctors/dr.jess.png'; // Specific photo for Dr. Jess Jardin
import unknownDoctorImg from '@/assets/image/doctors/unknown-doctor.png'; // Used for other male doctors
import draMoniqueImg from '@/assets/image/doctors/dra.monique.png'; // Specific photo for Dr. Jardin-Quing
import drQuingImg from '@/assets/image/doctors/dr.quing.png'; // Specific photo for Dr. Quing
// import unknownImg from '@/assets/image/doctors/unknown.jpg'; // Generic placeholder, can be used for female doctors too
// import draAmatongImage from '@/assets/image/doctors/dra-amatong.jpg'; // 1. Import the new image here

// --- State Management ---

// Doctor Data
const allDoctors = ref([
    // Leadership / Known Images
    { id: 1, name: "JESUS RESURRECCION M. JARDIN", rank: "FPSO-HNS", category: "ent", specialty: "ENT-HNS", contact: "09166561411 / 09534677622", schedule: "By Appointment", room: "ENT CLINIC", bio: "A highly experienced ENT specialist with extensive expertise in Otolaryngology. He is dedicated to providing compassionate and comprehensive care to all his patients.", image: drJessJardinImg },
    { id: 2, name: "MONIQUE LUCIA A. JARDIN-QUING", rank: "FPSO-HNS", category: "ent", specialty: "ENT-HNS", contact: "09166561411 / 09534677622", schedule: "By Appointment", room: "ENT CLINIC", bio: "The Medical Director and an active ENT-HNS consultant, specializing in head and neck surgery.", image: draMoniqueImg },
    { id: 3, name: "RICHARD D. QUING", rank: "DPBS", category: "surgery", specialty: "Surgery", contact: "09669548099", schedule: "By Appointment", room: "109", bio: "Heads the Quality Assurance Department and specializes in plastic surgery, burn and wound care.", image: drQuingImg },

    // ENT-HNS
    { id: 4, name: "MUNDO, NATHALIE PANCHO", rank: "FPSO-HNS", category: "ent", specialty: "ENT-HNS", contact: "09166561411", schedule: "By Appointment", room: "ENT CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 5, name: "TARUC, LARSON E.", rank: "DPBO-HNS", category: "ent", specialty: "ENT-HNS", contact: "09166561411", schedule: "By Appointment", room: "ENT CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 6, name: "VILLAN, WILHEMA M.", rank: "DPBO-HNS", category: "ent", specialty: "ENT-HNS", contact: "09166561411", schedule: "By Appointment", room: "ENT CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 27, name: "FLORES, ELLAINE CHEZY G.", rank: null, category: "ent", specialty: "ENT-HNS", contact: "09166561411", schedule: "By Appointment", room: "ENT CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Surgery
    { id: 7, name: "INRES, EDGAR SHAUN REY", rank: null, category: "surgery", specialty: "Surgery", contact: "09669548099", schedule: "By Appointment", room: "109", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Family & Occupational Medicine (Category: general)
    { id: 8, name: "ADIQUE, VIVIAN S.", rank: "DPCOM", category: "general", specialty: "Occupational Medicine", contact: "09364500413 / 09971486350", schedule: "By Appointment", room: "104", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 9, name: "ATUN, RUEL B.", rank: "DPCOM, DPAFP", category: "general", specialty: "Family Medicine", contact: "09361768349 / 09971486350", schedule: "By Appointment", room: "104", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 10, name: "DAVIS, DONNA BELLA Z.", rank: "DPAFP, FPCOM", category: "general", specialty: "Family Medicine", contact: "09364500413", schedule: "By Appointment", room: "104", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Internal Medicine
    { id: 11, name: "AUSTRIA, RHEA JIMENEZ", rank: null, category: "internal-medicine", specialty: "Internal Medicine", contact: "09077431634 / 09669548099", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 12, name: "LUARDO-TARUC, ABEGAIL CARMIE N.", rank: "FPCP", category: "internal-medicine", specialty: "Internal Medicine", contact: "09052045311 / 09077431634", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 13, name: "LAMIQUE, JOHN NORIEL", rank: "DPCP", category: "internal-medicine", specialty: "Internal Medicine", contact: "09052045311 / 09199277675", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 14, name: "OZTEMIZ, HAKAN ANTHONY", rank: "DPCP", category: "internal-medicine", specialty: "Internal Medicine", contact: "09052045311 / 09077431634", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 15, name: "AMANTID, RONALD CARLOS", rank: "DPCP", category: "internal-medicine", specialty: "Internal Medicine", contact: "09052045311 / 09077431634", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 16, name: "MURILLO, ZHY ANDREA G.", rank: "DPCP", category: "internal-medicine", specialty: "Internal Medicine", contact: "09052045311 / 09077431634", schedule: "By Appointment", room: "111", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // OB-GYNE
    { id: 17, name: "BALONCIO, JOANNE R.", rank: "DPOGS", category: "obgyne", specialty: "OB-GYNE", contact: "09352765127", schedule: "By Appointment", room: "108", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 18, name: "LABIS-TAMSI, GEORGINA GLADDYS B.", rank: "FPOGS", category: "obgyne", specialty: "OB-GYNE", contact: "09352765127", schedule: "By Appointment", room: "108", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 28, name: "CATAYLO, EMIELYN MAE GALANG", rank: null, category: "obgyne", specialty: "OB-GYNE", contact: "09754062009", schedule: "By Appointment", room: "108", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 29, name: "BALANO, APRIL JOY", rank: null, category: "obgyne", specialty: "OB-GYNE", contact: "09754062009", schedule: "By Appointment", room: "108", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Ophthalmology
    { id: 19, name: "MAGINALANG, NAZIFA", rank: "FPAO", category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 20, name: "PAASA, STRICKLYN", rank: "DPBO", category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 21, name: "SINADJAN, MARLENE R.", rank: "DPBO", category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 22, name: "ADIONG, NASEEFAH", rank: null, category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 30, name: "COLLERA, JOANNE CONCEPTION", rank: "FPAO", category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 31, name: "DADAOANG, DANMARI", rank: null, category: "ophthalmology", specialty: "Ophthalmology", contact: "09265122322 / 09350724361", schedule: "By Appointment", room: "OPHTHA CLINIC", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Pediatrics
    { id: 23, name: "GAMULO, ANNA JANINE B.", rank: "DPPS", category: "pediatrics", specialty: "Pediatrics", contact: "09364572785 / 09658661877", schedule: "By Appointment", room: "110", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 24, name: "MACADAEG, GEENEN TIAMSON", rank: "DPPS", category: "pediatrics", specialty: "Pediatrics", contact: "09364572785 / 09658661877", schedule: "By Appointment", room: "110", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 25, name: "OCHO-ORTENCIO, RONA D.", rank: "DPPS", category: "pediatrics", specialty: "Pediatrics", contact: "09364572785", schedule: "By Appointment", room: "110", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
    { id: 32, name: "DOLLAGA, REGINA A.", rank: null, category: "pediatrics", specialty: "Pediatrics", contact: "09658661877", schedule: "By Appointment", room: "110", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },

    // Orthopedics
    { id: 26, name: "CHAN, JOBERT", rank: null, category: "orthopedics", specialty: "Orthopedics", contact: "09669548099", schedule: "By Appointment", room: "109", bio: "A dedicated medical professional providing expert care to patients.", image: unknownDoctorImg },
]);

const filterCategories = [
    { name: 'ENT', value: 'ent', icon: 'fa-solid fa-ear-listen' },
    { name: 'Surgery', value: 'surgery', icon: 'fa-solid fa-syringe' },
    { name: 'Pediatrics', value: 'pediatrics', icon: 'fa-solid fa-baby' },
    { name: 'Internal Medicine', value: 'internal-medicine', icon: 'fa-solid fa-notes-medical' },
    { name: 'OB-GYNE', value: 'obgyne', icon: 'fa-solid fa-person-pregnant' },
    { name: 'Ophthalmology', value: 'ophthalmology', icon: 'fa-solid fa-eye' },
    { name: 'Orthopedics', value: 'orthopedics', icon: 'fa-solid fa-bone' },
    { name: 'Family & Occupational', value: 'general', icon: 'fa-solid fa-house-medical' },
    { name: 'Cardiology', value: 'cardiology', icon: 'fa-solid fa-heart-pulse' },
    { name: 'All Specialists', value: 'all', icon: 'fa-solid fa-users' }
];

// Modal State
const isDetailsModalOpen = ref(false);
const isAppointmentModalOpen = ref(false);
const isConfirmModalOpen = ref(false);
const isDateErrorModalOpen = ref(false);
const isCategoryModalOpen = ref(false);
const selectedCategory = ref(null);
const modalSearchTerm = ref('');
const selectedDoctor = ref(null);
const returnToCategoryModal = ref(false);
const categoryModalBodyRef = ref(null);
const categoryModalScrollTop = ref(0);

// --- Accessibility State ---
const detailsModalRef = ref(null);
const appointmentModalRef = ref(null);
const confirmModalRef = ref(null);
const dateErrorModalRef = ref(null);
const lastActiveElement = ref(null);
// Appointment Form State
const appointmentData = reactive({
    Doctor_Name: '',
    Doctor_Category: '',
    Patient_Name: '',
    Patient_Email: '',
    Patient_Phone: '',
    Preferred_Date: '',
    MESSAGE: '',
});
const isSubmittingAppointment = ref(false);
const appointmentSuccess = ref(false);
const appointmentError = ref('');

// --- Computed Properties ---

const minDate = computed(() => new Date().toISOString().split('T')[0]);
const appointmentMessageLength = computed(() => appointmentData.MESSAGE.length);
const formattedPreferredDate = computed(() => {
    if (!appointmentData.Preferred_Date) return '';
    const date = new Date(appointmentData.Preferred_Date);
    return date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
});

const doctorsByCategory = computed(() => {
    let docs = [];
    if (selectedCategory.value === 'all') {
        docs = allDoctors.value; // Show all doctors
    } else if (selectedCategory.value) {
        docs = allDoctors.value.filter(doc => doc.category === selectedCategory.value);
    }
    
    if (modalSearchTerm.value.trim()) {
        const lower = modalSearchTerm.value.toLowerCase();
        docs = docs.filter(doc => doc.name.toLowerCase().includes(lower) || (doc.specialty && doc.specialty.toLowerCase().includes(lower)));
    }
    
    // Sort the final list alphabetically by name
    docs.sort((a, b) => a.name.localeCompare(b.name));
    
    return docs;
});

function getCategoryName(value) {
    const cat = filterCategories.find(c => c.value === value);
    return cat ? cat.name : '';
}

function handleCategoryClick(categoryValue) {
    selectedCategory.value = categoryValue;
    modalSearchTerm.value = ''; // Reset modal search when opening
    isCategoryModalOpen.value = true;
    setMainContentInert(true);
}

function closeCategoryModal() {
    isCategoryModalOpen.value = false;
    setMainContentInert(false);
}

async function openAppointmentFromCard(doctor) {
    lastActiveElement.value = document.activeElement;
    selectedDoctor.value = doctor;

    if (isCategoryModalOpen.value) {
        if (categoryModalBodyRef.value) {
            categoryModalScrollTop.value = categoryModalBodyRef.value.scrollTop;
        }
        isCategoryModalOpen.value = false;
        returnToCategoryModal.value = true;
    } else {
        returnToCategoryModal.value = false;
    }

    isAppointmentModalOpen.value = true;
    setMainContentInert(true);

    await nextTick();
    appointmentModalRef.value?.querySelector('input, button')?.focus();

    // Reset form state
    appointmentSuccess.value = false;
    appointmentError.value = '';
    Object.assign(appointmentData, {
        Doctor_Name: selectedDoctor.value.name,
        Doctor_Category: selectedDoctor.value.category,
        Patient_Name: '', Patient_Email: '', Patient_Phone: '',
        Preferred_Date: '', MESSAGE: '',
    });
}

async function openDetailsModal(doctor) {
    lastActiveElement.value = document.activeElement;
    selectedDoctor.value = doctor;

    if (isCategoryModalOpen.value) {
        if (categoryModalBodyRef.value) {
            categoryModalScrollTop.value = categoryModalBodyRef.value.scrollTop;
        }
        isCategoryModalOpen.value = false;
        returnToCategoryModal.value = true;
    } else {
        returnToCategoryModal.value = false;
    }

    isDetailsModalOpen.value = true;
    setMainContentInert(true);

    await nextTick();
    detailsModalRef.value?.focus();
}

function closeDetailsModal(restoreCategory = true) {
    isDetailsModalOpen.value = false;
    
    if (restoreCategory && returnToCategoryModal.value) {
        isCategoryModalOpen.value = true;
        returnToCategoryModal.value = false;
        nextTick(() => {
            if (categoryModalBodyRef.value) {
                categoryModalBodyRef.value.scrollTop = categoryModalScrollTop.value;
            }
        });
    } else if (!restoreCategory) {
        // Transitioning to another modal, do nothing
    } else {
        if (!isCategoryModalOpen.value && !isAppointmentModalOpen.value) {
            setMainContentInert(false);
        }
        lastActiveElement.value?.focus();
    }
}

async function openAppointmentModal() {
    closeDetailsModal(false); // Close details modal first, don't restore category yet
    
    // We need to save the active element again if it was inside the previous modal
    lastActiveElement.value = document.activeElement;

    isAppointmentModalOpen.value = true;
    setMainContentInert(true);

    await nextTick();
    appointmentModalRef.value?.querySelector('input, button')?.focus();

    // Reset form state
    appointmentSuccess.value = false;
    appointmentError.value = '';
    Object.assign(appointmentData, {
        Doctor_Name: selectedDoctor.value.name,
        Doctor_Category: selectedDoctor.value.category,
        Patient_Name: '', Patient_Email: '', Patient_Phone: '',
        Preferred_Date: '', MESSAGE: '',
    });
}

function closeAppointmentModal() {
    isAppointmentModalOpen.value = false;
    
    if (returnToCategoryModal.value) {
        isCategoryModalOpen.value = true;
        returnToCategoryModal.value = false;
        nextTick(() => {
            if (categoryModalBodyRef.value) {
                categoryModalBodyRef.value.scrollTop = categoryModalScrollTop.value;
            }
        });
    } else {
        if (!isCategoryModalOpen.value && !isDetailsModalOpen.value) {
            setMainContentInert(false);
        }
        lastActiveElement.value?.focus();
    }
}

async function handleAppointmentSubmit() {
    // Validate date
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const selected = new Date(appointmentData.Preferred_Date);

    if (selected < today) {
        isDateErrorModalOpen.value = true;
        return;
    }
    lastActiveElement.value = document.activeElement;
    isConfirmModalOpen.value = true;

    await nextTick();
    confirmModalRef.value?.querySelector('button')?.focus();
}

async function confirmAndSubmitAppointment() {
    isConfirmModalOpen.value = false;
    isSubmittingAppointment.value = true;
    appointmentError.value = '';

    const controller = new AbortController();
    const timeoutId = setTimeout(() => controller.abort(), 15000); 

    const formData = new FormData();
    for (const key in appointmentData) {
        formData.append(key, appointmentData[key]);
    }

    try {
        // Define the base URL for your backend.
        // For development, this is typically where your local server (XAMPP) is running.
        const apiBaseUrl = 'http://localhost/ReverMedicalCenter/backend';
        const backendUrl = `${apiBaseUrl}/php_mailer/handle-appointment.php`;
        const response = await fetch(backendUrl, {
            method: 'POST',
            body: formData,
            signal: controller.signal, // Add abort signal to the request
        });

        clearTimeout(timeoutId); // Clear the timeout if the request completes

        const result = await response.json();

        if (!response.ok || !result.success) {
            if (response.status >= 500) {
                throw new Error('A server error occurred. Please try again later.');
            }
            throw new Error(result.message || 'An unknown error occurred.');
        }

        appointmentSuccess.value = true;
        // Auto-close the modal after 5 seconds
        setTimeout(() => {
            closeAppointmentModal();
        }, 5000);

    } catch (error) {
        console.error("Appointment submission error:", error);
        if (error.name === 'AbortError') {
            appointmentError.value = 'The request timed out. Please check your connection and try again.';
        } else if (error.message === 'Failed to fetch') {
            appointmentError.value = 'Connection failed. Please check if XAMPP is running or CORS is enabled.';
        } else {
            appointmentError.value = error.message || 'A network error occurred. Please try again.';
        }
    } finally {
        isSubmittingAppointment.value = false;
    }
}

function closeConfirmModal() {
    isConfirmModalOpen.value = false;
    lastActiveElement.value?.focus();
}

async function closeDateErrorModal() {
    isDateErrorModalOpen.value = false;
    lastActiveElement.value?.focus();
}

function setMainContentInert(isInert) {
    const mainContent = document.getElementById('main-content');
    if (mainContent) {
        mainContent.inert = isInert;
        mainContent.setAttribute('aria-hidden', isInert.toString());
    }
    if (isInert) {
        document.body.classList.add('modal-open');
    } else {
        document.body.classList.remove('modal-open');
    }
}

function trapFocus(event) {
    if (event.key !== 'Tab') return;

    const modalRef = 
        isAppointmentModalOpen.value ? appointmentModalRef :
        isConfirmModalOpen.value ? confirmModalRef :
        isDateErrorModalOpen.value ? dateErrorModalRef :
        detailsModalRef;

    const modalElement = modalRef.value;
    if (!modalElement) return;

    const focusableElements = modalElement.querySelectorAll(
        'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );

    const firstElement = focusableElements[0];
    const lastElement = focusableElements[focusableElements.length - 1];

    if (event.shiftKey) { // Shift + Tab
        if (document.activeElement === firstElement) {
            lastElement.focus();
            event.preventDefault();
        }
    } else { // Tab
        if (document.activeElement === lastElement) {
            firstElement.focus();
            event.preventDefault();
        }
    }
}

onMounted(async () => {
    window.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        if (isDateErrorModalOpen.value) closeDateErrorModal();
        else if (isConfirmModalOpen.value) closeConfirmModal();
        else if (isAppointmentModalOpen.value) closeAppointmentModal();
        else if (isCategoryModalOpen.value) closeCategoryModal();
        else if (isDetailsModalOpen.value) closeDetailsModal();
    });
});

onUnmounted(() => {
    // Cleanup logic if needed
});
</script>

<style scoped>
/* --- Infinite Scroll Loader --- */
.rmci-infinite-scroll-loader {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    padding: 20px;
    color: var(--text-color-gray);
    font-weight: 500;
}

.rmci-infinite-scroll-loader .rmci-btn-spinner {
    visibility: visible;
    opacity: 1;
    position: static;
    transform: none;
    border: 3px solid rgba(52, 189, 223, 0.2); /* Primary color with alpha */
    border-top-color: var(--primary-color);
}

.rmci-load-more-container {
    text-align: center;
    margin-top: 40px;
    margin-bottom: 20px;
}

/* ==================================================
   DOCTORS PAGE STYLES
   ================================================== */

.rmci-doctors-page-container, .rmci-section-header {
    padding: 30px 20px;
}

.rmci-section-header {
    text-align: center;
    margin-bottom: 50px;
}

.rmci-section-header-title {
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 800;
    color: var(--text-color-black);
    margin-bottom: 10px;
}

.rmci-section-header p {
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 650px;
    margin: 0 auto;
}

/* --- Filter Chips --- */
.rmci-category-grid-container {
    margin-bottom: 50px;
}

.rmci-category-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}

.rmci-category-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    background-color: #fff;
    border: 2px solid #f0f4f8;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    height: 100%;
    min-height: 350px;
}

.rmci-category-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    border-color: var(--primary-color);
}

.rmci-category-icon-wrapper {
    font-size: 64px;
    color: var(--primary-color);
    margin-bottom: 25px;
    transition: transform 0.3s ease;
}

.rmci-category-card:hover .rmci-category-icon-wrapper {
    transform: scale(1.1);
}

.rmci-category-name {
    font-weight: 700;
    color: var(--text-color-black);
    font-size: 20px;
}

.rmci-category-card.active {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px rgba(52, 189, 223, 0.3);
}

.rmci-category-card.active .rmci-category-icon-wrapper,
.rmci-category-card.active .rmci-category-name {
    color: #fff;
}

/* --- Doctors Grid --- */
.rmci-doctors-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 40px;
    align-items: stretch;
}

.rmci-doctor-card {
    background-color: var(--background-color-white);
    border-radius: 16px; /* Mas rounded corners */
    box-shadow: 0 4px 20px rgba(0,0,0,0.05); /* Mas soft na shadow */
    border: 1px solid #f0f4f8; /* Subtle border */
    transition: all 0.3s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px;
    text-align: center;
    height: 100%;
    position: relative;
}

.rmci-doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    border-color: var(--primary-color);
}

.rmci-doctor-card.active-card {
    border: 2px solid var(--primary-color);
    background-color: rgba(52, 189, 223, 0.05); /* Light blue tint */
    box-shadow: 0 0 15px rgba(52, 189, 223, 0.2); /* Subtle glow */
}

.rmci-selected-checkmark {
    position: absolute;
    top: 10px;
    right: 10px;
    color: var(--primary-color);
    font-size: 24px;
    z-index: 10;
    background-color: #fff;
    border-radius: 50%;
    line-height: 1;
}

.rmci-doctor-card-image {
    width: 100%;
    max-width: 180px; /* Reduced size to fit 3 columns better */
    aspect-ratio: 4 / 5; /* Portrait aspect ratio */
    border-radius: 12px;
    overflow: hidden;
    flex-shrink: 0;
    margin: 0 auto 15px auto; /* Center the image */
}

.rmci-doctor-card-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover; /* Zooms and crops the image */
    object-position: top; /* Focuses on the top part (head) */
}

.rmci-doctor-info {
    padding: 0;
    flex-grow: 1;
    text-align: center;
    display: flex;
    flex-direction: column;
    width: 100%;
}

.rmci-doctor-name {
    font-size: 16px;
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 5px;
    line-height: 1.3;
}

.rmci-doctor-specialty {
    font-size: 13px;
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 10px;
}

.rmci-doctor-meta {
    font-size: 14px;
    color: var(--text-color-gray);
    display: flex;
    align-items: center;
    gap: 8px;
}

.rmci-doctor-actions {
    margin-left: 0;
    padding-left: 0;
    display: flex;
    flex-direction: row;
    gap: 10px;
    width: 100%;
    margin-top: auto;
    padding-top: 25px;
    border-top: 1px solid #f0f4f8; /* Separator line */
}

.rmci-view-profile-btn,
.rmci-book-now-btn {
    white-space: normal;
    font-size: 13px;
    padding: 8px;
    flex: 1;
}

.rmci-view-profile-btn {
    background-color: transparent;
    color: var(--text-color-gray);
    border: 1px solid #e0e6ed; /* Light border */
    transition: all 0.3s ease;
}

.rmci-view-profile-btn:hover {
    background-color: #f8fafd; /* Very light blue on hover */
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.rmci-book-now-btn {
    background-color: var(--primary-color); /* Ginawang solid primary color */
    color: #fff; /* Puti ang text para sa contrast */
    border: 1px solid var(--primary-color); /* Tinugma ang border sa background */
    transition: all 0.3s ease;
}

.rmci-book-now-btn:hover {
    background-color: var(--button-background); /* Mas dark na shade pag-hover */
    border-color: var(--button-background);
}

/* ==================================================
   MODAL STYLES
   ================================================== */

/* --- Base Modal Styles --- */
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
    z-index: 2000; /* Higher than chatbot (1000) so modal is always on top */
    padding: 20px;
}

.rmci-modal-content {
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 800px;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
    animation: slideInUp 0.4s ease-out;
    outline: none; /* Remove focus outline from the modal container itself */
}

.rmci-close-button {
    position: absolute;
    top: 15px;
    right: 20px;
    font-weight: bold;
    color: #aaa;
    cursor: pointer;
    transition: color 0.3s ease;
    background: none;
    border: none;
    padding: 0;
    line-height: 0.8;
    font-size: 32px;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.rmci-close-button:hover {
    color: #333;
}

.rmci-back-button {
    position: absolute;
    top: 15px;
    left: 20px;
    background: none;
    border: none;
    font-size: 16px;
    font-weight: 600;
    color: #aaa;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: color 0.3s ease;
    z-index: 10;
    padding: 0;
    height: 32px;
}

.rmci-back-button:hover {
    color: #333;
}

/* Helper class to prevent background scroll when a modal is open */
.modal-open {
    overflow: hidden;
}

/* --- Category Modal Styles --- */
.rmci-category-modal-content {
    max-width: 1200px;
    width: 95%;
    height: 90vh;
    display: flex;
    flex-direction: column;
}

.rmci-category-modal-header {
    padding: 20px 30px;
    border-bottom: 1px solid #eee;
}

.rmci-category-modal-header h2 {
    margin: 0;
    color: var(--primary-color);
    font-size: 24px;
}

.rmci-category-modal-search {
    padding: 20px 30px 10px 30px;
    border-bottom: none;
    background-color: #fff;
    position: sticky;
    top: 0;
    z-index: 10;
}

.rmci-category-modal-search .rmci-search-bar {
    position: relative;
    max-width: 100%;
}

.rmci-category-modal-search .rmci-search-bar i.fa-magnifying-glass {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-color-gray);
    font-size: 16px;
    pointer-events: none;
}

.rmci-category-modal-search input {
    width: 100%;
    padding: 12px 40px 12px 45px; /* Right padding for clear button */
    border-radius: 8px;
    border: 1px solid #e0e6ed;
    font-size: 16px;
    background-color: #f8fafd;
    transition: all 0.3s ease;
}

.rmci-category-modal-search input:focus {
    outline: none;
    border-color: var(--primary-color);
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(52, 189, 223, 0.15);
}

.rmci-search-clear-btn {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    padding: 5px;
    font-size: 14px;
}

.rmci-no-results-message {
    text-align: center;
    padding: 40px 20px;
}

.rmci-category-modal-body {
    padding: 30px;
    overflow-y: auto;
    flex: 1;
}

@media (max-width: 768px) {
    .rmci-category-modal-header,
    .rmci-category-modal-search,
    .rmci-category-modal-body {
        padding: 15px 20px;
    }
}

/* --- Details Modal --- */
.rmci-modal-body {
    display: flex;
    padding: 40px;
    gap: 30px;
}

.rmci-modal-body img {
    width: 200px;
    height: 250px; /* Portrait height */
    border-radius: 12px;
    border: 1px solid #eee;
    align-self: flex-start;
    object-fit: cover;
    object-position: top;
}

.rmci-modal-details {
    flex: 1;
}

.rmci-modal-details h2 {
    font-size: 28px;
    margin-bottom: 2px;
    line-height: 1.3;
}

.rmci-modal-details #modalDoctorSpecialty {
    font-size: 18px;
    color: var(--primary-color);
    font-weight: 600;
    margin-bottom: 20px;
}

.rmci-doctor-credentials {
    color: var(--text-color-gray);
    font-weight: 500;
    margin-bottom: 8px;
    margin-top: 0;
}

.rmci-doctor-info .rmci-doctor-credentials {
    font-size: 15px;
}

.rmci-modal-details .rmci-doctor-credentials {
    font-size: 18px;
}

.rmci-modal-details #modalDoctorSpecialty {
    font-weight: 600;
}

.rmci-modal-info-group {
    margin-bottom: 20px;
    line-height: 1.8;
    color: var(--text-color-gray);
}

.rmci-modal-info-group p {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.rmci-modal-info-group i {
    color: var(--primary-color);
    margin-top: 5px;
}

#modalDoctorBio {
    line-height: 1.7;
    margin-bottom: 30px;
}

.rmci-modal-appointment-btn {
    width: 100%;
    padding: 12px;
    font-size: 16px;
}

/* --- Appointment & Confirmation Modals --- */
.rmci-appointment-modal-content,
.rmci-confirmation-modal-content {
    max-width: 600px;
}

.rmci-appointment-form-container {
    padding: 30px;
}

.rmci-appointment-form-container h2 {
    text-align: center;
    font-size: var(--wp-represent-font-size-large);
    margin-bottom: 10px;
    color: var(--text-color-black);
}

.rmci-appointment-form-container p {
    text-align: center;
    margin-bottom: 30px;
    color: var(--text-color-gray);
}

.rmci-form-group-row {
    display: flex;
    gap: 20px;
}

.rmci-form-group {
    margin-bottom: 20px;
    width: 100%;
    position: relative; /* Needed for counter positioning */
}

.rmci-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--text-color-black);
    text-align: left;
}

.rmci-form-group input,
.rmci-form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    font-family: inherit;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}

.rmci-form-group input:focus,
.rmci-form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 189, 223, 0.2);
}

.rmci-form-button-group {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.rmci-form-submit-btn {
    flex-grow: 1; /* Allow buttons to grow */
    padding: 15px;
    font-size: 16px;
    position: relative;
}

/* --- Form Messages (Success/Error) --- */
.rmci-form-success-message {
    background-color: #f0f8ff;
    border: 1px solid var(--primary-color);
    border-radius: 10px;
    padding: 40px;
    text-align: center;
}

.rmci-form-success-message i {
    font-size: 48px;
    color: var(--primary-color);
    margin-bottom: 20px;
}

.rmci-form-success-message h3 {
    font-size: 24px;
    color: var(--text-color-black);
    margin-bottom: 10px;
}

.rmci-form-success-message p {
    color: var(--text-color-gray);
}

.rmci-form-error-message {
    color: #D93025;
    background-color: #F8D7DA;
    border: 1px solid #F5C6CB;
    padding: 10px 15px;
    border-radius: 4px;
    margin-bottom: 15px;
    font-size: 14px;
    text-align: center;
}

/* --- Character Counter --- */
.rmci-char-counter {
    position: absolute;
    bottom: 12px;
    right: 15px;
    font-size: 12px;
    color: var(--text-color-gray);
    background-color: #fff;
    padding: 0 5px;
    transition: color 0.3s ease;
}

.rmci-char-counter.limit-reached {
    color: #d9534f;
    font-weight: 500;
}

/* --- Button Loading State --- */
.rmci-form-submit-btn.loading {
    cursor: wait;
    color: transparent !important; /* Hide text by making it transparent */
}

.rmci-form-submit-btn.loading:hover {
    background-color: var(--primary-color); /* Keep original loading background on hover */
    color: transparent !important;
    cursor: wait;
}

.rmci-form-submit-btn.loading .rmci-btn-text {
    visibility: hidden;
}

.rmci-form-submit-btn.loading .rmci-btn-spinner {
    visibility: visible;
    opacity: 1;
}

.rmci-btn-spinner {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: button-spin 1s linear infinite;
    visibility: hidden;
    opacity: 0;
}

/* --- Confirmation Modal Specifics --- */
.rmci-confirmation-modal-content .rmci-btn-spinner {
    /* Ensure spinner inside confirmation button is also white */
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top-color: #fff;
}
.rmci-form-cancel-btn .rmci-btn-spinner {
    /* Style for spinner if you ever add it to a cancel button */
    border-top-color: var(--text-color-black);
}
.rmci-confirmation-modal-content {
    max-width: 450px;
    text-align: center;
    padding: 40px;
}

.rmci-confirmation-modal-content h2 {
    font-size: var(--wp-represent-font-size-medium);
    margin-bottom: 15px;
    color: var(--text-color-black);
}

.rmci-confirmation-modal-content p {
    color: var(--text-color-gray);
    line-height: 1.7;
    margin-bottom: 30px;
}

.rmci-confirmation-modal-content .rmci-form-submit-btn,
.rmci-confirmation-modal-content .rmci-form-cancel-btn {
    width: 100%;
}

.rmci-form-cancel-btn {
    background-color: #f0f0f0;
    color: var(--text-color-black);
    border: 1px solid #ddd;
}
.rmci-form-cancel-btn:hover {
    background-color: #e0e0e0;
}

/* ==================================================
   GLOBAL ANIMATIONS & UTILITIES
   ================================================== */

@keyframes button-spin {
    from {
        transform: translate(-50%, -50%) rotate(0deg);
    }
    to {
        transform: translate(-50%, -50%) rotate(360deg);
    }
}
@keyframes slideInUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Transition for Doctor List */
.doctor-list-enter-active,
.doctor-list-leave-active {
  transition: all 0.5s cubic-bezier(0.55, 0, 0.1, 1);
}
.doctor-list-enter-from,
.doctor-list-leave-to {
  opacity: 0;
  transform: scale(0.95) translateY(20px);
}
.doctor-list-leave-active {
  position: absolute;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Utility class for accessibility */
.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
}

/* ==================================================
   RESPONSIVE STYLES
   ================================================== */

@media (max-width: 1024px) {
    .rmci-doctors-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .rmci-modal-body {
        padding: 30px 20px;
        flex-direction: column; /* Stack image and details vertically */
        align-items: center;
        text-align: left; /* Align text to left for better readability */
    }

    .rmci-doctors-header {
        font-size: 32px;
    }

    .rmci-modal-body img {
        width: 150px;
        height: 150px;
        align-self: center; /* Center image */
        margin-bottom: 20px;
    }

    .rmci-modal-info-group p {
        justify-content: flex-start; /* Align icons/text to start */
    }

    .rmci-modal-details {
        width: 100%; /* Ensure details take full width */
        text-align: left;
    }

    .rmci-appointment-form-container .rmci-form-group-row {
        flex-direction: column;
        gap: 0;
    }

    .rmci-category-grid-container {
        /* Removed horizontal scroll styles */
    }

    .rmci-category-grid {
        /* Changed from horizontal scroll to a wrapping grid */
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .rmci-category-card {
        /* Adjusted size for the new grid layout */
        min-height: 160px;
        padding: 20px;
    }

    .rmci-category-modal-content .rmci-doctors-grid {
        grid-template-columns: 1fr;
    }
    
    .rmci-category-modal-content {
        height: 85vh; /* Adjust height for mobile browsers */
        width: 95%; /* Add margin on sides */
    }

    .rmci-category-card .rmci-category-icon-wrapper {
        font-size: 32px;
        margin-bottom: 10px;
    }

    .rmci-category-card .rmci-category-name {
        font-size: 14px;
    }

    /* Adjust generic modal content width */
    .rmci-modal-content {
        width: 95%;
        max-height: 90vh;
    }
    
    .rmci-appointment-form-container {
        padding: 20px; /* Reduce padding */
    }
}

@media (max-width: 576px) {
    .rmci-doctors-grid {
        grid-template-columns: 1fr; /* Switch to 1 column for better fit */
        gap: 10px;
    }

    .rmci-doctor-card {
        padding: 15px 10px;
    }

    .rmci-doctor-card-image {
        width: 120px; /* Slightly larger for single column */
        height: 120px;
        margin-bottom: 10px;
    }

    .rmci-doctor-name {
        font-size: 16px;
    }

    .rmci-doctor-specialty {
        font-size: 14px;
    }

    .rmci-doctor-actions {
        flex-direction: column;
        gap: 8px;
        padding-top: 15px;
    }
    
    /* Ensure modal title doesn't overflow */
    .rmci-modal-details h2 {
        font-size: 22px;
    }
}
</style>
