<template>
  <main>
    <div class="rmci-main-container">
                    <section class="rmci-home-container">
                        <div class="rmci-hero-content">
                            <h1 class="rmci-hero-title">"Your Reliable <span>Health Care Partner"</span></h1>
                            <p class="rmci-hero-subtitle">
                                Level 1 Private Hospital 
                            </p>
                            <div class="rmci-hero-buttons">
                                <router-link :to="{ name: 'Doctors' }" class="rmci-button rmci-hero-btn-primary">Find a Doctor</router-link>
                                <router-link :to="{ name: 'Services' }" class="rmci-button rmci-hero-btn-secondary">View Services</router-link>
                            </div>
                        </div>
                    </section>
                    
                    <!-- Trust Badges Section -->
                    <section class="rmci-trust-badges-section">
                        <div class="rmci-trust-badges-container">
                            <div class="rmci-trust-badge">
                                <i class="fa-solid fa-shield-alt"></i>
                                <span>Level 1 Hospital</span>
                            </div>
                            <div class="rmci-trust-badge">
                                <i class="fa-solid fa-file-medical"></i>
                                <span>DOH Licensed</span>
                            </div>
                            <div class="rmci-trust-badge">
                                <i class="fa-solid fa-certificate"></i>
                                <span>PhilHealth Accredited</span>
                            </div>
                            <div class="rmci-trust-badge">
                                <i class="fa-solid fa-award"></i>
                                <span>ISO Certified</span>
                            </div>
                            <div class="rmci-trust-badge">
                                <i class="fa-solid fa-heartbeat"></i>
                                <span>24/7 Emergency Care</span>
                            </div>
                        </div>
                    </section>

                    <!-- Why Choose Us Section -->
                    <section class="rmci-why-choose-us-section rmci-home-section" ref="whyChooseUsSectionRef">
                        <div class="rmci-section-header">
                            <h2 class="rmci-section-header-title">Why Choose RMCI?</h2>
                            <p>Your health is our priority. Here’s what sets us apart.</p>
                        </div>
                        <div class="rmci-why-choose-us-content">
                            <div class="rmci-why-choose-us-image swiper-container" ref="doctorSwiperContainer">
                                <div class="swiper-wrapper">
                                    <!-- Slides will be dynamically generated -->
                                    <div class="swiper-slide" v-for="doctor in doctors" :key="doctor.name">
                                        <img :src="doctor.image" :alt="`Photo of ${doctor.name}`" loading="lazy">
                                        <div class="rmci-doctor-slide-overlay">
                                            <div class="rmci-doctor-slide-info">
                                                <h3>{{ doctor.name }}</h3>
                                                <p class="rmci-slide-rank">{{ doctor.rank }}</p>
                                                <p class="rmci-slide-specialty">{{ doctor.specialty }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Add Pagination -->
                                <div class="swiper-pagination rmci-doctor-swiper-pagination"></div>
                                <!-- Add Navigation -->
                                <div class="swiper-button-next rmci-doctor-swiper-button-next">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </div>
                                <div class="swiper-button-prev rmci-doctor-swiper-button-prev">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </div>
                            </div>
                            <div class="rmci-features-grid">
                                <div class="rmci-feature-card">
                                    <div class="rmci-feature-header">
                                        <div class="rmci-feature-icon">
                                            <i class="fa-solid fa-user-doctor"></i>
                                        </div>
                                        <h3>Expert Medical Team</h3>
                                    </div>
                                    <p>Our specialists are highly trained and dedicated to providing compassionate, personalized care.</p>
                                </div>
                                <div class="rmci-feature-card">
                                    <div class="rmci-feature-header">
                                        <div class="rmci-feature-icon">
                                            <i class="fa-solid fa-microscope"></i>
                                        </div>
                                        <h3>Modern Facilities</h3>
                                    </div>
                                    <p>Equipped with state-of-the-art technology for accurate diagnosis and effective treatment.</p>
                                </div>
                                <div class="rmci-feature-card">
                                    <div class="rmci-feature-header">
                                        <div class="rmci-feature-icon">
                                            <i class="fa-solid fa-truck-medical"></i>
                                        </div>
                                        <h3>24/7 Emergency Services</h3>
                                    </div>
                                    <p>Our emergency room is always open and ready to provide immediate medical attention.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Our Core Services Section -->
                    <section class="rmci-services-section rmci-home-section">
                        <div class="rmci-section-header">
                            <h2 class="rmci-section-header-title">Our Core Services</h2>
                            <p>Providing comprehensive care tailored to your needs.</p>
                        </div>
                        <div class="rmci-services-grid">
                            <div class="rmci-service-card">
                                <div class="rmci-service-icon"><i class="fa-solid fa-stethoscope"></i></div>
                                <h3>General Consultation</h3>
                                <p>Expert primary care for routine check-ups and health management for the whole family.</p>
                                <router-link :to="{ name: 'Services' }" class="rmci-service-link">Learn More <i class="fa-solid fa-arrow-right"></i></router-link>
                            </div>
                            <div class="rmci-service-card">
                                <div class="rmci-service-icon"><i class="fa-solid fa-microscope"></i></div>
                                <h3>Laboratory</h3>
                                <p>Comprehensive laboratory tests for accurate and timely results.</p>
                                <router-link :to="{ name: 'Services' }" class="rmci-service-link">Learn More <i class="fa-solid fa-arrow-right"></i></router-link>
                            </div>
                            <div class="rmci-service-card">
                                <div class="rmci-service-icon"><i class="fa-solid fa-baby"></i></div>
                                <h3>Maternity Care</h3>
                                <p>Comprehensive services for expectant mothers, from prenatal to postnatal care.</p>
                                <router-link :to="{ name: 'Services' }" class="rmci-service-link">Learn More <i class="fa-solid fa-arrow-right"></i></router-link>
                            </div>
                            <div class="rmci-service-card">
                                <div class="rmci-service-icon"><i class="fa-solid fa-x-ray"></i></div>
                                <h3>Diagnostic Imaging</h3>
                                <p>State-of-the-art X-ray, CT-Scan, and Ultrasound for accurate diagnoses.</p>
                                <router-link :to="{ name: 'Services' }" class="rmci-service-link">Learn More <i class="fa-solid fa-arrow-right"></i></router-link>
                            </div>
                        </div>
                    </section>

                    <!-- Featured Doctors Section -->
                    <section class="rmci-featured-doctors-section rmci-home-section">
                        <div class="rmci-section-header">
                            <h2 class="rmci-section-header-title">Meet Our Leading Specialists</h2>
                            <p>A team of dedicated professionals committed to your health.</p>
                        </div>
                        <div class="rmci-featured-doctors-grid">
                            <!-- Doctor Card 1 -->
                            <div class="rmci-featured-doctor-card">
                                <div class="rmci-featured-doctor-image">
                                    <img src="@/assets/image/doctors/dr.jess.png" 
                                         alt="Jesus M. Jardin, M.D." loading="lazy" width="150" height="150">
                                </div>
                                <div class="rmci-featured-doctor-info">
                                    <h3>Jesus M. Jardin, M.D.</h3>
                                    <p class="rmci-doctor-credentials">M.D., FPSO-HNS</p>
                                    <p class="rmci-doctor-specialty">Otolaryngologist (ENT-HNS)</p>
                                    <p class="rmci-doctor-bio">With extensive experience as a Medical Director and former PHA president, he provides visionary leadership to RMCI.</p>
                                </div>
                            </div>
                            <!-- Doctor Card 2 -->
                            <div class="rmci-featured-doctor-card">
                                <div class="rmci-featured-doctor-image">
                                    <img src="@/assets/image/doctors/dra.monique.png" 
                                         alt="Monique Lucia A. Jardin-Quing, M.D." loading="lazy" width="150" height="150">
                                </div>
                                <div class="rmci-featured-doctor-info">
                                    <h3>Monique Lucia A. Jardin-Quing, M.D.</h3>
                                    <p class="rmci-doctor-credentials">M.D., FPSO-HNS</p>
                                    <p class="rmci-doctor-specialty">Otolaryngologist (ENT-HNS)</p>
                                    <p class="rmci-doctor-bio">As the Medical Director, she leads our team with a focus on compassionate and high-quality patient care.</p>
                                </div>
                            </div>
                            <!-- Doctor Card 3 -->
                            <div class="rmci-featured-doctor-card">
                                <div class="rmci-featured-doctor-image">
                                    <img src="@/assets/image/doctors/dr.quing.png" 
                                         alt="Richard De Luna Quing, M.D." loading="lazy" width="150" height="150">
                                </div>
                                <div class="rmci-featured-doctor-info">
                                    <h3>Richard De Luna Quing, M.D.</h3>
                                    <p class="rmci-doctor-credentials">M.D., DPBS</p>
                                    <p class="rmci-doctor-specialty">Plastic Surgeon</p>
                                    <p class="rmci-doctor-bio">He heads our Quality Assurance department and specializes in reconstructive and aesthetic surgery.</p>
                                </div>
                            </div>
                        </div>
                        <div class="rmci-view-all-cta">
                            <router-link :to="{ name: 'Doctors' }" class="rmci-button">View All Specialists</router-link>
                        </div>
                    </section>

                    <!-- CTA Section -->
                    <section class="rmci-cta-section-container">
                        <div class="rmci-cta-content">
                            <h2>Ready to Take the Next Step?</h2>
                            <p>Your health is our priority. Find a specialist or get in touch with us today.</p>
                            <div class="rmci-cta-buttons">
                                <router-link :to="{ name: 'Doctors' }" class="rmci-button rmci-cta-btn-primary">Find a Doctor</router-link>
                                <router-link :to="{ name: 'Contact' }" class="rmci-button rmci-cta-btn-secondary">Contact Us</router-link>
                            </div>
                        </div>
                    </section>

                    <!-- News & Announcements Section -->
                    <section class="rmci-news-section rmci-home-section">
                        <div class="rmci-section-header">
                            <h2 class="rmci-section-header-title">Latest News & Announcements</h2>
                            <p>Stay updated with the latest happenings at RMCI.</p>
                        </div>
                        <div class="rmci-news-grid">
                            <!-- News Card 1 -->
                            <div class="rmci-news-card">
                                <div class="rmci-news-card-image">
                                    <router-link :to="{ name: 'Event' }">
                                        <img src="@/assets/image/smiletrain/smile-train-home-page.png" 
                                             alt="A child smiling after a successful Smile Train surgical mission" loading="lazy" width="320" height="220">
                                    </router-link>
                                </div>
                                <div class="rmci-news-card-content">
                                    <div class="rmci-news-meta">
                                        <span class="rmci-news-date">October 26, 2023</span>
                                        <span class="rmci-news-category">Community</span>
                                    </div>
                                    <h3 class="rmci-news-title"><router-link :to="{ name: 'Event' }">Rever Medical Center in Partnership with Smile Train</router-link></h3>
                                    <p class="rmci-news-excerpt">RMCI, in partnership with Smile Train, successfully conducted a free surgical mission, bringing life-changing smiles to children with cleft lip and palate.</p>
                                    <router-link :to="{ name: 'Event' }" class="rmci-news-read-more">Read More <i class="fa-solid fa-arrow-right"></i></router-link>
                                </div>
                            </div>
                            <!-- News Card 2 -->
                            <div class="rmci-news-card">
                                <div class="rmci-news-card-image">
                                    <a href="https://www.philhealth.gov.ph/yakap/" target="_blank" rel="noopener noreferrer">
                                        <img src="@/assets/image/HMO/yakap.jpg"
                                             alt="RMCI's PhilHealth Yakap Program for mothers and newborns" loading="lazy" width="320" height="220">
                                    </a>
                                </div>
                                <div class="rmci-news-card-content">
                                    <div class="rmci-news-meta">
                                        <span class="rmci-news-date">October 15, 2023</span>
                                        <span class="rmci-news-category">Hospital Update</span>
                                    </div>
                                    <h3 class="rmci-news-title"><a href="https://www.philhealth.gov.ph/yakap/" target="_blank" rel="noopener noreferrer">RMCI is a PhilHealth Yakap Provider</a></h3>
                                    <p class="rmci-news-excerpt">We are proud to be an accredited PhilHealth Yakap (Embrace) Package Provider, offering comprehensive maternity and newborn care.</p>
                                    <a href="https://www.philhealth.gov.ph/yakap/" target="_blank" rel="noopener noreferrer" class="rmci-news-read-more">Learn More <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- What Our Patients Say Section -->
                    <section class="rmci-testimonials-section rmci-home-section">
                        <div class="rmci-section-header">
                            <h2 class="rmci-section-header-title">What Our Patients Say</h2>
                            <p>Real stories from people we've had the privilege to care for.</p>
                        </div>
                        <!-- Swiper -->
                        <div class="swiper-container rmci-testimonial-slider">
                            <div class="swiper-wrapper">
                                <!-- Slides will be dynamically generated -->
                                <div class="swiper-slide" v-for="(review, index) in modalReviews" :key="'main-review-' + index">
                                    <div class="rmci-testimonial-card">
                                        <div class="rmci-testimonial-rating">
                                            <i class="fa-solid fa-star" v-for="n in review.rating" :key="'star-full-' + index + '-' + n"></i>
                                            <i class="fa-regular fa-star" v-for="n in (5 - review.rating)" :key="'star-empty-' + index + '-' + n"></i>
                                        </div>
                                        <p class="rmci-testimonial-text">"{{ review.text }}"</p>
                                        <div class="rmci-testimonial-author">
                                            <h4>{{ review.author }}</h4>
                                            <span>{{ review.location }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Add Pagination -->
                            <div class="swiper-pagination rmci-main-swiper-pagination"></div>
                            <!-- Add Navigation -->
                            <div class="swiper-button-next rmci-main-swiper-button-next"></div>
                            <div class="swiper-button-prev rmci-main-swiper-button-prev"></div>
                        </div>
                        <div class="rmci-leave-review-cta">
                            <button id="leaveReviewBtn" class="rmci-button" @click="openModal">Leave a Review</button>
                        </div>
                    </section>
                </div>
          
    </main>

    <!-- Review Submission Modal -->
    <transition name="modal-fade">
    <div id="reviewModal" class="rmci-modal-overlay" v-if="isReviewModalOpen" @click.self="closeModal">
        <div class="rmci-modal-content rmci-review-modal-content">
            <span class="rmci-close-button" @click="closeModal">&times;</span>
            <div class="rmci-review-form-container">
                <h3 id="reviewModalTitle" class="rmci-form-title">{{ modalTitle }}</h3>
                <!-- Success Message -->
                <div id="rmci-reviewSuccessMessage" class="rmci-form-success-message" v-if="showSuccessMessage">
                    <i class="fa-solid fa-circle-check"></i>
                    <h3>Review Submitted!</h3>
                    <p>Thank you for your feedback! Your review has been submitted and will be reviewed by our team shortly.</p>
                </div>

                <!-- Review Form -->
                <form id="rmci-reviewForm" @submit.prevent="handleFormSubmit" ref="reviewFormRef" v-if="showReviewForm">
                    <div class="rmci-form-group-row">
                        <div class="rmci-form-group">
                            <label for="rmci-reviewerName">Full Name</label>
                            <input type="text" id="rmci-reviewerName" name="Reviewer_Name" v-model="reviewData.Reviewer_Name" required>
                        </div>
                        <div class="rmci-form-group">
                            <label for="rmci-reviewerLocation">City/Municipality</label>
                            <input type="text" id="rmci-reviewerLocation" name="Reviewer_Location" v-model="reviewData.Reviewer_Location" placeholder="e.g., Jasaan, Misamis Oriental" required>
                        </div>
                    </div>
                    <div class="rmci-form-group"><label for="rmci-reviewerEmail">Email Address</label><input type="email" id="rmci-reviewerEmail" name="Reviewer_Email" v-model="reviewData.Reviewer_Email" required></div>
                    <div class="rmci-form-group">
                        <label>Your Rating</label>
                        <div class="star-rating-input" :class="{ 'error': ratingError }">
                            <input type="radio" id="rmci-star5" name="rating" value="5" required v-model="reviewData.rating"><label for="rmci-star5" title="5 stars"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="rmci-star4" name="rating" value="4" v-model="reviewData.rating"><label for="rmci-star4" title="4 stars"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="rmci-star3" name="rating" value="3" v-model="reviewData.rating"><label for="rmci-star3" title="3 stars"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="rmci-star2" name="rating" value="2" v-model="reviewData.rating"><label for="rmci-star2" title="2 stars"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="rmci-star1" name="rating" value="1" v-model="reviewData.rating"><label for="rmci-star1" title="1 star"><i class="fa-solid fa-star"></i></label>
                        </div>
                        <span v-if="ratingError" class="rmci-error-message">Please select a rating.</span>
                    </div>
                    <div class="rmci-form-group">
                        <label for="rmci-reviewMessage">Your Review</label>
                        <textarea id="rmci-reviewMessage" name="Review_Message" rows="5" required maxlength="500" v-model="reviewData.Review_Message" @input="updateCharCounter" ref="reviewTextareaRef"></textarea>
                        <div id="rmci-reviewCharCounter" class="rmci-char-counter" ref="charCounterRef">0 / 500</div>
                    </div>
                    <div class="disclaimer-consent">
                        <input type="checkbox" id="rmci-disclaimer" name="Disclaimer_Consent" v-model="reviewData.Disclaimer_Consent" required>
                        <label for="rmci-disclaimer">I agree that my name, city/municipality, and review message may be displayed on the website.</label>
                    </div>
                    <div class="rmci-form-error-message" v-if="formError">
                        {{ formError }}
                    </div>
                    <button type="submit" class="rmci-button rmci-form-submit-btn" :class="{ 'loading': isSubmitting }" :disabled="isSubmitting">
                        <span class="rmci-btn-text">Submit Review</span>
                        <span class="rmci-btn-spinner"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    </transition>

</template>


<script setup>
import { ref, reactive, onMounted, onUnmounted, watch, nextTick } from 'vue';
import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';

// --- Doctor Images for Slideshow ---
import draMoniqueImage from '@/assets/image/doctors/dra.monique.png';
import drQuingImage from '@/assets/image/doctors/dr.quing.png';
import drJardinImage from '@/assets/image/doctors/dr.jess.png';

// --- Main Testimonial Swiper Instance ---
let swiperInstance = null;
let doctorSwiperInstance = null;

// --- Refs for Swiper Containers ---
const doctorSwiperContainer = ref(null);

// --- Ref for Animation on Scroll ---
const whyChooseUsSectionRef = ref(null);
// --- Review Modal State ---
const isReviewModalOpen = ref(false);
const modalTitle = ref('Share Your Experience');

// --- Form State ---
const showReviewForm = ref(true); // Controls visibility of the form
const showSuccessMessage = ref(false); // Controls visibility of the success message
const isSubmitting = ref(false);
const ratingError = ref(false); // For rating validation
const formError = ref(null);

// --- Refs for DOM elements ---
const reviewFormRef = ref(null);
const reviewTextareaRef = ref(null);
const charCounterRef = ref(null);

// --- Form Data ---
const reviewData = reactive({
  Reviewer_Name: '',
  Reviewer_Location: '',
  Reviewer_Email: '',
  rating: null,
  Review_Message: '',
  Disclaimer_Consent: false
});

// --- Data for Doctor Slideshow ---
const doctors = ref([
    { name: 'Jesus M. Jardin, M.D.', rank: 'FPSO-HNS', specialty: 'Otolaryngologist (ENT-HNS)', image: drJardinImage },
    { name: 'Monique Lucia A. Jardin-Quing, M.D.', rank: 'FPSO-HNS', specialty: 'Otolaryngologist (ENT-HNS)', image: draMoniqueImage },
    { name: 'Richard De Luna Quing, M.D.', rank: 'DPBS', specialty: 'Plastic Surgeon', image: drQuingImage }
]);

// --- Mock Reviews for Modal Slideshow ---
const modalReviews = [
  {
    rating: 5,
    text: "Excellent service and very caring staff. Highly recommend RMCI for their professionalism and patient-centered approach.",
    author: "Patient A",
    location: "Cagayan de Oro"
  },
  {
    rating: 4,
    text: "The doctors were thorough and explained everything clearly. A bit of a wait, but worth it for the quality of care.",
    author: "Patient B",
    location: "Jasaan, Misamis Oriental"
  },
  {
    rating: 5,
    text: "Clean facilities and friendly environment. My experience was very positive from start to finish.",
    author: "Patient C",
    location: "Tagoloan, Misamis Oriental"
  },
  {
    rating: 3,
    text: "Good medical attention, but the administrative process could be smoother. Overall, satisfied with the treatment.",
    author: "Patient D",
    location: "Villanueva, Misamis Oriental"
  }
];

const openModal = () => {
  modalTitle.value = 'Share Your Experience';
  showReviewForm.value = true; // Ensure form is visible when opening
  isReviewModalOpen.value = true;
  showSuccessMessage.value = false; // Hide success message
  ratingError.value = false; // Clear rating error
  formError.value = null;
  // Reset form data when opening modal
  Object.assign(reviewData, {
    Reviewer_Name: '',
    Reviewer_Location: '',
    Reviewer_Email: '',
    rating: null,
    Review_Message: '',
    Disclaimer_Consent: false
  });
  if (charCounterRef.value) {
    charCounterRef.value.textContent = '0 / 500';
    charCounterRef.value.classList.remove('limit-reached');
  }
};

const closeModal = () => {
  isReviewModalOpen.value = false;
};

const updateCharCounter = () => {
    if (reviewTextareaRef.value && charCounterRef.value) {
        const textarea = reviewTextareaRef.value;
        const counter = charCounterRef.value;
        const maxLength = textarea.maxLength;
        const currentLength = textarea.value.length;
        counter.textContent = `${currentLength} / ${maxLength}`;
        if (currentLength >= maxLength) {
            counter.classList.add('limit-reached');
        } else {
            counter.classList.remove('limit-reached');
        }
    }
};

const handleFormSubmit = async () => {
  if (!reviewFormRef.value) return;

  formError.value = null;
  ratingError.value = false;

  if (!reviewData.rating) {
    ratingError.value = true;
    return;
  }

  isSubmitting.value = true;
  const formData = new FormData();
  for (const key in reviewData) {
    formData.append(key, reviewData[key]);
  }

  const MIN_LOADING_TIME = 1000;
  const startTime = Date.now();

  try {
      // Hardcoded for now
      const backendUrl = 'http://localhost/ReverMedicalCenter/backend/php_mailer/handle-review.php';
      const response = await fetch(backendUrl, {
          method: 'POST',
          body: formData
      });
      const result = await response.json();

      const elapsedTime = Date.now() - startTime;
      const remainingTime = MIN_LOADING_TIME - elapsedTime;

      if (remainingTime > 0) {
          await new Promise(resolve => setTimeout(resolve, remainingTime));
      }

      if (result.success) {
          modalTitle.value = 'Thank You!';
          showReviewForm.value = false;
          showSuccessMessage.value = true;
          setTimeout(() => closeModal(), 4000);
      } else {
          formError.value = result.message || 'An unknown error occurred. Please try again.';
      }

  } catch (error) {
      formError.value = 'A network error occurred. Please check your connection.';
  } finally {
      isSubmitting.value = false;
  }
};

// --- Lifecycle Hooks ---
onMounted(() => {
  // Initialize Main Testimonial Swiper
  doctorSwiperInstance = new Swiper(doctorSwiperContainer.value, {
      loop: true,
      effect: 'fade',
      fadeEffect: {
          crossFade: true
      },
      autoplay: {
          delay: 4000,
          disableOnInteraction: false,
      },
      navigation: {
          nextEl: '.rmci-doctor-swiper-button-next',
          prevEl: '.rmci-doctor-swiper-button-prev',
      },
      pagination: { el: '.rmci-doctor-swiper-pagination', clickable: true },
  });
  swiperInstance = new Swiper('.rmci-testimonial-slider', {
        loop: true,
        slidesPerView: 1,
        spaceBetween: 30,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
          el: '.rmci-main-swiper-pagination',
          clickable: true,
        },
        navigation: {
          nextEl: '.rmci-main-swiper-button-next',
          prevEl: '.rmci-main-swiper-button-prev',
        },
        breakpoints: {
          768: {
            slidesPerView: 2,
          },
          1024: {
            slidesPerView: 3,
          },
        },
  });

  // Watch for rating changes to clear error
  watch(() => reviewData.rating, (newRating) => {
    if (newRating) ratingError.value = false;
  });

  // --- Intersection Observer for Animations on Scroll ---
  const observerOptions = {
    root: null, // observes intersections relative to the viewport
    threshold: 0.2 // trigger when 20% of the element is visible
  };

  const observer = new IntersectionObserver((entries, observerInstance) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // The element is in view, add the 'in-view' class to its feature cards
        const featureCards = entry.target.querySelectorAll('.rmci-feature-card');
        featureCards.forEach(card => {
          card.classList.add('in-view');
        });
        // Stop observing once the animation has been triggered to save resources
        observerInstance.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Wait for the DOM to be ready before observing
  nextTick(() => {
    // Observe the "Why Choose Us" section
    if (whyChooseUsSectionRef.value) {
      observer.observe(whyChooseUsSectionRef.value);
    }
  });

  // Cleanup observer on component unmount
  onUnmounted(() => {
    if (whyChooseUsSectionRef.value) {
      observer.unobserve(whyChooseUsSectionRef.value);
    }
  });
});

onUnmounted(() => {
  if (swiperInstance) swiperInstance.destroy();
  if (doctorSwiperInstance) doctorSwiperInstance.destroy();
});
</script>

<style scoped>
/* --- Hero Section --- */
* {
    box-sizing: border-box;
}
.rmci-main-container {
    width: 100%;
    padding: 0; /* Remove padding to allow full width backgrounds */
    overflow-x: hidden; /* Prevent horizontal scroll */
}
.rmci-home-container {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
    padding: 40px 20px;
    text-align: center;
    color: var(--text-color-white);
    background: url('@/assets/image/home-page.jpg') no-repeat center center;
    background-size: 100% 100%;
}

.rmci-home-container::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(10, 37, 64, 0.5); /* Dark blue overlay - Lighter */
    z-index: 1;
}
/* Style for the form title */
.rmci-form-title {
    font-size: var(--wp-represent-font-size-large);
    text-align: center;
    margin-bottom: 25px;
}
.rmci-hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    animation: fadeInUp 1s ease-out;
}

.rmci-hero-title {
    font-size: 36px;
    font-weight: 700;
    line-height: 1.3;
    margin-bottom: 20px;
}

.rmci-hero-title span {
    color: var(--primary-color);
}

.rmci-hero-subtitle {
    font-size: var(--wp-represent-font-size-normal);
    /* BAGONG CODE: Para maging badge-like */
    background-color: rgba(52, 189, 223, 0.15); /* Primary color with transparency */
    color: var(--text-color-white);
    border: 1px solid var(--primary-color);
    padding: 8px 20px;
    border-radius: 20px;
    display: inline-block; /* Para gumana ang padding at border */
    font-weight: 500;
    margin-bottom: 30px;
}

.rmci-hero-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

/* Constrain content width for sections */
.rmci-section-header,
.rmci-why-choose-us-content,
.rmci-services-grid,
.rmci-featured-doctors-grid,
.rmci-news-grid,
.rmci-testimonial-slider,
.rmci-cta-content,
.rmci-view-all-cta,
.rmci-leave-review-cta {
    max-width: 1280px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 20px;
    padding-right: 20px;
}

.rmci-hero-btn-secondary {
    background-color: transparent;
    border: 2px solid var(--text-color-white);
}

.rmci-hero-btn-secondary:hover {
    background-color: var(--text-color-white);
    color: var(--primary-color);
}

.rmci-section-header, .rmci-why-choose-us-section .rmci-section-header
{
    text-align: center;
    margin-bottom: 60px;
}

.rmci-section-header-title
{
    font-size: var(--wp-represent-font-size-x-large);
    font-weight: 700;
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-section-header p
{
    font-size: var(--wp-represent-font-size-normal);
    color: var(--text-color-gray);
    max-width: 600px;
    margin: 0 auto;
}

.rmci-home-section {
    padding-top: 80px;
    padding-bottom: 80px;
}

.rmci-why-choose-us-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    align-items: center;
}

.rmci-why-choose-us-image {
    position: relative;
    border-radius: 15px;
}
.rmci-why-choose-us-image img {
    width: 100%;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    object-fit: cover;
}

/* Doctor Slideshow Specific Styles */
.rmci-why-choose-us-image.swiper-container {
    overflow: hidden; /* Important for rounded corners on slides */
}

.rmci-doctor-slide-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 50px 25px 25px 25px;
    background: linear-gradient(to top, rgba(10, 37, 64, 0.85), transparent);
    color: var(--text-color-white);
}

.rmci-doctor-slide-info h3 {
    font-size: 20px;
    font-weight: 600;
    margin: 0 0 2px 0;
}

.rmci-slide-rank {
    font-size: 13px;
    font-weight: 700;
    opacity: 0.9;
    margin: 0 0 5px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.rmci-doctor-slide-info p {
    font-size: 15px;
}
.rmci-slide-specialty {
    font-size: 14px;
    opacity: 0.8;
    margin: 0;
}

.rmci-doctor-swiper-button-next,
.rmci-doctor-swiper-button-prev {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 40px;
    height: 40px;
    background-color: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.3s ease;
    z-index: 10;
}
.rmci-doctor-swiper-button-next:hover,
.rmci-doctor-swiper-button-prev:hover {
    background-color: rgba(255, 255, 255, 0.4);
}
.rmci-doctor-swiper-button-next { right: 15px; }
.rmci-doctor-swiper-button-prev { left: 15px; }

.rmci-doctor-swiper-pagination { bottom: 10px !important; }

.rmci-features-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.rmci-feature-card {
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    padding: 20px;
    gap: 15px;
    /* BAGONG CODE: Para sa entrance animation */
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease-out, transform 0.6s ease-out;
}

.rmci-feature-card.in-view {
    opacity: 1;
    transform: translateY(0);
}

.rmci-feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.15);
}

/* BAGONG CODE: Staggered animation delay */
.rmci-feature-card.in-view:nth-child(2) {
    transition-delay: 0.2s;
}
.rmci-feature-card.in-view:nth-child(3) {
    transition-delay: 0.3s;
}

.rmci-feature-header {
    display: flex;
    align-items: center;
    gap: 20px;
    width: 100%;
}

.rmci-feature-icon {
    font-size: 48px;
    color: var(--primary-color);
    flex-shrink: 0;
    width: 50px;
    text-align: center;
    display: flex;
    justify-content: center;
}

.rmci-feature-card h3 {
    font-size: var(--wp-represent-font-size-medium);
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 0;
    line-height: 1.2;
}

.rmci-feature-card p {
    font-size: var(--wp-represent-font-size-small);
    line-height: 1.7;
    color: var(--text-color-gray);
    margin: 0;
}

.rmci-testimonial-rating {
    margin-bottom: 15px;
    color: #ffc107; /* Gold color for stars */
}

.swiper-slide {
    height: auto; /* Allow slides to have natural height */
}

.rmci-testimonial-card {
    background-color: #fcfcfc;
    border: 1px solid #eee;
    padding: 30px;
    border-radius: 15px;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    padding-top: 50px;
    height: 100%; /* Make cards in a row have the same height */
}

.rmci-testimonial-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.09);
}

.rmci-testimonial-card::before {
    content: '\f10d';
    font-family: 'Font Awesome 5 Free', 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    top: 20px;
    left: 30px;
    font-size: 24px;
    color: var(--primary-color);
    opacity: 0.5;
}

.rmci-testimonial-card .rmci-testimonial-text {
    font-style: italic;
    color: var(--text-color-gray);
    line-height: 1.7;
    flex-grow: 1; /* Makes sure cards have same height */
    margin-bottom: 20px;
}
.rmci-testimonial-card .rmci-testimonial-author {
    margin-top: auto;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.rmci-testimonial-author h4 {
    font-weight: 600;
    color: var(--text-color-black);
    margin: 0 0 3px 0;
}
.rmci-testimonial-author span {
    font-size: var(--wp-represent-font-size-x-small);
    color: var(--tertiary-color);
}

.rmci-leave-review-cta {
    text-align: center;
    margin-top: 40px;
}

.rmci-testimonial-slider {
    position: relative; /* Ito ang susi para manatili sa loob ang navigation at pagination */
    padding: 0 40px; /* Magdagdag ng space para sa navigation buttons */
    overflow: hidden; /* Itago ang anumang overflow, kasama ang scrollbar */
}

/* --- Swiper Custom Styles --- */
.swiper-pagination-bullet {
    background-color: #ccc;
    opacity: 1;
}

.swiper-pagination-bullet-active {
    background-color: var(--primary-color);
}

.rmci-testimonial-slider .swiper-button-next,
.rmci-testimonial-slider .swiper-button-prev {
    /* Override Swiper's default vertical positioning */
    top: 50%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
   
    background-color: var(--background-color-white);
    border-radius: 50%;
    color: var(--text-color-gray); /* Keep color for the icon */
    /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); */ /* Removed box-shadow */
    transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}

.rmci-testimonial-slider .swiper-button-next:hover,
.rmci-testimonial-slider .swiper-button-prev:hover {
    background-color: var(--primary-color);
    color: #fff;
    transform: translateY(-50%) scale(1.1);
    box-shadow: 0 4px 10px rgba(52, 189, 223, 0.3);
}

/* Adjust arrow icon size */
.rmci-testimonial-slider .swiper-button-next::after,
.rmci-testimonial-slider .swiper-button-prev::after {
    font-family: 'Font Awesome 6 Free';
    font-weight: 700;
    font-size: 18px;
}

/* Move arrows slightly outwards on larger screens */
.rmci-testimonial-slider .swiper-button-prev { left: 0; }
.rmci-testimonial-slider .swiper-button-next { right: 0; }

.rmci-char-counter {
    position: absolute;
    bottom: 12px;
    right: 15px;
    font-size: 12px;
    color: var(--text-color-gray);
    background-color: #fefefe; /* Match modal background to look clean */
    padding: 0 5px;
    transition: color 0.3s ease;
}

.rmci-char-counter.limit-reached { color: #d9534f; font-weight: 500; }

/* Form submission button loading state */
.rmci-form-submit-btn {
    position: relative;
    width: 100%;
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
    animation: spin 1s linear infinite;
    visibility: hidden;
    opacity: 0;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.rmci-services-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
    margin-top: 60px;
    /* Center the cards if there are fewer than the max per row */
    justify-content: center; 
}

.rmci-service-card {
    background-color: var(--background-color-white);
    border: 1px solid #eef;
    padding: 35px;
    border-radius: 15px;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    will-change: transform; /* Para sa performance ng animation */
}
.rmci-service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.1);
}

/* BAGONG CODE: Icon animation on hover */
.rmci-service-card:hover .rmci-service-icon {
    transform: scale(1.1);
}

/* BAGONG CODE: Arrow animation on hover */
.rmci-service-card:hover .rmci-service-link i {
    transform: translateX(5px);
}

.rmci-service-icon {
    font-size: 42px;
    color: var(--primary-color);
    margin-bottom: 20px;
    transition: transform 0.3s ease; /* Add transition for smooth scaling */
}

.rmci-service-card h3 {
    font-size: var(--wp-represent-font-size-medium);
    color: var(--text-color-black);
    margin-bottom: 15px;
}

.rmci-service-card p {
    font-size: var(--wp-represent-font-size-small);
    line-height: 1.7;
    color: var(--text-color-gray);
    margin-bottom: 25px;
}

.rmci-service-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.rmci-service-link:hover {
    color: var(--button-background);
}

.rmci-service-link i {
    margin-left: 5px;
    transition: transform 0.3s ease;
}

/* --- CTA Section --- */
.rmci-cta-section-container {
    background-color: var(--primary-color);
    color: var(--text-color-white);
    padding: 60px 20px;
    text-align: center;
    border-radius: 15px;
    margin: 40px 0;
}

.rmci-cta-content h2 {
    font-size: var(--wp-represent-font-size-large);
    font-weight: 700;
    margin-bottom: 15px;
}

.rmci-cta-content p {
    font-size: var(--wp-represent-font-size-normal);
    margin-bottom: 30px;
    opacity: 0.9;
}

.rmci-cta-buttons {
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.rmci-cta-btn-secondary {
    background-color: transparent;
    color: var(--text-color-white);
    border: 2px solid var(--text-color-white);
}

.rmci-cta-btn-secondary:hover {
    background-color: var(--text-color-white);
    color: var(--primary-color);
}

/* --- News Section --- */
.rmci-news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 60px;
}
.rmci-news-card {
    background-color: var(--background-color-white);
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    overflow: hidden; /* Important for image zoom effect */
    display: flex;
    flex-direction: column;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    will-change: transform;
}
.rmci-news-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.1);
}
.rmci-news-card-image {
    height: 220px; /* Set a fixed height for consistency */
    overflow: hidden;
    background-color: #f4f7f9; /* Add a subtle background for letterboxing */
}
.rmci-news-card-image img {
    width: 100%;
    height: 100%; /* Make image fill the container height */
    object-fit: cover; /* Fill the area, cropping if necessary */
    display: block;
    transition: transform 0.4s ease;
}

.rmci-news-card:hover .rmci-news-card-image img {
    transform: scale(1.05);
}

.rmci-news-card-content {
    padding: 25px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.rmci-news-meta {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: var(--text-color-gray);
    margin-bottom: 15px;
}
.rmci-news-category {
    background-color: var(--background-color-light-blue-accent);
    color: var(--primary-color);
    padding: 3px 8px;
    border-radius: 12px;
    font-weight: 500;
}
.rmci-news-title {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 15px;
    line-height: 1.4;
}
.rmci-news-title a {
    color: inherit;
    text-decoration: none;
}

.rmci-news-excerpt {
    font-size: var(--wp-represent-font-size-small);
    line-height: 1.7;
    color: var(--text-color-gray);
    flex-grow: 1;
    margin-bottom: 20px;
}
.rmci-news-card .rmci-news-read-more, .rmci-news-read-more {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 600;
    align-self: flex-start;
    transition: color 0.3s ease;
}
.rmci-news-read-more:hover {
    color: var(--button-background);
}

.rmci-news-read-more i {
    margin-left: 5px;
}

/* --- Featured Doctors Section --- */
.rmci-featured-doctors-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 60px;
    justify-content: center;
}

.rmci-featured-doctor-card {
    background-color: var(--background-color-white);
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    text-align: center;
    padding: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    will-change: transform;
}

.rmci-featured-doctor-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(52, 189, 223, 0.1);
}

/* Disclaimer Checkbox Styles */
.disclaimer-consent {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
    margin-bottom: 20px;
    text-align: left;
}

.disclaimer-consent input[type="checkbox"] {
    margin-top: 5px;
    flex-shrink: 0;
    width: 18px;
    height: 18px;
}

.disclaimer-consent label {
    font-size: 14px;
    color: var(--text-color-gray);
    cursor: pointer;
    line-height: 1.6;
}


.rmci-featured-doctor-image {
    margin-bottom: 20px;
}

.rmci-featured-doctor-image img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    object-position: top;
    border: 5px solid var(--background-color-light-blue-accent);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.rmci-featured-doctor-info h3 {
    font-size: 22px;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 2px;
}

.rmci-featured-doctor-info .rmci-doctor-credentials {
    font-size: 14px;
    color: var(--text-color-gray);
    font-weight: 600;
    margin-bottom: 5px;
}

.rmci-featured-doctor-info .rmci-doctor-specialty {
    font-size: 15px;
    color: var(--primary-color);
    font-weight: 500;
    margin-bottom: 15px;
}

.rmci-featured-doctor-info .rmci-doctor-bio {
    font-size: var(--wp-represent-font-size-small);
    line-height: 1.7;
    color: var(--text-color-gray);
    margin-bottom: 25px;
    min-height: 70px; /* Ensures cards have similar height */
}

/* BAGONG CODE: Para sa single "View All Doctors" button */
.rmci-view-all-cta {
    text-align: center;
    margin-top: 40px;
}

/* --- Vue Transition for Modal --- */
.modal-fade-enter-active,
.modal-fade-leave-active {
    transition: opacity 0.4s ease;
}

.modal-fade-enter-active .rmci-modal-content,
.modal-fade-leave-active .rmci-modal-content {
    transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.modal-fade-enter-from,
.modal-fade-leave-to {
    opacity: 0;
}

.modal-fade-enter-from .rmci-modal-content,
.modal-fade-leave-to .rmci-modal-content {
    transform: scale(0.95);
}

/* Transition for showing success message */
#rmci-reviewForm {
    transition: opacity 0.3s ease, transform 0.3s ease;
}

.form-fade-leave-active {
    opacity: 0;
    transform: translateY(-10px);
}

/* --- Mini Testimonial Slider Inside Modal --- */
/* Fix for image overflow in "Why Choose Us" section */
.rmci-why-choose-us-image {
    overflow: hidden; /* Prevents child elements from overflowing */
}

/* --- Form Validation Error Styles --- */
.rmci-form-error-message {
  color: #D93025; /* Red color */
  background-color: #F8D7DA; /* Light red background */
  border: 1px solid #F5C6CB;
  padding: 10px 15px;
  border-radius: 4px;
  margin-bottom: 15px;
  font-size: 14px;
  text-align: center;
}


/* --- Form Validation Error Styles --- */
.rmci-error-message {
    color: #d9534f; /* Red color for errors */
    font-size: 13px;
    margin-top: 5px;
    display: block;
}

.star-rating-input.error label {
    color: #d9534f;
    animation: shake 0.5s;
}

@keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }

@keyframes spin {
    to {
        transform: translate(-50%, -50%) rotate(360deg);
    }
    
}


/* --- Scroll Animation --- */
.rmci-animated-section {
    opacity: 0.5;
    transform: scale(0.98);
    transition: opacity 1s ease-out, transform 1s ease-out;
}

.rmci-animated-section.visible {
    opacity: 1;
    transform: scale(1);
}

/* --- Ken Burns Effect for Hero --- */
@keyframes kenburns {
    0% {
        background-size: 100% 100%;
    }
    100% {
        background-size: 110% 110%;
    }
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
    /* Ensure p tag inside success message is centered */
    text-align: center;
    margin-bottom: 0;
}

/* --- Professional Enhancements --- */
/* Add subtle shadows and better spacing for a polished look */
.rmci-modal-content {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    max-width: 500px;
    width: 90%;
    position: relative;
}

/* Improve button styles */
.rmci-button {
    padding: 12px 24px;
    border-radius: 6px;
    font-weight: 600;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

.rmci-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Add professional loading animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid rgba(52, 189, 223, 0.3);
    border-radius: 50%;
    border-top-color: var(--primary-color);
    animation: spin 1s ease-in-out infinite;
}

/* Enhance card designs */
.rmci-service-card,
.rmci-news-card,
.rmci-featured-doctor-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: all 0.3s ease;
}

.rmci-service-card:hover,
.rmci-news-card:hover,
.rmci-featured-doctor-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    transform: translateY(-5px);
}

/* Professional typography */
body {
    font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #333;
}

/* Add focus styles for accessibility */
.rmci-button:focus,
input:focus,
textarea:focus,
select:focus {
    outline: 2px solid var(--primary-color);
    outline-offset: 2px;
}

/* Professional color scheme */
:root {
    --primary-color: #34bdde;
    --secondary-color: #0a2540;
    --accent-color: #ffc107;
    --text-color-black: #1a1a1a;
    --text-color-gray: #666;
    --text-color-white: #fff;
    --background-color-white: #fff;
    --background-color-light: #f8f9fa;
    --background-color-light-blue-accent: rgba(52, 189, 223, 0.1);
    --button-background: #2c5aa0;
    --tertiary-color: #888;
}

/* --- Form Styling --- */
.rmci-form-group label {
    display: block;
    font-weight: 600;
    color: var(--text-color-black);
    margin-bottom: 8px;
    font-size: 14px;
}

.rmci-form-group input,
.rmci-form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    background-color: #f9f9f9;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
    box-sizing: border-box;
}

.rmci-form-group input:focus,
.rmci-form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(52, 189, 223, 0.1);
    background-color: #fff;
}

.rmci-form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.rmci-form-group-row {
    display: flex;
    gap: 20px;
}

.rmci-form-group-row .rmci-form-group {
    flex: 1;
}

.disclaimer-consent {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
    margin-bottom: 20px;
    text-align: left;
}

.disclaimer-consent input[type="checkbox"] {
    margin-top: 5px;
    flex-shrink: 0;
    width: 18px;
    height: 18px;
    accent-color: var(--primary-color);
}

.disclaimer-consent label {
    font-size: 14px;
    color: var(--text-color-gray);
    cursor: pointer;
    line-height: 1.6;
}

.rmci-form-submit-btn {
    width: 100%;
    padding: 14px;
    background-color: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.rmci-form-submit-btn:hover:not(:disabled) {
    background-color: var(--button-background);
}

.rmci-form-submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Prevent text selection on buttons */
.rmci-button,
.swiper-button-next,
.swiper-button-prev {
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
}

/* Trust Badges Section */
.rmci-trust-badges-section {
    padding: 20px 0;
    background-color: var(--background-color-white);
    border-bottom: 1px solid #e0e0e0;
}

.rmci-trust-badges-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.rmci-trust-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    color: var(--text-color-gray);
}

.rmci-trust-badge i {
    font-size: 32px;
    color: var(--primary-color);
    margin-bottom: 8px;
}

.rmci-trust-badge span {
    font-size: var(--wp-represent-font-size-small);
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* =========================================
   RESPONSIVE DESIGN (Tablet & Mobile)
   ========================================= */

/* Tablet (max-width: 1024px) */
@media (max-width: 1024px) {
    .rmci-hero-title {
        font-size: 32px;
    }
    
    .rmci-section-header-title {
        font-size: 28px;
    }

    /* Adjust grids to 2 columns for tablet */
    .rmci-services-grid,
    .rmci-news-grid, 
    .rmci-featured-doctors-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .rmci-why-choose-us-content {
        gap: 30px;
    }

    /* Ensure images in cards scale correctly on tablet */
    .rmci-news-card-image {
        height: 200px;
    }

    /* Why Choose Us Image on Tablet */
    .rmci-why-choose-us-image {
        height: 100%;
        min-height: 350px;
    }
}

/* Mobile (max-width: 768px) */
@media (max-width: 768px) {
    /* Hero Section */
    .rmci-home-container {
        padding: 60px 20px;
        min-height: 100vh;
    }
    .rmci-hero-title {
        font-size: 30px; /* Slightly larger for better impact */
    }
    .rmci-hero-subtitle {
        font-size: 16px;
    }

    /* Section Headers */
    .rmci-section-header-title {
        font-size: 24px;
    }
    .rmci-section-header p {
        font-size: 14px;
    }
    .rmci-home-section {
        padding-top: 40px;
        padding-bottom: 40px;
    }

    /* Grids - Stack to 1 column */
    .rmci-why-choose-us-content,
    .rmci-services-grid,
    .rmci-news-grid,
    .rmci-featured-doctors-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    /* Trust Badges */
    .rmci-trust-badges-container {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
    .rmci-trust-badge {
        width: auto;
    }
    .rmci-trust-badge span {
        font-size: 13px;
    }
    .rmci-trust-badge:last-child {
        grid-column: span 2;
    }

    /* Testimonial Slider */
    .rmci-testimonial-slider .swiper-button-prev,
    .rmci-testimonial-slider .swiper-button-next {
        display: none;
    }
    .rmci-testimonial-slider {
        padding: 0 20px;
    }

    /* Modals & Forms */
    .rmci-review-modal-content {
        width: 95%;
        max-width: 400px;
    }
    .rmci-form-group-row {
        flex-direction: column;
        gap: 0;
    }
    .rmci-form-group input,
    .rmci-form-group textarea {
        font-size: 16px; /* Prevent zoom on iOS */
    }

    /* Doctor Card Adjustments */
    .rmci-featured-doctor-info .rmci-doctor-bio {
        min-height: auto;
    }

    /* News Card Image Sizing on Mobile */
    .rmci-news-card-image {
        height: 180px;
    }

    /* Why Choose Us - Image Slider */
    .rmci-why-choose-us-image {
        height: 280px; /* Fixed height for mobile slider */
        min-height: auto;
    }
    .rmci-why-choose-us-image .swiper-slide {
        height: 100%;
    }
    .rmci-why-choose-us-image img {
        height: 100%;
        object-fit: cover;
    }

    /* Feature Cards */
    .rmci-feature-card {
        padding: 20px;
    }
    .rmci-feature-card h3 {
        font-size: 18px;
    }

    /* Services */
    .rmci-service-card {
        padding: 25px;
    }
    .rmci-service-icon {
        font-size: 36px;
        margin-bottom: 15px;
    }
    .rmci-service-card h3 {
        font-size: 20px;
    }

    /* Doctors */
    .rmci-featured-doctor-image img {
        width: 120px;
        height: 120px;
    }
    .rmci-featured-doctor-info h3 {
        font-size: 20px;
    }

    /* News */
    .rmci-news-title {
        font-size: 18px;
    }

    /* Testimonials */
    .rmci-testimonial-card {
        padding: 25px;
        padding-top: 40px;
    }
    .rmci-testimonial-text {
        font-size: 15px;
    }
    .rmci-testimonial-card::before {
        font-size: 20px;
        top: 15px;
        left: 20px;
    }

    /* CTA Section */
    .rmci-cta-section-container {
        padding: 40px 20px;
    }
    .rmci-cta-content h2 {
        font-size: 24px;
    }
}

/* Small Mobile (max-width: 480px) */
@media (max-width: 480px) {
    .rmci-hero-title {
        font-size: 26px;
    }
}

</style>
